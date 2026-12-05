<?php

namespace Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\NoSuchEntityException;
use Tkotosz\CommandScheduler\Api\CommandScheduleRepositoryInterface;
use Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule;

class ViewResult extends Schedule
{
    /**
     * @var CommandScheduleRepositoryInterface
     */
    private $commandScheduleRepository;

    /**
     * @var Escaper
     */
    private $escaper;

    public function __construct(
        Context $context,
        CommandScheduleRepositoryInterface $commandScheduleRepository,
        Escaper $escaper
    ) {
        parent::__construct($context);
        $this->commandScheduleRepository = $commandScheduleRepository;
        $this->escaper = $escaper;
    }

    /**
     * Shows the output of a scheduled command (escaped: it can contain anything the command printed)
     *
     * @return ResponseInterface
     */
    public function execute()
    {
        /** @var Http $response */
        $response = $this->getResponse();

        try {
            $schedule = $this->commandScheduleRepository->getById((int) $this->getRequest()->getParam('id'));
        } catch (NoSuchEntityException $exception) {
            $response->setHttpResponseCode(404);
            $response->setBody($this->escaper->escapeHtml($exception->getMessage()));

            return $response;
        }

        $response->setBody(nl2br($this->escaper->escapeHtml((string) $schedule->getResult())));

        return $response;
    }
}
