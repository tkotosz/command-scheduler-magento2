<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

/**
 * The commands that may be scheduled, by label: configured in di.xml (see README.md)
 */
class AllowedCommandsContainer
{
    /**
     * @param array<string, string> $allowedCommands command names by label
     */
    public function __construct(
        private readonly array $allowedCommands = [],
    ) {
    }

    /**
     * @return array<string, string>
     */
    public function getAllowedCommands(): array
    {
        return $this->allowedCommands;
    }

    public function hasCommand(string $commandName): bool
    {
        return in_array($commandName, $this->allowedCommands, true);
    }
}
