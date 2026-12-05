<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

/**
 * The list of scheduled commands
 */
class Index extends Schedule implements HttpGetActionInterface
{
    public function execute(): Page
    {
        /** @var Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Tkotosz_CommandScheduler::manage_schedules');
        $resultPage->getConfig()->getTitle()->prepend(__('Scheduled Commands'));

        return $resultPage;
    }
}
