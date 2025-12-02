<?php
/**
 * Data Helper
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Helper_Data extends Mage_Core_Helper_Abstract
{
    const XML_PATH_ENABLED = 'greenview_viewer/general/enabled';
    const XML_PATH_COMPANY_TOKEN = 'greenview_viewer/general/company_token';
    const XML_PATH_SANDBOX_MODE = 'greenview_viewer/general/sandbox_mode';
    const XML_PATH_CACHE_LIFETIME = 'greenview_viewer/cache/cache_lifetime';

    const PRODUCTION_API_URL = 'https://api.green-view.nl/integration';
    const SANDBOX_API_URL = 'https://api-stg.green-view.nl/integration';

    /**
     * Check if module is enabled
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled($storeId = null)
    {
        return Mage::getStoreConfigFlag(self::XML_PATH_ENABLED, $storeId);
    }

    /**
     * Get company token (decrypted)
     *
     * @param int|null $storeId
     * @return string
     */
    public function getCompanyToken($storeId = null)
    {
        $token = Mage::getStoreConfig(self::XML_PATH_COMPANY_TOKEN, $storeId);

        if ($token) {
            $encryptor = Mage::helper('core');
            return $encryptor->decrypt($token);
        }

        return '';
    }

    /**
     * Check if sandbox mode is enabled
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isSandboxMode($storeId = null)
    {
        return Mage::getStoreConfigFlag(self::XML_PATH_SANDBOX_MODE, $storeId);
    }

    /**
     * Get API base URL
     *
     * @param int|null $storeId
     * @return string
     */
    public function getApiBaseUrl($storeId = null)
    {
        return $this->isSandboxMode($storeId) ? self::SANDBOX_API_URL : self::PRODUCTION_API_URL;
    }

    /**
     * Get cache lifetime in seconds
     *
     * @param int|null $storeId
     * @return int
     */
    public function getCacheLifetime($storeId = null)
    {
        $lifetime = Mage::getStoreConfig(self::XML_PATH_CACHE_LIFETIME, $storeId);
        return $lifetime !== null ? (int)$lifetime : 86400; // Default 24 hours
    }
}
