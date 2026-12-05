<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Request\Processor;

use InvalidArgumentException;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleInterface;
use Tkotosz\CommandScheduler\Model\CommandProvider;
use Tkotosz\CommandScheduler\Request\CreateCommandScheduleRequest;

/**
 * Stores a new pending schedule, with the command's input as one line (options first, then arguments, each quoted)
 */
class CreateCommandScheduleRequestProcessor
{
    public function __construct(
        private readonly CommandScheduleRepositoryInterface $commandScheduleRepository,
        private readonly CommandProvider $commandProvider,
    ) {
    }

    public function process(CreateCommandScheduleRequest $request): CommandScheduleInterface
    {
        return $this->commandScheduleRepository->create($request->getCommandName(), $this->createCommandInput($request));
    }

    private function createCommandInput(CreateCommandScheduleRequest $request): string
    {
        $command = $this->commandProvider->getByName($request->getCommandName())
            ?? throw new InvalidArgumentException(sprintf(
                'The command "%s" is not allowed to be scheduled',
                $request->getCommandName()
            ));
        $commandParams = $request->getCommandParams();
        $input = [];

        foreach ($command->getDefinition()->getOptions() as $option) {
            $paramName = '--' . $option->getName();
            if (!isset($commandParams[$paramName])) {
                continue;
            }

            if (!$option->acceptValue()) {
                // a flag: the form's Include/Exclude select sends 1 or 0
                if ((string) $commandParams[$paramName] === '1') {
                    $input[] = $paramName;
                }

                continue;
            }

            $input[] = sprintf('%s=%s', $paramName, $this->quote($commandParams[$paramName]));
        }

        foreach ($command->getDefinition()->getArguments() as $argument) {
            if (isset($commandParams[$argument->getName()])) {
                $input[] = $this->quote($commandParams[$argument->getName()]);
            }
        }

        return implode(' ', $input);
    }

    /**
     * A double-quoted value, as Symfony's StringInput reads it back: quotes and backslashes in it are escaped
     */
    private function quote(mixed $value): string
    {
        return '"' . addcslashes(is_scalar($value) ? (string) $value : '', '"\\') . '"';
    }
}
