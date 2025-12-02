<?php
/**
 * Splats Controller
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Adminhtml_SplatsController extends Mage_Adminhtml_Controller_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('greenview/splats');
        $this->_title($this->__('GreenView'))->_title($this->__('Manage Splats'));
        $this->renderLayout();
    }

    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('greenview/splats');
    }
}
