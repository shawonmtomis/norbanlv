# Modules Summary - NorbanLV Application

## Quick Reference Guide

This document provides a quick overview of all modules in the NorbanLV application.

---

## Module Categories

### 🔐 Core System Modules

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Users** | `apps/users` | User, Role, Permission management | RBAC, Super Admin override |
| **System** | `apps/system` | Organizational structure | Factories, Locations, Departments, Designations, Buyers, Brands, Suppliers |

### 📋 Style & Order Management

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Style** | `apps/style` | Style configuration | Order Types (13 types), Items, Seasons |
| **PO Details** | `apps/podetails` | Purchase order details | Colors |
| **Delay Summary** | `apps/delaysummary` | Delay tracking | Reprint Shipment Modes |
| **Shipments** | `apps/shipments` | Shipment management | Modes, Conditions, Statuses, Payment Statuses |

### 🧵 Product Configuration

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Styling Details** | `apps/styling-details` | Styling components | Embellishments, Zippers, Buttons, Woven Trims, Import Items, Fabric Types, Parts |
| **Fabrics** | `apps/fabrics` | Fabric management | AOPs, Compositions, Dye Types, Finish Types, Statuses, Types, Sustainability, Wash Info |
| **Yarns** | `apps/yarns` | Yarn management | Mill Names, Statuses, Counts, Types, GSMs |
| **Trims** | `apps/trims` | Trim management | Trim Statuses |
| **Accessories** | `apps/accessories` | Accessories management | Items, Units, Names |

### 📊 Status Management

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Sample Status** | `apps/sample-status` | Sample tracking | Base Hanger, First/Proto, Print/Embr, Black SS/Fit, Test Sample, GSS/PP, FFP |
| **Productions** | `apps/productions` | Production tracking | File Statuses, Garment Production Statuses |
| **Bulk Hanger** | `apps/bulk-hanger` | Bulk hanger tracking | Bulk Hanger Statuses |
| **Price & Purchase** | `apps/price-and-purchase` | Pricing management | Price Statuses, Short Order Statuses |

### 🏭 Core Business Logic

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Requisitions** | `apps/requisitions` | Knit/Woven requisitions | Complex filtering, Pivot tables, Finalization, Approval workflow, Bulk operations |
| **Accessories Requisition** | `apps/accessories-requisition` | Accessories requisitions | Requisition management, Bulk operations |

### 💬 Communication

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Chat** | `chat` | Real-time messaging | Direct/Group conversations, Reactions, Stars, Mentions, Attachments, Online status |

### 🏢 Asset Management

| Module | Route Prefix | Description | Key Features |
|--------|-------------|-------------|--------------|
| **Assets** | Various | Asset tracking | Assets, Types, Assignments, Maintenance, Audit, Requests, Depreciation, Vendors |

---

## Module Details

### 1. Users Module (`apps/users`)

**Controllers:**
- `UserController`
- `RoleController`
- `PermissionController`

**Models:**
- `User`
- `Role`
- `Permission`

**Features:**
- User CRUD operations
- Role assignment
- Permission management
- RBAC system
- Super Admin override

---

### 2. System Module (`apps/system`)

**Controllers:**
- `FactoryController`
- `LocationController`
- `DepartmentController`
- `DesignationController`
- `BuyerController`
- `BrandController`
- `DeptController`
- `ClassController`
- `SupplierController`

**Models:**
- `System\Factory`
- `System\Location`
- `System\Department`
- `System\Designation`
- `Buyer`
- `Brand`
- `Dept`
- `ClassModel`
- `System\Supplier`

**Features:**
- Hierarchical organization structure
- Cascading dropdowns (Factory → Location → Department → Designation)
- Buyer hierarchy (Buyer → Brand → Dept)
- Supplier management with ratings
- Soft deletes for suppliers
- Statistics and export functionality

---

### 3. Style Module (`apps/style`)

**Controllers:**
- `Style\OrderTypeController`
- `Style\ItemController`
- `Style\SeasonController`

**Models:**
- `Style\OrderType`
- `Style\Item`
- `Style\Season`

**Features:**
- 13 Order Types (Capacity Assignment, Buying File, BLOCK, etc.)
- Item management
- Season tracking

---

### 4. Requisitions Module (`apps/requisitions`) ⭐ **CORE MODULE**

**Controllers:**
- `Requisitions\KnitWovenRequisitionController` (2400+ lines)

**Models:**
- `Requisitions\KnitYarnRequisition`
- `Requisitions\WovenFabricRequisition`
- `RequisitionPivot`

**Key Features:**

**Requisitions:**
- Complex filtering (buyer, brand, style, dates, etc.)
- Entry type filtering (knit, woven, all)
- Pagination
- Bulk operations (copy, update, delete)
- Print functionality
- Totals calculation

**Pivot System:**
- Dynamic pivot table generation
- Supplier-based columns
- Row-level calculations
- Total aggregation
- Finalization workflow
- Approval/rejection system
- Soft deletes with trash
- Bulk restore/delete
- Print views
- JSON API

**Routes:**
- `GET/POST /knit-woven/pivot` - Pivot table view/update
- `POST /knit-woven/pivot/update` - Update pivot data
- `POST /knit-woven/pivot/finalize` - Finalize pivot snapshot
- `GET /knit-woven/pivot/finalized` - List finalized pivots
- `GET /knit-woven/pivot/finalized/{id}` - View finalized pivot
- `POST /knit-woven/pivot/finalized/{id}/approve` - Approve pivot
- `POST /knit-woven/pivot/finalized/{id}/reject` - Reject pivot
- `DELETE /knit-woven/pivot/finalized/{id}` - Delete pivot
- `GET /knit-woven/pivot/finalized/trash` - Trash view
- `POST /knit-woven/pivot/finalized/bulk-restore` - Bulk restore
- `DELETE /knit-woven/pivot/finalized/bulk-delete` - Bulk delete

---

### 5. Accessories Requisition Module (`apps/accessories-requisition`)

**Controllers:**
- `AccessoriesRequisitionController`

**Models:**
- `AccessoriesRequisition`

**Features:**
- Requisition CRUD
- Bulk operations
- Similar structure to knit/woven requisitions

---

### 6. Chat Module (`/chat`)

**Controllers:**
- `Chat\ChatController`
- `Chat\MessageController`

**Models:**
- `Chat\Conversation`
- `Chat\Message`
- `Chat\ConversationParticipant`
- `Chat\Attachment`
- `Chat\MessageReaction`
- `Chat\MessageStar`
- `Chat\MessageRead`
- `Chat\Mention`

**Features:**
- Real-time messaging (Laravel Broadcasting)
- Direct conversations (1-on-1)
- Group conversations
- Public conversations
- Message reactions
- Message starring
- User mentions
- File attachments
- Conversation management (pin, mute, archive, clear)
- Online status tracking
- Custom user statuses
- Theme support

**Events:**
- `MessageSent`
- `MessageUpdated`
- `MessageDeleted`
- `MessageRead`
- `MessageReactionAdded`
- `MessageReactionRemoved`

---

### 7. Asset Management

**Controllers:**
- `Assets\AssetController`
- `AssetTypeController`
- `AssignmentController`
- `MaintenanceController`
- `AuditController`
- `RequestController`
- `DepreciationController`
- `VendorController`

**Models:**
- `Assets\Asset`
- `Assets\AssetStatus`
- `AssetType`
- `AssetAssignment`
- `MaintenanceTicket`
- `AuditSession`
- `AuditItem`
- `Request`
- `RequestItem`
- `RequestApproval`
- `DepreciationRegister`
- `DepreciationSchedule`
- `Vendor`

**Features:**
- Asset tracking with photos/invoices
- Asset assignments
- Maintenance tickets
- Audit sessions
- Request workflow
- Depreciation tracking
- Vendor management

---

## Module Relationships

```
System Module
├── Factory
│   └── Location
│       └── Department
│           └── Designation
└── Buyer
    └── Brand
        └── Dept

Requisitions Module
├── KnitYarnRequisition
│   ├── Factory (belongsTo)
│   ├── Buyer (belongsTo)
│   ├── Brand (belongsTo)
│   ├── Season (belongsTo)
│   ├── Dept (belongsTo)
│   ├── Item (belongsTo)
│   └── Gsm (belongsTo)
└── WovenFabricRequisition
    └── (same relationships)

RequisitionPivot
├── User (belongsTo - creator)
└── User (belongsTo - approved_by)
```

---

## Permission Structure

Permissions follow the pattern: `{module}.{operation}`

**Operations:**
- `create`
- `edit`
- `view`
- `delete`
- `update`
- `approve`
- `bulk_update`
- `bulk_delete`

**Example Permissions:**
- `knit-woven-requisitions.create`
- `knit-woven-requisitions.finalize`
- `knit-woven-requisitions.approve`
- `knit-woven-requisitions.delete`

---

## Database Tables by Module

### System Module
- `system_factories`
- `system_locations`
- `system_departments`
- `system_designations`
- `buyers`
- `brands`
- `depts`
- `classes`
- `suppliers`

### Style Module
- `order_types`
- `items`
- `seasons`

### Requisitions Module
- `knit_yarn_requisitions`
- `woven_fabric_requisitions`
- `requisition_pivots`

### Chat Module
- `conversations`
- `messages`
- `conversation_participants`
- `attachments`
- `message_reactions`
- `message_stars`
- `message_reads`
- `mentions`

### Asset Management
- `assets`
- `asset_types`
- `asset_statuses`
- `asset_assignments`
- `maintenance_tickets`
- `audit_sessions`
- `audit_items`
- `requests`
- `request_items`
- `request_approvals`
- `depreciation_registers`
- `depreciation_schedules`
- `vendors`

---

## Commands

**Artisan Commands:**
- `pivots:recompute-totals` - Recompute totals for pivot snapshots
- `ensure-super-admin-role` - Ensure super admin role exists

---

## Testing

**Test Files:**
- `Feature/PivotFinalizationTest.php`
- `Feature/PivotFinalizedViewTest.php`
- `Feature/PivotTrashTest.php`
- `Feature/FabricsCrudTest.php`
- `Feature/YarnsCrudTest.php`
- `Feature/StylingDetailsCrudTest.php`
- `Feature/SampleStatusCrudTest.php`
- `Feature/ProductionsAndBulkHangerCrudTest.php`
- `Feature/PriceAndPurchaseCrudTest.php`
- `Feature/TrimStatusCrudTest.php`
- `Feature/DashboardTotalsTest.php`
- `Browser/PivotSnapshotFlowTest.php`

---

## Statistics

- **Total Controllers:** 82
- **Total Models:** 60+
- **Total Migrations:** 100+
- **Total Views:** 497
- **Total Routes:** 300+
- **Total Modules:** 19

---

**Last Updated:** December 2025

