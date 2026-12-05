<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Cron;

use Tkotosz\CommandScheduler\Model\CommandScheduleProcessor;

class ProcessNextSchedule
{
    public function __construct(
        private readonly CommandScheduleProcessor $commandScheduleProcessor,
    ) {
    }

    public function execute(): void
    {
        $this->commandScheduleProcessor->processNext();
    }
}
