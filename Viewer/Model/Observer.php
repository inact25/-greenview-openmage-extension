<?php
/**
 * Observer Model
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Model_Observer
{
    /**
     * Add GreenView attributes to product collection
     *
     * @param Varien_Event_Observer $observer
     * @return void
     */
    public function addGreenviewAttributesToCollection(Varien_Event_Observer $observer)
    {
        $collection = $observer->getEvent()->getCollection();

        if ($collection instanceof Mage_Catalog_Model_Resource_Product_Collection) {
            $collection->addAttributeToSelect('greenview_splat_slug');
            $collection->addAttributeToSelect('greenview_enable_3d');
            $collection->addAttributeToSelect('greenview_enable_ar');
        }
    }
}
