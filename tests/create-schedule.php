<?php
/**
 * Creates a pending schedule (cache:clean config) through the repository, which 1.x and 2.x have alike: run before an
 * upgrade, the smoke test then checks that the schedule survived it and gets processed.
 *
 * Usage, from the Magento root: php path/to/tests/create-schedule.php
 */

declare(strict_types=1);

use Magento\Framework\App\Bootstrap;
use Magento\Framework\App\State;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;

require getcwd() . '/app/bootstrap.php';

$objectManager = Bootstrap::create(BP, $_SERVER)->getObjectManager();
$objectManager->get(State::class)->setAreaCode('adminhtml');

$schedule = $objectManager->get(CommandScheduleRepositoryInterface::class)->create('cache:clean', '"config"');
echo 'Created schedule ', $schedule->getId(), "\n";
