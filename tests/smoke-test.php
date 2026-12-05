<?php
/**
 * Smoke test in an installed Magento with this module: schedules a command the way the admin form does, processes it
 * the way the cron job does, and checks the stored result.
 *
 * Usage, from the Magento root: php path/to/tests/smoke-test.php
 */

declare(strict_types=1);

use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Model\CommandScheduleProcessor;
use Tkotosz\CommandScheduler\Request\CreateCommandScheduleRequest;
use Tkotosz\CommandScheduler\Request\Processor\CreateCommandScheduleRequestProcessor;

require getcwd() . '/app/bootstrap.php';

$objectManager = Bootstrap::create(BP, $_SERVER)->getObjectManager();
$objectManager->get(State::class)->setAreaCode('adminhtml');

function check(bool $condition, string $failure): void
{
    if (!$condition) {
        fwrite(STDERR, "FAILED: $failure\n");
        exit(1);
    }
}

// schedule cache:clean full_page, like the admin form
$schedule = $objectManager->get(CreateCommandScheduleRequestProcessor::class)
    ->process(new CreateCommandScheduleRequest('cache:clean', ['types' => 'full_page']));
check($schedule->getStatus() === 'pending', 'the new schedule is not pending: ' . $schedule->getStatus());
check($schedule->getCommandParams() === '"full_page"', 'unexpected parameters: ' . $schedule->getCommandParams());

// a parameter value with quotes and a trailing backslash stays one value
$tricky = $objectManager->get(CreateCommandScheduleRequestProcessor::class)
    ->process(new CreateCommandScheduleRequest('cache:clean', ['types' => 'a"b\\']));
check($tricky->getCommandParams() === '"a\\"b\\\\"', 'parameter not escaped: ' . $tricky->getCommandParams());
$repository = $objectManager->get(CommandScheduleRepositoryInterface::class);
$repository->updateStatus($tricky, 'skipped');

// process it, like the cron job
$output = $objectManager->get(CommandScheduleProcessor::class)->processNext();
$processed = $repository->getById((int) $schedule->getScheduleId());

check($processed->getStatus() === 'done', 'the schedule was not processed: ' . $processed->getStatus() . ' ' . $output);
check(str_contains((string) $processed->getResult(), 'full_page'), 'unexpected result: ' . $processed->getResult());

echo "OK: cache:clean full_page was scheduled and processed\n";
