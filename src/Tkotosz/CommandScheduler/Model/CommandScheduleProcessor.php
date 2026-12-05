<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleInterface;

/**
 * Runs the oldest pending schedule: its command, in this process, and stores the output as the result
 */
class CommandScheduleProcessor
{
    public function __construct(
        private readonly CommandScheduleRepositoryInterface $commandScheduleRepository,
        private readonly LoggerInterface $logger,
        private readonly CommandProvider $commandProvider,
    ) {
    }

    public function processNext(): string
    {
        $schedule = $this->commandScheduleRepository->getOneByStatus(CommandScheduleInterface::STATUS_PENDING);

        if ($schedule === null) {
            return 'no pending schedule';
        }

        try {
            $this->commandScheduleRepository->updateStatus($schedule, CommandScheduleInterface::STATUS_RUNNING);

            $commandName = (string) $schedule->getCommandName();
            $command = $this->commandProvider->getByName($commandName)
                ?? throw new \InvalidArgumentException(sprintf('Invalid command: "%s"', $commandName));

            $params = (string) $schedule->getCommandParams();
            if ($params === '') {
                $input = new ArrayInput([]);
            } elseif ($command->getApplication() !== null) {
                // with an application, the input starts with the command name
                $input = new StringInput($commandName . ' ' . $params);
            } else {
                $input = new StringInput($params);
            }

            $output = new BufferedOutput();
            $command->run($input, $output);
            $result = $output->fetch();

            $this->commandScheduleRepository->updateStatus($schedule, CommandScheduleInterface::STATUS_DONE);
            $this->commandScheduleRepository->updateResult($schedule, $result);

            return $result;
        } catch (Throwable $e) {
            $this->logger->critical($e);

            $this->commandScheduleRepository->updateStatus($schedule, CommandScheduleInterface::STATUS_FAILED);
            $this->commandScheduleRepository->updateResult($schedule, $e->getMessage());

            return $e->getMessage();
        }
    }
}
