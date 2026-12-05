<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

use Magento\Framework\Model\AbstractModel;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleInterface;
use Tkotosz\CommandScheduler\Model\ResourceModel\CommandSchedule as CommandScheduleResource;

class CommandSchedule extends AbstractModel implements CommandScheduleInterface
{
    public function getScheduleId(): ?int
    {
        $id = $this->getData(self::SCHEDULE_ID);

        return $id === null ? null : (int) $id;
    }

    public function setScheduleId($scheduleId): CommandScheduleInterface
    {
        return $this->setData(self::SCHEDULE_ID, $scheduleId);
    }

    public function getCommandName(): ?string
    {
        return $this->stringData(self::COMMAND_NAME);
    }

    public function setCommandName(string $commandName): CommandScheduleInterface
    {
        return $this->setData(self::COMMAND_NAME, $commandName);
    }

    public function getCommandParams(): ?string
    {
        return $this->stringData(self::COMMAND_PARAMS);
    }

    public function setCommandParams(string $commandParams): CommandScheduleInterface
    {
        return $this->setData(self::COMMAND_PARAMS, $commandParams);
    }

    public function getStatus(): ?string
    {
        return $this->stringData(self::STATUS);
    }

    public function setStatus(string $status): CommandScheduleInterface
    {
        return $this->setData(self::STATUS, $status);
    }

    public function getResult(): ?string
    {
        return $this->stringData(self::RESULT);
    }

    public function setResult(string $result): CommandScheduleInterface
    {
        return $this->setData(self::RESULT, $result);
    }

    public function getScheduledAt(): ?string
    {
        return $this->stringData(self::SCHEDULED_AT);
    }

    public function setScheduledAt(string $scheduledAt): CommandScheduleInterface
    {
        return $this->setData(self::SCHEDULED_AT, $scheduledAt);
    }

    public function getUpdatedAt(): ?string
    {
        return $this->stringData(self::UPDATED_AT);
    }

    public function setUpdatedAt(string $updatedAt): CommandScheduleInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }

    protected function _construct()
    {
        $this->_init(CommandScheduleResource::class);
    }

    private function stringData(string $key): ?string
    {
        $value = $this->getData($key);

        return $value === null ? null : (string) $value;
    }
}
