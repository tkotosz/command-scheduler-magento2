<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

use Exception;
use Magento\Framework\Api\SearchCriteria;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleSearchResultsInterface;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleSearchResultsInterfaceFactory as SearchResultsFactory;
use Tkotosz\CommandScheduler\Model\ResourceModel\CommandSchedule as CommandScheduleResource;
use Tkotosz\CommandScheduler\Model\ResourceModel\CommandSchedule\CollectionFactory;

class CommandScheduleRepository implements CommandScheduleRepositoryInterface
{
    public function __construct(
        private readonly CommandScheduleFactory $commandScheduleFactory,
        private readonly CommandScheduleResource $commandScheduleResource,
        private readonly CollectionFactory $collectionFactory,
        private readonly CollectionProcessorInterface $collectionProcessor,
        private readonly SearchResultsFactory $searchResultsFactory,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
    ) {
    }

    public function save(CommandScheduleInterface $commandSchedule): CommandScheduleInterface
    {
        try {
            $this->commandScheduleResource->save($commandSchedule);
        } catch (Exception $e) {
            throw new CouldNotSaveException(__('Could not save the command schedule: %1', $e->getMessage()), $e);
        }

        return $commandSchedule;
    }

    public function create(string $commandName, string $commandParams): CommandScheduleInterface
    {
        $commandSchedule = $this->commandScheduleFactory->create()
            ->setCommandName($commandName)
            ->setCommandParams($commandParams)
            ->setStatus(CommandScheduleInterface::STATUS_PENDING);

        return $this->save($commandSchedule);
    }

    public function updateStatus(CommandScheduleInterface $commandSchedule, string $status): CommandScheduleInterface
    {
        return $this->save($commandSchedule->setStatus($status));
    }

    public function updateResult(CommandScheduleInterface $commandSchedule, string $result): CommandScheduleInterface
    {
        return $this->save($commandSchedule->setResult($result));
    }

    public function getById(int $id): CommandScheduleInterface
    {
        $commandSchedule = $this->commandScheduleFactory->create();
        $this->commandScheduleResource->load($commandSchedule, $id);

        if (!$commandSchedule->getId()) {
            throw new NoSuchEntityException(__("Command Schedule with id '%1' not found", $id));
        }

        return $commandSchedule;
    }

    public function getList(SearchCriteria $searchCriteria): CommandScheduleSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * The oldest schedule with the given status, or null when there is none
     */
    public function getOneByStatus(string $status): ?CommandScheduleInterface
    {
        $schedule = $this->collectionFactory->create()
            ->addFieldToFilter(CommandScheduleInterface::STATUS, $status)
            ->setOrder(CommandScheduleInterface::SCHEDULE_ID, 'ASC')
            ->setPageSize(1)
            ->getFirstItem();

        return $schedule->getId() ? $schedule : null;
    }

    public function getAll(): CommandScheduleSearchResultsInterface
    {
        return $this->getList($this->searchCriteriaBuilder->create());
    }

    public function delete(CommandScheduleInterface $commandSchedule): bool
    {
        try {
            $this->commandScheduleResource->delete($commandSchedule);
        } catch (Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete the command schedule: %1', $e->getMessage()), $e);
        }

        return true;
    }

    public function deleteById(int $id): bool
    {
        return $this->delete($this->getById($id));
    }
}
