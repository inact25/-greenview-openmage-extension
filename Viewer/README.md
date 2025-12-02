# GreenView 3D Viewer - Magento 1 Extension

**Version:** 1.0.0
**Converted from:** Magento 2.3.7 (v3.1.1)
**Author:** Angga Pixa
**License:** Exclusively to GreenView

## Overview

This is a **partial conversion** of the GreenView 3D Viewer extension from Magento 2 to Magento 1 (OpenMage LTS).

### What Has Been Converted

✅ **Core Architecture:**
- Module declaration (`app/etc/modules/GreenView_Viewer.xml`)
- Main configuration (`etc/config.xml`)
- System configuration (`etc/system.xml`)
- Database schema (install script with 2 tables + 3 product attributes)

✅ **Models:**
- `Model/Splat.php` - Splat entity model
- `Model/Resource/Splat.php` - Splat resource model
- `Model/Resource/Splat/Collection.php` - Splat collection
- `Model/Apilog.php` - API log entity model
- `Model/Resource/Apilog.php` - API log resource model
- `Model/Resource/Apilog/Collection.php` - API log collection
- `Model/Source/SplatOptions.php` - Dropdown source for product attributes
- `Model/Observer.php` - Event observer for product collections

✅ **Helpers:**
- `Helper/Data.php` - Configuration helper
- `Helper/FileCache.php` - File caching system

✅ **Database:**
- `greenview_splats` table (stores 3D model metadata)
- `greenview_api_logs` table (stores API error logs)
- Product attributes: `greenview_splat_slug`, `greenview_enable_3d`, `greenview_enable_ar`

✅ **Admin Menu:**
- Welcome, Shortcode Builder, Manage Splats, Sync Splats, API Logs, Settings

✅ **ACL Permissions:**
- Full permission structure for all admin features

### What Needs Manual Completion

⚠️ **Critical Components (Required for Functionality):**

1. **Service Classes** (API integration)
   - Create `Model/Api.php` - API client for GreenView API
   - Create `Model/Syncmanager.php` - Splat sync manager
   - Convert logic from:
     - `Service/ApiClient.php` (M2)
     - `Service/SplatManager.php` (M2)

2. **Admin Controllers** (all under `controllers/Adminhtml/`)
   - `WelcomeController.php` - Welcome dashboard
   - `BuilderController.php` - Shortcode builder interface
   - `SplatsController.php` - Manage splats grid
   - `SyncController.php` - Manual sync functionality
   - `LogsController.php` - API logs grid
   - `System/ConfigController.php` - Config buttons (validate, invalidate, reset)

3. **Admin Blocks**
   - Grid containers and renderers for Splats and Logs
   - System config button blocks (validate, invalidate, reset)
   - Welcome page blocks
   - Shortcode builder blocks

4. **Frontend Blocks**
   - `Block/Viewer.php` - 3D viewer block
   - `Block/Arbutton.php` - AR button block
   - `Block/Product/View.php` - Product page integration

5. **Templates & Layouts**
   - Admin templates (`app/design/adminhtml/default/default/template/greenview/`)
   - Frontend templates (`app/design/frontend/base/default/template/greenview/`)
   - Layout XML files
   - CSS and JavaScript assets

6. **Widgets**
   - Widget configuration (`etc/widget.xml`)
   - Widget block classes

### Installation Instructions

#### 1. Enable the Module

```bash
cd /home/angga/Projects/magento-lts

# Clear cache
rm -rf var/cache/*

# Check module status
php shell/compiler.php state

# The module should already be active
# If you need to verify, check: app/etc/modules/GreenView_Viewer.xml
```

#### 2. Run Database Installation

```bash
# Navigate to System > Tools > Compilationin admin (if using compilation)
# Disable compilation first

# Clear cache again
rm -rf var/cache/*

# The install script should run automatically
# Check tables exist:
mysql -u your_user -p your_database -e "SHOW TABLES LIKE 'greenview%'"
```

Expected output:
```
greenview_splats
greenview_api_logs
```

#### 3. Verify Product Attributes

```bash
# Check attributes were created
mysql -u your_user -p your_database -e "
SELECT attribute_code, frontend_label, frontend_input
FROM eav_attribute
WHERE attribute_code LIKE 'greenview%'
"
```

Expected output:
```
greenview_splat_slug | GreenView Splat Slug | select
greenview_enable_3d  | Enable 3D Viewer     | boolean
greenview_enable_ar  | Enable AR Button     | boolean
```

#### 4. Configure Module

1. Login to admin panel
2. Navigate to **System > Configuration > GreenView > 3D Viewer Settings**
3. Configure:
   - Enable Module: Yes
   - Company API Token: Your token from https://green-view.nl
   - Sandbox Mode: No (for production) or Yes (for staging)
   - Cache Lifetime: 86400 (24 hours)
4. Click **Save Config**

### Configuration

**System Configuration Path:** `System > Configuration > GreenView > 3D Viewer Settings`

**Available Settings:**
- **Enable Module** - Yes/No toggle
- **Company API Token** - Encrypted API token
- **Sandbox Mode** - Use staging vs production API
- **Cache Lifetime** - File cache duration in seconds

### Architecture

#### Directory Structure

```
app/code/local/GreenView/Viewer/
├── Helper/
│   ├── Data.php                    ✅ Configuration helper
│   └── FileCache.php               ✅ File caching
├── Model/
│   ├── Resource/
│   │   ├── Apilog/
│   │   │   └── Collection.php      ✅ API log collection
│   │   ├── Apilog.php              ✅ API log resource
│   │   ├── Splat/
│   │   │   └── Collection.php      ✅ Splat collection
│   │   └── Splat.php               ✅ Splat resource
│   ├── Source/
│   │   └── SplatOptions.php        ✅ Dropdown options
│   ├── Apilog.php                  ✅ API log model
│   ├── Observer.php                ✅ Event observer
│   └── Splat.php                   ✅ Splat model
├── controllers/                    ⚠️ TODO
├── Block/                          ⚠️ TODO
├── etc/
│   ├── config.xml                  ✅ Main configuration
│   └── system.xml                  ✅ Admin configuration
└── sql/
    └── greenview_viewer_setup/
        └── mysql4-install-1.0.0.php ✅ Database install

app/etc/modules/
└── GreenView_Viewer.xml             ✅ Module declaration
```

### Key Differences from Magento 2

| Aspect | Magento 2 | Magento 1 |
|--------|-----------|-----------|
| **Namespace** | `GreenView\Viewer` | `GreenView_Viewer` |
| **DI** | Constructor injection | `Mage::getModel()`, `Mage::helper()` |
| **Config** | Multiple XML files | Single `config.xml` |
| **Database** | Declarative schema | Install/upgrade scripts |
| **Layouts** | `view/` directory | `app/design/` directory |
| **Service Classes** | `Service/` namespace | Typically `Model/` |
| **Resource Models** | `Model/ResourceModel/` | `Model/Resource/` |
| **Events** | `etc/events.xml` | `config.xml <events>` |
| **Routing** | `etc/routes.xml` | `config.xml <routers>` |

### API Integration

The module connects to GreenView's API to fetch 3D model data:

**Production API:** `https://api.green-view.nl/integration`
**Sandbox API:** `https://api-stg.green-view.nl/integration`

**Endpoints used:**
- `GET /company/splats?page={page}&limit={limit}` - Fetch paginated splats
- `POST /validate` - Validate API token

**Authentication:** Bearer token in `Authorization` header

### Development Roadmap

To complete this module, implement these components in order:

1. **Phase 1: API Integration** (Critical)
   - Create `Model/Api.php` with HTTP client
   - Implement token validation
   - Implement splat fetching with pagination
   - Add error logging to database

2. **Phase 2: Admin Controllers** (Critical)
   - Sync controller for manual splat sync
   - Splats grid controller
   - Logs grid controller
   - System config AJAX controllers

3. **Phase 3: Admin UI** (High Priority)
   - Grid blocks for splats and logs
   - System config button blocks
   - Welcome page blocks

4. **Phase 4: Frontend** (High Priority)
   - Viewer block and template
   - AR button block and template
   - Product page integration
   - JavaScript for 3D viewer

5. **Phase 5: Widgets** (Medium Priority)
   - Widget configuration
   - Widget blocks
   - Widget templates

6. **Phase 6: Polish** (Low Priority)
   - Shortcode builder
   - Advanced features
   - Additional templates

### Testing Checklist

- [ ] Module appears in `System > Configuration`
- [ ] Database tables created successfully
- [ ] Product attributes visible in product edit page
- [ ] Admin menu appears under "GreenView"
- [ ] Configuration can be saved
- [ ] API token can be entered and saved (encrypted)
- [ ] File cache directory created at `media/greenview-splats/`

### Troubleshooting

**Module not appearing:**
```bash
rm -rf var/cache/*
# Check: app/etc/modules/GreenView_Viewer.xml exists
# Verify <active>true</active>
```

**Database tables not created:**
```bash
# Check setup resource in config.xml
# Verify file: sql/greenview_viewer_setup/mysql4-install-1.0.0.php
# Check core_resource table for version number
```

**Attributes not appearing:**
```bash
# Clear EAV cache
# Reindex catalog attributes
php shell/indexer.php --reindexall
```

### Support

This is a conversion from the Magento 2 module. For reference:

- **M2 Repository:** https://github.com/inact25/greenview-magento-extension.git
- **M2 Documentation:** See `Viewer/README.md` in M2 module
- **API Documentation:** https://green-view.nl/documentation

### License

Exclusively licensed to GreenView.

---

**Note:** This is a partial conversion. The core architecture is in place, but controllers, blocks, templates, and the full API integration need to be completed to make the module fully functional.
