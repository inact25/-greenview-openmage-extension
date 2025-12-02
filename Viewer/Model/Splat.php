<?php
/**
 * Splat Model
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Model_Splat extends Mage_Core_Model_Abstract
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('greenview_viewer/splat');
    }

    /**
     * Get plugin config as array
     *
     * @return array|null
     */
    public function getPluginConfigArray()
    {
        $config = $this->getData('plugin_config');
        if ($config && is_string($config)) {
            return json_decode($config, true);
        }
        return null;
    }

    /**
     * Get data JSON as array
     *
     * @return array|null
     */
    public function getDataJsonArray()
    {
        $data = $this->getData('data_json');
        if ($data && is_string($data)) {
            return json_decode($data, true);
        }
        return null;
    }

    /**
     * Set plugin config from array
     *
     * @param array $config
     * @return $this
     */
    public function setPluginConfigArray($config)
    {
        if (is_array($config)) {
            $this->setData('plugin_config', json_encode($config));
        }
        return $this;
    }

    /**
     * Set data JSON from array
     *
     * @param array $data
     * @return $this
     */
    public function setDataJsonArray($data)
    {
        if (is_array($data)) {
            $this->setData('data_json', json_encode($data));
        }
        return $this;
    }
}
