<?php
/**
 * File Cache Helper
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Helper_FileCache extends Mage_Core_Helper_Abstract
{
    const CACHE_DIR = 'greenview-splats';

    /**
     * Get cached file URL
     *
     * @param array $splatData
     * @return string|null
     */
    public function getCachedFileUrl($splatData)
    {
        if (empty($splatData['file_url'])) {
            return null;
        }

        $fileExtension = $this->getFileExtension($splatData);
        $fileName = 'splat_' . $splatData['id'] . '.' . $fileExtension;

        $mediaPath = Mage::getBaseDir('media');
        $cachePath = $mediaPath . DS . self::CACHE_DIR;
        $filePath = $cachePath . DS . $fileName;

        // Check if cached and not expired
        if (file_exists($filePath)) {
            $cacheLifetime = Mage::helper('greenview_viewer')->getCacheLifetime();
            if ($cacheLifetime == 0 || (time() - filemtime($filePath) < $cacheLifetime)) {
                return $this->getCachedFilePublicUrl($fileName);
            }
        }

        // Download file
        try {
            if (!is_dir($cachePath)) {
                mkdir($cachePath, 0777, true);
            }

            $http = new Varien_Http_Adapter_Curl();
            $http->setConfig(array(
                'timeout' => 60,
                'useragent' => 'Magento/GreenView Viewer'
            ));
            $http->write(Zend_Http_Client::GET, $splatData['file_url']);
            $response = $http->read();
            $http->close();

            if ($response !== false) {
                $responseBody = preg_split('/^\r?$/m', $response, 2);
                $responseBody = trim($responseBody[1]);

                if ($responseBody) {
                    file_put_contents($filePath, $responseBody);
                    return $this->getCachedFilePublicUrl($fileName);
                }
            }
        } catch (Exception $e) {
            Mage::logException($e);
        }

        return null;
    }

    /**
     * Get file extension
     *
     * @param array $splatData
     * @return string
     */
    protected function getFileExtension($splatData)
    {
        // Try fileType field
        if (!empty($splatData['file_type'])) {
            return $splatData['file_type'];
        }

        // Extract from URL
        if (!empty($splatData['file_url'])) {
            $urlPath = parse_url($splatData['file_url'], PHP_URL_PATH);
            $pathInfo = pathinfo($urlPath);
            if (!empty($pathInfo['extension'])) {
                return $pathInfo['extension'];
            }
        }

        return 'splat';
    }

    /**
     * Get cached file public URL
     *
     * @param string $fileName
     * @return string
     */
    protected function getCachedFilePublicUrl($fileName)
    {
        $mediaUrl = Mage::getBaseUrl(Mage_Core_Model_Store::URL_TYPE_MEDIA);
        return $mediaUrl . self::CACHE_DIR . '/' . $fileName;
    }

    /**
     * Clear cache for specific splat
     *
     * @param string $splatId
     * @return int Number of files deleted
     */
    public function clearCache($splatId = null)
    {
        $mediaPath = Mage::getBaseDir('media');
        $cachePath = $mediaPath . DS . self::CACHE_DIR;
        $deletedCount = 0;

        if ($splatId) {
            $patterns = array('splat', 'ply', 'gltf', 'glb');
            foreach ($patterns as $ext) {
                $fileName = 'splat_' . $splatId . '.' . $ext;
                $filePath = $cachePath . DS . $fileName;
                if (file_exists($filePath)) {
                    unlink($filePath);
                    $deletedCount++;
                }
            }
        } else {
            // Clear all
            if (is_dir($cachePath)) {
                $files = glob($cachePath . '/*');
                $deletedCount = count($files);
                foreach ($files as $file) {
                    if (is_file($file)) {
                        unlink($file);
                    }
                }
            }
        }

        return $deletedCount;
    }
}
