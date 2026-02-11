# Vt_ProductInquiry — Magento 2 Module

A full-featured **Product Inquiry** module for Magento 2 that adds a "Have a Question?" form to every Product Detail Page (PDP), stores submissions in a dedicated database table, exposes a **REST API**, and provides an **Admin Grid** for managing inquiries.

> Built following Magento 2 best practices: **Service Contracts**, **Declarative Schema**, **Dependency Injection**, **ACL**, and **PSR-12** coding standards.

---

## Table of Contents

- [Features](#features)
- [Architecture Overview](#architecture-overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Schema](#database-schema)
- [Configuration & ACL](#configuration--acl)
- [Frontend — Inquiry Form](#frontend--inquiry-form)
- [Admin — Inquiry Listing](#admin--inquiry-listing)
- [REST API](#rest-api)
- [Directory Structure](#directory-structure)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

---

## Features

| Area | Details |
|---|---|
| **Frontend Form** | AJAX-powered inquiry form injected into `catalog_product_view` via layout XML |
| **Form Validation** | Client-side validation for name, email, and message fields |
| **Database Storage** | Custom `vt_product_inquiry` table with foreign key to `catalog_product_entity` |
| **Repository Pattern** | Full Service Contract implementation (`InquiryRepositoryInterface`) |
| **REST API** | `GET /rest/V1/vt/inquiries` endpoint with `searchCriteria` support |
| **Admin Grid** | Dedicated admin page under **VT Netzwelt → Product Inquiries** |
| **ACL Permissions** | Granular access control (`Vt_ProductInquiry::inquiry_view`) |
| **Declarative Schema** | Modern, idempotent schema management — no legacy Install/Upgrade scripts |
| **Status Workflow** | Inquiries support `pending`, `reviewed`, and `closed` statuses |

---

## Architecture Overview

```
┌──────────────────────────────────────────────────────────────────┐
│                        FRONTEND (PDP)                            │
│  catalog_product_view.xml  →  InquiryForm Block  →  .phtml      │
│            ↓ POST                                                │
│  Controller\Index\Post  →  InquiryRepository::save()             │
└──────────────────────────────────────────────────────────────────┘
                              │
                    ┌─────────▼──────────┐
                    │  vt_product_inquiry │  (MySQL)
                    └─────────▲──────────┘
                              │
┌──────────────────────────────────────────────────────────────────┐
│                     ADMIN PANEL                                  │
│  menu.xml  →  Controller\Adminhtml\Inquiry\Index                 │
│            →  Block\Adminhtml\InquiryListing  →  listing.phtml   │
└──────────────────────────────────────────────────────────────────┘
                              │
┌──────────────────────────────────────────────────────────────────┐
│                       REST API                                   │
│  GET /rest/V1/vt/inquiries?searchCriteria[...]                   │
│  webapi.xml  →  InquiryRepositoryInterface::getList()            │
│  Protected by ACL: Vt_ProductInquiry::inquiry_view               │
└──────────────────────────────────────────────────────────────────┘
```

---

## Requirements

| Dependency | Version |
|---|---|
| **Magento Open Source / Adobe Commerce** | `2.4.x` |
| **PHP** | `8.1+` |
| **Magento_Catalog** | Core dependency (sequenced in `module.xml`) |
| **Magento_Customer** | Core dependency (sequenced in `module.xml`) |

---

## Installation

### 1. Copy the Module

Place the module files in your Magento installation:

```
app/code/Vt/ProductInquiry/
```

### 2. Enable the Module

```bash
bin/magento module:enable Vt_ProductInquiry
```

### 3. Run Setup Upgrade & Compile

```bash
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### 4. (Production) Deploy Static Content

```bash
bin/magento setup:static-content:deploy -f
```

### 5. Verify Installation

```bash
bin/magento module:status Vt_ProductInquiry
```

Expected output: `Module is enabled`

---

## Database Schema

The module creates a single table, `vt_product_inquiry`, using **Declarative Schema** (`etc/db_schema.xml`):

| Column | Type | Description |
|---|---|---|
| `inquiry_id` | `INT UNSIGNED` (PK, AI) | Primary key |
| `product_id` | `INT UNSIGNED` (FK) | References `catalog_product_entity.entity_id` (CASCADE on delete) |
| `customer_name` | `VARCHAR(255)` | Submitter's name |
| `customer_email` | `VARCHAR(255)` | Submitter's email |
| `message` | `TEXT` | Inquiry content |
| `status` | `VARCHAR(32)` | `pending` (default) / `reviewed` / `closed` |
| `created_at` | `TIMESTAMP` | Auto-set on creation |
| `updated_at` | `TIMESTAMP` | Auto-updated on modification |

**Indexes:** `product_id`, `status`, `customer_email`

---

## Configuration & ACL

### Admin Menu

The module adds a sidebar menu entry accessible at:

**VT Netzwelt → Product Inquiries**

### ACL Resources

| Resource ID | Purpose |
|---|---|
| `Vt_ProductInquiry::inquiry` | Parent resource for the module |
| `Vt_ProductInquiry::inquiry_view` | Permission to view inquiries (Admin Grid + REST API) |

Configure permissions under **System → Permissions → User Roles**.

---

## Frontend — Inquiry Form

The inquiry form is automatically injected into the **Product Detail Page** via layout handle `catalog_product_view`. It renders a form with the following fields:

- **Name** — required
- **Email** — required, validated
- **Message** — required, textarea

On submission, the form POSTs to the `vtinquiry/index/post` controller, which validates input, creates an `Inquiry` model, and saves it via the repository.

---

## Admin — Inquiry Listing

Navigate to **VT Netzwelt → Product Inquiries** in the admin panel to view all submitted inquiries. The listing page displays inquiry details in a tabular format powered by a custom block and template.

**Route:** `vtinquiry/inquiry/index`

---

## REST API

### List Inquiries

```
GET /rest/V1/vt/inquiries?searchCriteria[pageSize]=10&searchCriteria[currentPage]=1
```

**Authentication:** Requires an admin bearer token with `Vt_ProductInquiry::inquiry_view` ACL.

**Example cURL:**

```bash
curl -X GET \
  "https://your-magento.test/rest/V1/vt/inquiries?searchCriteria[pageSize]=10" \
  -H "Authorization: Bearer <admin-token>" \
  -H "Content-Type: application/json"
```

**Response:** Returns a `SearchResults` object containing inquiry items with all fields from the `InquiryInterface`.

---

## Directory Structure

```
app/code/Vt/ProductInquiry/
├── Api/
│   ├── Data/
│   │   ├── InquiryInterface.php              # Data interface (getters/setters + constants)
│   │   └── InquirySearchResultsInterface.php # Search results interface
│   └── InquiryRepositoryInterface.php        # Repository service contract
├── Block/
│   ├── Adminhtml/
│   │   └── InquiryListing.php                # Admin grid block
│   └── InquiryForm.php                       # Frontend PDP form block
├── Controller/
│   ├── Adminhtml/
│   │   └── Inquiry/
│   │       └── Index.php                     # Admin listing controller
│   └── Index/
│       └── Post.php                          # Frontend form submission controller
├── Model/
│   ├── Inquiry.php                           # Data model (implements InquiryInterface)
│   ├── InquiryRepository.php                 # Repository implementation
│   └── ResourceModel/
│       ├── Inquiry.php                       # Resource model
│       └── Inquiry/
│           └── Collection.php                # Collection model
├── etc/
│   ├── acl.xml                               # ACL permissions
│   ├── adminhtml/
│   │   ├── menu.xml                          # Admin sidebar menu
│   │   └── routes.xml                        # Admin routes
│   ├── db_schema.xml                         # Declarative database schema
│   ├── db_schema_whitelist.json              # Schema whitelist for upgrades
│   ├── di.xml                                # Dependency injection preferences
│   ├── frontend/
│   │   └── routes.xml                        # Frontend routes
│   ├── module.xml                            # Module declaration & sequence
│   └── webapi.xml                            # REST API endpoint definition
├── view/
│   ├── adminhtml/
│   │   ├── layout/
│   │   │   └── vtinquiry_inquiry_index.xml   # Admin listing layout
│   │   └── templates/
│   │       └── inquiry/
│   │           └── listing.phtml             # Admin listing template
│   └── frontend/
│       ├── layout/
│       │   └── catalog_product_view.xml      # PDP layout handle
│       └── templates/
│           └── inquiry_form.phtml            # Inquiry form template
├── registration.php                          # Module registration
└── README.md                                 # This file
```

---

## Testing

### Verify the Module is Active

```bash
bin/magento module:status Vt_ProductInquiry
```

### Test the Database Table

```sql
DESCRIBE vt_product_inquiry;
SELECT * FROM vt_product_inquiry LIMIT 10;
```

### Test the Frontend Form

1. Navigate to any product page on the storefront.
2. Scroll to the inquiry form section.
3. Fill in **Name**, **Email**, and **Message**.
4. Submit the form and verify a success message appears.
5. Confirm the record exists in the `vt_product_inquiry` table.

### Test the Admin Grid

1. Log in to the Magento Admin Panel.
2. Navigate to **VT Netzwelt → Product Inquiries**.
3. Verify submitted inquiries are listed.

### Test the REST API

```bash
# Get an admin token
curl -X POST "https://your-magento.test/rest/V1/integration/admin/token" \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Fetch inquiries
curl -X GET "https://your-magento.test/rest/V1/vt/inquiries?searchCriteria" \
  -H "Authorization: Bearer <token>"
```

---

## Contributing

1. Fork the repository.
2. Create a feature branch: `git checkout -b feature/my-feature`
3. Follow **PSR-12** coding standards.
4. Commit your changes with descriptive messages.
5. Push and open a Pull Request.

---

## License

This module is proprietary software developed by **VT Netzwelt**.

All rights reserved.
