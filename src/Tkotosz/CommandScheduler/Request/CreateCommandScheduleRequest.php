<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Request;

/**
 * A command to schedule, with the values the admin form gave its options and arguments
 */
class CreateCommandScheduleRequest
{
    /**
     * @param array<string, mixed> $commandParams values by option ("--name") or argument ("name")
     */
    public function __construct(
        private readonly string $commandName,
        private readonly array $commandParams = [],
    ) {
    }

    public function getCommandName(): string
    {
        return $this->commandName;
    }

    /**
     * @return array<string, mixed>
     */
    public function getCommandParams(): array
    {
        return $this->commandParams;
    }
}
