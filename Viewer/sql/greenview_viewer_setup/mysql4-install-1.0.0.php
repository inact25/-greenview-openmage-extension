<?php
/**
 * GreenView Viewer - Database Install Script
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 * @author     Angga Pixa
 * @copyright  Copyright (c) 2025 GreenView
 */

$installer = $this;
$installer->startSetup();

$connection = $installer->getConnection();

/**
 * Create table 'greenview_splats' if not exists
 */
if (!$connection->isTableExists($installer->getTable('greenview_splats'))) {
    $table = $connection->newTable($installer->getTable('greenview_splats'))
        ->addColumn('id', Varien_Db_Ddl_Table::TYPE_TEXT, 36, array(
            'nullable' => false,
            'primary'  => true,
        ), 'Splat ID (UUID from API)')
        ->addColumn('name', Varien_Db_Ddl_Table::TYPE_TEXT, 255, array(
            'nullable' => false,
        ), 'Splat Name')
        ->addColumn('description', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Splat Description')
        ->addColumn('slug', Varien_Db_Ddl_Table::TYPE_TEXT, 255, array(
            'nullable' => true,
        ), 'Splat Slug')
        ->addColumn('file_type', Varien_Db_Ddl_Table::TYPE_TEXT, 20, array(
            'nullable' => true,
        ), 'File Type (splat, ply, gltf, glb)')
        ->addColumn('file_url', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'File URL')
        ->addColumn('file_ar_url', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'AR File URL')
        ->addColumn('thumbnail_url', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Thumbnail URL')
        ->addColumn('ar_short_link', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'AR Short Link')
        ->addColumn('viewer_short_link', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Viewer Short Link')
        ->addColumn('ar_enabled', Varien_Db_Ddl_Table::TYPE_SMALLINT, null, array(
            'nullable' => false,
            'default'  => '1',
        ), 'AR Enabled')
        ->addColumn('plugin_config', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Plugin Configuration (JSON)')
        ->addColumn('created_at', Varien_Db_Ddl_Table::TYPE_TIMESTAMP, null, array(
            'nullable' => true,
        ), 'Created At')
        ->addColumn('updated_at', Varien_Db_Ddl_Table::TYPE_TIMESTAMP, null, array(
            'nullable' => true,
        ), 'Updated At')
        ->addColumn('data_json', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Full Data JSON')
        ->addIndex($installer->getIdxName('greenview_splats', array('slug')),
            array('slug'))
        ->addIndex($installer->getIdxName('greenview_splats', array('name')),
            array('name'))
        ->setComment('GreenView Splats');
    $connection->createTable($table);
}

/**
 * Create table 'greenview_api_logs' if not exists
 */
if (!$connection->isTableExists($installer->getTable('greenview_api_logs'))) {
    $table = $connection->newTable($installer->getTable('greenview_api_logs'))
        ->addColumn('log_id', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'identity' => true,
            'unsigned' => true,
            'nullable' => false,
            'primary'  => true,
        ), 'Log ID')
        ->addColumn('timestamp', Varien_Db_Ddl_Table::TYPE_TIMESTAMP, null, array(
            'nullable' => false,
            'default'  => Varien_Db_Ddl_Table::TIMESTAMP_INIT,
        ), 'Timestamp')
        ->addColumn('operation', Varien_Db_Ddl_Table::TYPE_TEXT, 100, array(
            'nullable' => false,
        ), 'Operation')
        ->addColumn('url', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => false,
        ), 'API URL')
        ->addColumn('request_headers', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Request Headers (JSON)')
        ->addColumn('request_timeout', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'nullable' => true,
        ), 'Request Timeout')
        ->addColumn('error_message', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => false,
        ), 'Error Message')
        ->addColumn('response_code', Varien_Db_Ddl_Table::TYPE_INTEGER, null, array(
            'nullable' => true,
        ), 'Response Code')
        ->addColumn('response_body_preview', Varien_Db_Ddl_Table::TYPE_TEXT, null, array(
            'nullable' => true,
        ), 'Response Body Preview')
        ->addColumn('user_ip', Varien_Db_Ddl_Table::TYPE_TEXT, 45, array(
            'nullable' => true,
        ), 'User IP')
        ->addColumn('user_agent', Varien_Db_Ddl_Table::TYPE_TEXT, 255, array(
            'nullable' => true,
        ), 'User Agent')
        ->addIndex($installer->getIdxName('greenview_api_logs', array('timestamp')),
            array('timestamp'))
        ->addIndex($installer->getIdxName('greenview_api_logs', array('operation')),
            array('operation'))
        ->setComment('GreenView API Error Logs');
    $connection->createTable($table);
}

/**
 * Add product attributes if they don't exist
 */
$entityTypeId = $installer->getEntityTypeId('catalog_product');

// Check if greenview_splat_slug exists
$attributeId = $installer->getAttributeId($entityTypeId, 'greenview_splat_slug');
if (!$attributeId) {
    $installer->addAttribute('catalog_product', 'greenview_splat_slug', array(
        'type'              => 'varchar',
        'backend'           => '',
        'frontend'          => '',
        'label'             => 'GreenView Splat Slug',
        'input'             => 'select',
        'class'             => '',
        'source'            => 'greenview_viewer/source_splatOptions',
        'global'            => Mage_Catalog_Model_Resource_Eav_Attribute::SCOPE_STORE,
        'visible'           => true,
        'required'          => false,
        'user_defined'      => true,
        'default'           => '',
        'searchable'        => false,
        'filterable'        => false,
        'comparable'        => false,
        'visible_on_front'  => false,
        'unique'            => false,
        'apply_to'          => 'simple,configurable,grouped,bundle',
        'is_configurable'   => false,
        'used_in_product_listing' => true,
        'group'             => 'General'
    ));
}

// Check if greenview_enable_3d exists
$attributeId = $installer->getAttributeId($entityTypeId, 'greenview_enable_3d');
if (!$attributeId) {
    $installer->addAttribute('catalog_product', 'greenview_enable_3d', array(
        'type'              => 'int',
        'backend'           => '',
        'frontend'          => '',
        'label'             => 'Enable 3D Viewer',
        'input'             => 'boolean',
        'class'             => '',
        'source'            => 'eav/entity_attribute_source_boolean',
        'global'            => Mage_Catalog_Model_Resource_Eav_Attribute::SCOPE_STORE,
        'visible'           => true,
        'required'          => false,
        'user_defined'      => true,
        'default'           => '0',
        'searchable'        => false,
        'filterable'        => false,
        'comparable'        => false,
        'visible_on_front'  => false,
        'unique'            => false,
        'apply_to'          => 'simple,configurable,grouped,bundle',
        'is_configurable'   => false,
        'used_in_product_listing' => true,
        'group'             => 'General'
    ));
}

// Check if greenview_enable_ar exists
$attributeId = $installer->getAttributeId($entityTypeId, 'greenview_enable_ar');
if (!$attributeId) {
    $installer->addAttribute('catalog_product', 'greenview_enable_ar', array(
        'type'              => 'int',
        'backend'           => '',
        'frontend'          => '',
        'label'             => 'Enable AR Button',
        'input'             => 'boolean',
        'class'             => '',
        'source'            => 'eav/entity_attribute_source_boolean',
        'global'            => Mage_Catalog_Model_Resource_Eav_Attribute::SCOPE_STORE,
        'visible'           => true,
        'required'          => false,
        'user_defined'      => true,
        'default'           => '0',
        'searchable'        => false,
        'filterable'        => false,
        'comparable'        => false,
        'visible_on_front'  => false,
        'unique'            => false,
        'apply_to'          => 'simple,configurable,grouped,bundle',
        'is_configurable'   => false,
        'used_in_product_listing' => true,
        'group'             => 'General'
    ));
}

$installer->endSetup();
