<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\DataObject;
use Magento\Framework\Registry;
use Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

/**
 * The form to schedule a command: first choose the command, then fill in its options and arguments
 */
class Create extends Schedule implements HttpGetActionInterface
{
    /**
     * Where the form's blocks find the request's parameters (like the chosen command)
     */
    public const FORM_DATA_REGISTRY_KEY = 'tkotosz_command_scheduler_data_container';

    public function __construct(
        Context $context,
        private readonly Registry $coreRegistry,
    ) {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $this->coreRegistry->register(self::FORM_DATA_REGISTRY_KEY, new DataObject($this->getRequest()->getParams()));

        /** @var Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Tkotosz_CommandScheduler::manage_schedules');
        $resultPage->getConfig()->getTitle()->prepend(__('Schedule Command'));

        return $resultPage;
    }
}
