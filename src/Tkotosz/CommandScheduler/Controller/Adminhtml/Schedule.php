<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Controller\Adminhtml;

use Magento\Backend\App\Action;

abstract class Schedule extends Action
{
    public const ADMIN_RESOURCE = 'Tkotosz_CommandScheduler::manage';
}
