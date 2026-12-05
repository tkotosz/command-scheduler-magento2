<?php
/**
 * Smoke test in an installed Magento with this module: schedules commands the way the admin form does, processes them
 * the way the cron job does, and checks what was stored. A command of the test's own checks that every kind of input
 * (flags, values, arguments, with quotes and backslashes) reaches the command as it was entered.
 *
 * Usage, from the Magento root: php path/to/tests/smoke-test.php [--after-upgrade]
 * With --after-upgrade, a schedule created by tests/create-schedule.php before the upgrade must be processed too.
 */

declare(strict_types=1);

use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use Magento\Framework\Console\CommandList\Proxy as CommandList;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleInterface;
use Tkotosz\CommandScheduler\Model\AllowedCommandsContainer;
use Tkotosz\CommandScheduler\Model\CommandProvider;
use Tkotosz\CommandScheduler\Model\CommandScheduleProcessor;
use Tkotosz\CommandScheduler\Request\CreateCommandScheduleRequest;
use Tkotosz\CommandScheduler\Request\Processor\CreateCommandScheduleRequestProcessor;

require getcwd() . '/app/bootstrap.php';

$afterUpgrade = in_array('--after-upgrade', $argv, true);

$objectManager = Bootstrap::create(BP, $_SERVER)->getObjectManager();
$objectManager->get(State::class)->setAreaCode('adminhtml');
// A command of this test only, with every kind of input: it prints what it got
$testCommand = new class extends Command {
    protected function configure(): void
    {
        $this->setName('acme:echo')
            ->addOption('flag', null, InputOption::VALUE_NONE)
            ->addOption('other-flag', null, InputOption::VALUE_NONE)
            ->addOption('value', null, InputOption::VALUE_REQUIRED)
            ->addArgument('name');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->write(json_encode([
            'flag' => $input->getOption('flag'),
            'other-flag' => $input->getOption('other-flag'),
            'value' => $input->getOption('value'),
            'name' => $input->getArgument('name'),
        ], JSON_THROW_ON_ERROR));

        return Command::SUCCESS;
    }
};

// cache:clean as the module allows it, plus the test's command
$commandProvider = new class (
    $objectManager->get(CommandList::class),
    new AllowedCommandsContainer(['Cache Clean' => 'cache:clean']),
    $testCommand
) extends CommandProvider {
    public function __construct(
        CommandList $commandList,
        AllowedCommandsContainer $allowedCommands,
        private readonly Command $testCommand,
    ) {
        parent::__construct($commandList, $allowedCommands);
    }

    public function getByName(string $name): ?Command
    {
        return $name === 'acme:echo' ? $this->testCommand : parent::getByName($name);
    }
};

function check(bool $condition, string $failure): void
{
    if (!$condition) {
        fwrite(STDERR, "FAILED: $failure\n");
        exit(1);
    }
}

$requests = $objectManager->create(CreateCommandScheduleRequestProcessor::class, ['commandProvider' => $commandProvider]);
$repository = $objectManager->get(CommandScheduleRepositoryInterface::class);
$processor = $objectManager->create(CommandScheduleProcessor::class, ['commandProvider' => $commandProvider]);

// what the admin form sends: an argument, and flag options as Include (1) or Exclude (0)
$cacheClean = $requests->process(new CreateCommandScheduleRequest('cache:clean', ['types' => 'full_page']));
check($cacheClean->getStatus() === CommandScheduleInterface::STATUS_PENDING, 'not pending: ' . $cacheClean->getStatus());
check($cacheClean->getCommandParams() === '"full_page"', 'unexpected input: ' . $cacheClean->getCommandParams());

// flags as Include (1) or Exclude (0); a value and an argument with spaces, quotes and a trailing backslash
$echo = $requests->process(new CreateCommandScheduleRequest('acme:echo', [
    '--flag' => '1',
    '--other-flag' => '0',
    '--value' => 'x y "z"',
    'name' => 'a\\',
]));
check(
    $echo->getCommandParams() === '--flag --value="x y \\"z\\"" "a\\\\"',
    'unexpected input: ' . $echo->getCommandParams()
);

// only allowed commands can be scheduled
try {
    $requests->process(new CreateCommandScheduleRequest('setup:uninstall'));
    check(false, 'a command that is not allowed was scheduled');
} catch (InvalidArgumentException $exception) {
    check(str_contains($exception->getMessage(), 'not allowed'), 'unexpected error: ' . $exception->getMessage());
}

// process everything that's pending, oldest first, like the cron job does every five minutes
$processed = [];
while (($next = $repository->getOneByStatus(CommandScheduleInterface::STATUS_PENDING)) !== null) {
    $processed[] = $next->getScheduleId();
    $processor->processNext();
}
$sorted = $processed;
sort($sorted);
check($processed === $sorted, 'not processed oldest first: ' . implode(', ', $processed));

$cacheClean = $repository->getById((int) $cacheClean->getScheduleId());
check($cacheClean->getStatus() === CommandScheduleInterface::STATUS_DONE, 'cache:clean ' . $cacheClean->getStatus() . ': ' . $cacheClean->getResult());
check(str_contains((string) $cacheClean->getResult(), 'full_page'), 'unexpected cache:clean result: ' . $cacheClean->getResult());

// the command got each value back exactly as it was entered
$echo = $repository->getById((int) $echo->getScheduleId());
check($echo->getStatus() === CommandScheduleInterface::STATUS_DONE, 'acme:echo ' . $echo->getStatus() . ': ' . $echo->getResult());
check(
    json_decode((string) $echo->getResult(), true) === ['flag' => true, 'other-flag' => false, 'value' => 'x y "z"', 'name' => 'a\\'],
    'unexpected acme:echo result: ' . $echo->getResult()
);

// the repository's search
$all = $repository->getList($objectManager->get(SearchCriteriaBuilder::class)->create());
check($all->getTotalCount() >= 3, 'getList() found ' . $all->getTotalCount() . ' schedules');

if ($afterUpgrade) {
    $fromBefore = $repository->getById(1);
    check($fromBefore->getCommandParams() === '"config"', 'the schedule from before the upgrade changed: ' . $fromBefore->getCommandParams());
    check($fromBefore->getStatus() === CommandScheduleInterface::STATUS_DONE, 'the schedule from before the upgrade was not processed');
}

echo "OK: scheduled, processed oldest first and checked " . count($processed) . " schedules\n";
