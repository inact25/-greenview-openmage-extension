<?php
/**
 * Builder Controller
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Adminhtml_BuilderController extends Mage_Adminhtml_Controller_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('greenview/builder');
        $this->_title($this->__('GreenView'))->_title($this->__('Shortcode Builder'));
        $this->renderLayout();
    }

    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('greenview/builder');
    }
}
