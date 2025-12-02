<?php
/**
 * Splat Options Source Model
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

class GreenView_Viewer_Model_Source_SplatOptions
{
    /**
     * Get options array for select field
     *
     * @return array
     */
    public function getAllOptions()
    {
        $collection = Mage::getModel('greenview_viewer/splat')->getCollection()
            ->addFieldToSelect(array('id', 'name', 'slug'))
            ->setOrder('name', 'ASC');

        $options = array();
        $options[] = array('value' => '', 'label' => Mage::helper('greenview_viewer')->__('-- Please Select --'));

        foreach ($collection as $splat) {
            $label = $splat->getName();
            if ($splat->getSlug()) {
                $label .= ' (' . $splat->getSlug() . ')';
            }
            $options[] = array(
                'value' => $splat->getId(),
                'label' => $label
            );
        }

        return $options;
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toOptionArray()
    {
        return $this->getAllOptions();
    }
}
