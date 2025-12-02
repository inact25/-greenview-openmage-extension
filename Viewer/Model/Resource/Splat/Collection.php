<?php
/**
 * Splat Collection
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Model_Resource_Splat_Collection extends Mage_Core_Model_Resource_Db_Collection_Abstract
{
    /**
     * Initialize collection
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('greenview_viewer/splat');
    }
}
