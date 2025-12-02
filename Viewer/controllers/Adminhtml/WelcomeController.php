<?php
/**
 * Welcome Controller
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Adminhtml_WelcomeController extends Mage_Adminhtml_Controller_Action
{
    /**
     * Welcome page
     */
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('greenview/welcome');
        $this->_title($this->__('GreenView'))->_title($this->__('Welcome'));
        $this->renderLayout();
    }

    /**
     * Check ACL permissions
     */
    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('greenview/welcome');
    }
}
