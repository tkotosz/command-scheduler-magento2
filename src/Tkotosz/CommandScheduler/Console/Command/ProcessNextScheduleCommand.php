<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Tkotosz\CommandScheduler\Model\CommandScheduleProcessor;

/**
 * bin/magento command-scheduler:process-next-schedule: what the cron job does, on demand
 */
class ProcessNextScheduleCommand extends Command
{
    public function __construct(
        private readonly CommandScheduleProcessor $commandScheduleProcessor,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('command-scheduler:process-next-schedule')
            ->setDescription('Processes the next pending schedule');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln($this->commandScheduleProcessor->processNext());

        return self::SUCCESS;
    }
}
