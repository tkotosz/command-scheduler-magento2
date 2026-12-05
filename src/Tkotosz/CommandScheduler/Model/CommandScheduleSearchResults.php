<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Model;

use Magento\Framework\Api\SearchResults;
use Tkotosz\CommandScheduler\Api\Data\CommandScheduleSearchResultsInterface;

/**
 * Magento's search results, with the return types of CommandScheduleSearchResultsInterface
 */
class CommandScheduleSearchResults extends SearchResults implements CommandScheduleSearchResultsInterface
{
    public function getItems(): array
    {
        return parent::getItems() ?? [];
    }

    public function setItems(array $items): CommandScheduleSearchResultsInterface
    {
        parent::setItems($items);

        return $this;
    }
}
