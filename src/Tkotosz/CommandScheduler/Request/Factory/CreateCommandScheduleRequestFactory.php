<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Request\Factory;

use InvalidArgumentException;
use Magento\Framework\App\RequestInterface;
use Tkotosz\CommandScheduler\Request\CreateCommandScheduleRequest;

class CreateCommandScheduleRequestFactory
{
    public function createFromHttpRequest(RequestInterface $request): CreateCommandScheduleRequest
    {
        $params = $request->getParams();

        if (empty($params['command_name']) || !is_string($params['command_name'])) {
            throw new InvalidArgumentException('missing required param: command_name');
        }

        $commandParams = $params['command_params'] ?? [];

        return new CreateCommandScheduleRequest($params['command_name'], is_array($commandParams) ? $commandParams : []);
    }
}
