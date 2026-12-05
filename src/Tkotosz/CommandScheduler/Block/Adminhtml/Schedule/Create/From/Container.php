<?php

declare(strict_types=1);

namespace Tkotosz\CommandScheduler\Block\Adminhtml\Schedule\Create\From;

use Magento\Backend\Block\Widget\Context as WidgetContext;
use Magento\Backend\Block\Widget\Form\Container as BaseFormContainer;
use Magento\Framework\Registry;
use Tkotosz\CommandScheduler\Controller\Adminhtml\Schedule\Create;

class Container extends BaseFormContainer
{
    /**
     * Core registry
     *
     * @var Registry
     */
    protected $coreRegistry = null;

    /**
     * @param WidgetContext $context
     * @param Registry $registry
     * @param array $data
     */
    public function __construct(
        WidgetContext $context,
        Registry $registry,
        array $data = []
    ) {
        $this->coreRegistry = $registry;
        parent::__construct($context, $data);
    }

    /**
     * Internal constructor
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_objectId = 'schedule_id';
        $this->_blockGroup = 'Tkotosz_CommandScheduler';
        $this->_controller = 'adminhtml_schedule';
        $this->_mode = 'create';
        parent::_construct();
    }

    
    public function getFromData()
    {
        return $this->coreRegistry->registry(Create::FORM_DATA_REGISTRY_KEY);
    }

    /**
     * Prepare layout.
     * Adding save_and_continue button
     *
     * @return $this
     */
    protected function _preparelayout()
    {
        if (!$this->getFromData()->getData('command')) {
            $this->removeButton('save');
        }

        return parent::_prepareLayout();
    }

    /**
     * Return translated header text depending on creating/editing action
     *
     * @return \Magento\Framework\Phrase
     */
    public function getHeaderText()
    {
        return __('New Schedule');
    }

    /**
     * Return save url for edit form
     *
     * @return string
     */
    public function getSaveUrl()
    {
        return $this->getUrl('tkotosz_commandscheduler/schedule/save', ['_current' => false, 'back' => null]);
    }
}
