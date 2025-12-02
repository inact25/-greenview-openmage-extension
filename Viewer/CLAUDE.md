# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Module Overview

**GreenView_Viewer** (v1.0.0) - Magento 1 module for integrating GreenView 3D Splat viewers and AR functionality.

**Status:** Partial conversion from Magento 2 (v3.1.1) - Core architecture complete, controllers/blocks/templates pending.

**Original M2 Module:** `/home/angga/Projects/magento-boiler/app/code/GreenView/Viewer`

## What Has Been Converted

✅ Complete:
- Module configuration (config.xml, system.xml)
- Database schema (2 tables + 3 product attributes)
- Model layer (Splat, ApiLog, Collections, Source models)
- Helpers (Data, FileCache)
- Observer (product attribute loading)
- Admin menu and ACL structure

⚠️ Pending:
- All controllers (admin and frontend)
- All blocks (admin and frontend)
- All templates and layouts
- Widgets
- API integration (Service classes)
- JavaScript and CSS assets

## Architecture Differences: M2 vs M1

### File Locations

| Component | Magento 2 | Magento 1 |
|-----------|-----------|-----------|
| Module code | `app/code/GreenView/Viewer/` | `app/code/local/GreenView/Viewer/` |
| Module declaration | `registration.php` | `app/etc/modules/GreenView_Viewer.xml` |
| Configuration | Multiple XML files | `etc/config.xml` |
| Templates (admin) | `view/adminhtml/templates/` | `app/design/adminhtml/default/default/template/greenview/` |
| Templates (frontend) | `view/frontend/templates/` | `app/design/frontend/base/default/template/greenview/` |
| Layouts | `view/.../layout/` | `app/design/.../layout/` |

### Code Patterns

**Dependency Injection → Factory Pattern:**
```php
// M2: Constructor injection
public function __construct(
    \GreenView\Viewer\Helper\Data $helper
) {
    $this->helper = $helper;
}

// M1: Factory pattern
public function someMethod()
{
    $helper = Mage::helper('greenview_viewer');
}
```

**Namespace → Underscore:**
```php
// M2
namespace GreenView\Viewer\Model;
class Splat extends AbstractModel {}

// M1
class GreenView_Viewer_Model_Splat extends Mage_Core_Model_Abstract {}
```

**Resource Models:**
```php
// M2
use GreenView\Viewer\Model\ResourceModel\Splat as SplatResource;
$this->_init(SplatResource::class);

// M1
$this->_init('greenview_viewer/splat');
```

## Development Commands

### Module Operations

**Working directory:** `/home/angga/Projects/magento-lts`

**Enable/disable module:**
```bash
# Check if enabled
cat app/etc/modules/GreenView_Viewer.xml | grep active

# Clear cache
rm -rf var/cache/*
```

**After code changes:**
```bash
# Clear cache
rm -rf var/cache/*

# If using compilation
php shell/compiler.php clear
php shell/compiler.php compile

# Reindex if needed
php shell/indexer.php --reindexall
```

**After database schema changes:**
- Increment version in `etc/config.xml`
- Create upgrade script: `sql/greenview_viewer_setup/mysql4-upgrade-X.Y.Z-X.Y.Z+1.php`
- Clear cache: `rm -rf var/cache/*`

### Database Operations

**Check tables:**
```bash
mysql -e "SHOW TABLES LIKE 'greenview%'"
```

**Check product attributes:**
```bash
mysql -e "SELECT attribute_code, frontend_label FROM eav_attribute WHERE attribute_code LIKE 'greenview%'"
```

**Check module version:**
```bash
mysql -e "SELECT * FROM core_resource WHERE code = 'greenview_viewer_setup'"
```

### Debugging

**Enable developer mode:**
```php
// index.php - change to developer mode
Mage::setIsDeveloperMode(true);
```

**View logs:**
```bash
tail -f var/log/system.log
tail -f var/log/exception.log
```

**Template hints:**
System > Configuration > Developer > Debug > Template Path Hints = Yes

## Conversion Guidelines

When converting M2 components to M1:

### Controllers

**M2 Controller:**
```php
namespace GreenView\Viewer\Controller\Adminhtml\Sync;

class Index extends \Magento\Backend\App\Action
{
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->prepend(__('Sync Splats'));
        return $resultPage;
    }
}
```

**M1 Controller:**
```php
class GreenView_Viewer_Adminhtml_SyncController extends Mage_Adminhtml_Controller_Action
{
    public function indexAction()
    {
        $this->loadLayout();
        $this->_setActiveMenu('greenview/sync');
        $this->_title($this->__('GreenView'))->_title($this->__('Sync Splats'));
        $this->renderLayout();
    }

    protected function _isAllowed()
    {
        return Mage::getSingleton('admin/session')->isAllowed('greenview/sync');
    }
}
```

### Blocks

**M2 Block:**
```php
namespace GreenView\Viewer\Block\Adminhtml;

class Welcome extends \Magento\Backend\Block\Template
{
    protected $_template = 'GreenView_Viewer::welcome/index.phtml';
}
```

**M1 Block:**
```php
class GreenView_Viewer_Block_Adminhtml_Welcome extends Mage_Adminhtml_Block_Template
{
    public function __construct()
    {
        $this->setTemplate('greenview/welcome/index.phtml');
        parent::__construct();
    }
}
```

### Templates

**M2 Template:**
```php
<?= $block->escapeHtml($block->getSplatName()) ?>
<?php echo $this->getChildHtml('splat_grid'); ?>
```

**M1 Template:**
```php
<?php echo $this->escapeHtml($this->getSplatName()) ?>
<?php echo $this->getChildHtml('splat_grid') ?>
```

### Models with HTTP Requests

**M2 (uses Framework HTTP Client):**
```php
use Magento\Framework\HTTP\Client\Curl;

$this->curl->setTimeout(60);
$this->curl->addHeader('Authorization', 'Bearer ' . $token);
$this->curl->get($url);
$response = $this->curl->getBody();
```

**M1 (uses Varien HTTP):**
```php
$http = new Varien_Http_Adapter_Curl();
$http->setConfig(array(
    'timeout' => 60
));
$http->write(Zend_Http_Client::GET, $url, '1.1', array(
    'Authorization: Bearer ' . $token
));
$response = $http->read();
$http->close();

// Parse response
$responseBody = preg_split('/^\r?$/m', $response, 2);
$responseBody = trim($responseBody[1]);
```

### JSON Handling

**M2:**
```php
use Magento\Framework\Serialize\Serializer\Json;

$this->json->serialize($data);
$this->json->unserialize($jsonString);
```

**M1:**
```php
// Built-in PHP functions
json_encode($data);
json_decode($jsonString, true);

// Or Zend_Json
Zend_Json::encode($data);
Zend_Json::decode($jsonString);
```

## Common Patterns

### Getting Configuration Values

```php
// Helper method
$enabled = Mage::helper('greenview_viewer')->isEnabled();

// Direct access
$value = Mage::getStoreConfig('greenview_viewer/general/company_token');

// Boolean
$flag = Mage::getStoreConfigFlag('greenview_viewer/general/enabled');
```

### Loading Models

```php
// Load by ID
$splat = Mage::getModel('greenview_viewer/splat')->load($id);

// Load collection
$collection = Mage::getModel('greenview_viewer/splat')->getCollection()
    ->addFieldToFilter('slug', $slug)
    ->setOrder('name', 'ASC');

// Get first item
$splat = $collection->getFirstItem();
```

### Saving Models

```php
$splat = Mage::getModel('greenview_viewer/splat');
$splat->setData('name', 'Test Splat');
$splat->setData('slug', 'test-splat');
try {
    $splat->save();
} catch (Exception $e) {
    Mage::logException($e);
}
```

### Admin Grids

**Basic grid block structure:**
```php
class GreenView_Viewer_Block_Adminhtml_Splats_Grid extends Mage_Adminhtml_Block_Widget_Grid
{
    protected function _prepareCollection()
    {
        $collection = Mage::getModel('greenview_viewer/splat')->getCollection();
        $this->setCollection($collection);
        return parent::_prepareCollection();
    }

    protected function _prepareColumns()
    {
        $this->addColumn('id', array(
            'header' => Mage::helper('greenview_viewer')->__('ID'),
            'index' => 'id',
        ));
        $this->addColumn('name', array(
            'header' => Mage::helper('greenview_viewer')->__('Name'),
            'index' => 'name',
        ));
        return parent::_prepareColumns();
    }
}
```

## File Paths

**Module root:** `/home/angga/Projects/magento-lts/app/code/local/GreenView/Viewer/`

**Media directory:** `/home/angga/Projects/magento-lts/media/greenview-splats/`

**Admin templates:** `/home/angga/Projects/magento-lts/app/design/adminhtml/default/default/template/greenview/`

**Frontend templates:** `/home/angga/Projects/magento-lts/app/design/frontend/base/default/template/greenview/`

## Next Steps for Completion

1. **Create API integration** (`Model/Api.php`)
   - Convert `Service/ApiClient.php` from M2
   - Use Varien_Http_Adapter_Curl
   - Implement token validation and splat fetching

2. **Create admin controllers** (`controllers/Adminhtml/`)
   - SyncController.php - Manual sync
   - SplatsController.php - Manage splats grid
   - LogsController.php - API logs grid
   - WelcomeController.php - Welcome dashboard
   - BuilderController.php - Shortcode builder

3. **Create admin blocks** (`Block/Adminhtml/`)
   - Grid containers and renderers
   - System config buttons
   - Welcome page blocks

4. **Create frontend blocks** (`Block/`)
   - Viewer.php - 3D viewer
   - Arbutton.php - AR button
   - Product/View.php - Product integration

5. **Create templates and layouts**
   - Admin and frontend templates
   - Layout XML files
   - JavaScript and CSS assets

## Reference

- **Magento 1 root:** `/home/angga/Projects/magento-lts`
- **Magento 2 original:** `/home/angga/Projects/magento-boiler/app/code/GreenView/Viewer`
- **M2 Documentation:** See M2 module's CLAUDE.md
- **OpenMage Docs:** https://docs.openmage.org/

## Important Notes

- Always clear cache after code changes: `rm -rf var/cache/*`
- Test in non-production environment first
- Database changes require version increment
- ACL permissions already configured in config.xml
- Product attributes are created during installation
- File cache directory created automatically at `media/greenview-splats/`
