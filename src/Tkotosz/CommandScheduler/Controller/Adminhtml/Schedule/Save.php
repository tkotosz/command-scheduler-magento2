<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

use Exception;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Psr\Log\LoggerInterface;
use Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;
use Tkotosz\CommandScheduler\Request\Factory\CreateCommandScheduleRequestFactory;
use Tkotosz\CommandScheduler\Request\Processor\CreateCommandScheduleRequestProcessor;

class Save extends Schedule implements HttpPostActionInterface
{
    public const SUCCESS_PATH = 'tkotosz_commandscheduler/schedule/index';

    public const ERROR_PATH = 'tkotosz_commandscheduler/schedule/create';

    public function __construct(
        Context $context,
        private readonly LoggerInterface $logger,
        private readonly CreateCommandScheduleRequestFactory $requestFactory,
        private readonly CreateCommandScheduleRequestProcessor $requestProcessor,
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        try {
            $this->requestProcessor->process($this->requestFactory->createFromHttpRequest($this->getRequest()));
            $this->messageManager->addSuccessMessage(__('Command scheduled.'));
            $path = self::SUCCESS_PATH;
        } catch (Exception $e) {
            $this->logger->critical($e);
            $this->_getSession()->setScheduleFormData($this->getRequest()->getParams());
            $this->messageManager->addErrorMessage(
                __('An error occurred whilst scheduling the command: %1', $e->getMessage())
            );
            $path = self::ERROR_PATH;
        }

        return $this->resultRedirectFactory->create()->setPath($path);
    }
}
