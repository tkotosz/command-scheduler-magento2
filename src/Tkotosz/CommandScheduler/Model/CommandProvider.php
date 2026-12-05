<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

use Magento\Framework\Console\CommandList\Proxy as CommandList;
use Symfony\Component\Console\Command\Command;

/**
 * The bin/magento commands that may be scheduled: the ones in AllowedCommandsContainer
 */
class CommandProvider
{
    public function __construct(
        private readonly CommandList $commandList,
        private readonly AllowedCommandsContainer $allowedCommandsContainer,
    ) {
    }

    public function getByName(string $name): ?Command
    {
        if (!$this->allowedCommandsContainer->hasCommand($name)) {
            return null;
        }

        foreach ($this->commandList->getCommands() as $command) {
            if ($command->getName() === $name) {
                return $command;
            }
        }

        return null;
    }
}
