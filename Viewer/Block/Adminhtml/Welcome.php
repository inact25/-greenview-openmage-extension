<?php
/**
 * Welcome Block
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Block_Adminhtml_Welcome extends Mage_Adminhtml_Block_Template
{
    public function __construct()
    {
        parent::__construct();
        $this->setTemplate('greenview/welcome.phtml');
    }

    /**
     * Get module version
     */
    public function getModuleVersion()
    {
        return (string)Mage::getConfig()->getNode()->modules->GreenView_Viewer->version;
    }

    /**
     * Check if module is enabled
     */
    public function isModuleEnabled()
    {
        return Mage::helper('greenview_viewer')->isEnabled();
    }

    /**
     * Get API base URL
     */
    public function getApiBaseUrl()
    {
        return Mage::helper('greenview_viewer')->getApiBaseUrl();
    }

    /**
     * Check if token is configured
     */
    public function hasApiToken()
    {
        $token = Mage::helper('greenview_viewer')->getCompanyToken();
        return !empty($token);
    }

    /**
     * Get config URL
     */
    public function getConfigUrl()
    {
        return $this->getUrl('adminhtml/system_config/edit', array('section' => 'greenview_viewer'));
    }

    /**
     * Get sync URL
     */
    public function getSyncUrl()
    {
        return $this->getUrl('greenview/sync/index');
    }

    /**
     * Get splats count
     */
    public function getSplatsCount()
    {
        return Mage::getModel('greenview_viewer/splat')->getCollection()->getSize();
    }
}
