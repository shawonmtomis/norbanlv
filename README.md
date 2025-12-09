<p align="center">
  <a href="https://norbangroup.com" target="_blank">
    <img src="https://norbangroup.com/wp-content/uploads/2024/12/dark_logo.png" 
         width="400" alt="Norban Group Logo">
  </a>
</p>


<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Developer

Md Shawonoor Rahman, Md Safayet Al Hossain,  Md Jakir Hossain

## License

Norban Group of Companies

## About Marketing Summary

## Executive Summary

**Project Name:** NorbanLV  
**Framework:** Laravel 12.0  
**PHP Version:** ^8.2  
**Database:** SQLite (with MySQL support configured)  
**Frontend:** Bootstrap 5, Vite, JavaScript/SCSS  
**Date Reviewed:** December 2025

This is a comprehensive enterprise-level Laravel application for managing apparel manufacturing operations, including requisitions, inventory, assets, chat functionality, and extensive module-based configuration management.

---

## 1. Project Architecture

### 1.1 Technology Stack

**Backend:**
- Laravel 12.0 (latest version)
- PHP 8.2+
- SQLite (default) with MySQL support
- Eloquent ORM
- Laravel Policies for authorization
- Event-driven architecture (chat module)

**Frontend:**
- Bootstrap 5.3.6
- Vite 6.2.4 (build tool)
- jQuery 3.7.1
- DataTables (extensive use)
- ApexCharts & ECharts
- Multiple UI libraries (Select2, Flatpickr, Quill, etc.)

**Development Tools:**
- Laravel Pint (code formatting)
- PHPUnit 11.5.3
- Laravel Pail (logging)
- Concurrent development script

### 1.2 Project Structure

The project follows Laravel's standard MVC architecture with clear module separation:

```
app/
├── Console/Commands/          # Artisan commands
├── Events/                    # Event classes (chat module)
├── Http/
│   ├── Controllers/          # Organized by module namespaces
│   └── Requests/             # Form request validation
├── Models/                   # Eloquent models organized by module
├── Policies/                 # Authorization policies
└── Providers/               # Service providers

database/
├── migrations/              # 100+ migration files
├── seeders/                 # Comprehensive seeders
└── factories/               # Model factories

resources/
├── js/                      # JavaScript modules
├── scss/                    # Stylesheets
└── views/                   # Blade templates (497 files)
```

---

## 2. Module Overview

The application is organized into **16 major modules**:

### 2.1 Core System Modules

**1. User Management (`apps/users`)**
- Users, Roles, Permissions
- Role-based access control (RBAC)
- Super Admin override system

**2. System Configuration (`apps/system`)**
- Factories (NCL, HAL)
- Locations (cascading from factories)
- Departments (cascading from locations)
- Designations (cascading from departments)
- Buyers, Brands, Depts (hierarchical)
- Classes
- Suppliers (with ratings, statistics, soft deletes)

### 2.2 Style & Order Management

**3. Style Module (`apps/style`)**
- Order Types (13 types: Capacity Assignment, Buying File, BLOCK, etc.)
- Items (product items)
- Seasons

**4. PO Details (`apps/podetails`)**
- Colors

**5. Delay Summary (`apps/delaysummary`)**
- Reprint Shipment Modes

**6. Shipments (`apps/shipments`)**
- Shipment Modes
- Shipout Conditions
- Shipment Statuses
- Payment Rcvc Statuses

### 2.3 Product Configuration Modules

**7. Styling Details (`apps/styling-details`)**
- Embellishments
- Zippers
- Buttons
- Woven Trims
- Import Items
- Fabric Types
- Parts

**8. Fabrics (`apps/fabrics`)**
- AOPs
- Compositions
- Dye Types
- Fabric Finish Types
- Fabric Statuses
- Fabric Types
- Sustainabilities
- Wash Info At Garmentings

**9. Yarns (`apps/yarns`)**
- Yarn Mill Names
- Yarn Statuses
- Yarn Counts
- Yarn Types
- GSMs

**10. Trims (`apps/trims`)**
- Trim Statuses

**11. Accessories (`apps/accessories`)**
- Accessories Items
- Accessories Units
- Accessories Names

### 2.4 Status Management Modules

**12. Sample Status (`apps/sample-status`)**
- Base Hanger Statuses
- First/Proto Statuses
- Print/Embr. S/Off Statuses
- Black SS/Fit Statuses
- Test Sample Statuses
- GSS/PP Statuses
- FFP Statuses

**13. Productions (`apps/productions`)**
- Production File Statuses
- Garment Production Statuses

**14. Bulk Hanger (`apps/bulk-hanger`)**
- Bulk Hanger Statuses

**15. Price & Purchase (`apps/price-and-purchase`)**
- Price Statuses
- Short Order Statuses

### 2.5 Requisitions Module (Core Business Logic)

**16. Requisitions (`apps/requisitions`)**
- **Knit Yarn Requisitions** - Complex requisition management
- **Woven Fabric Requisitions** - Fabric requisition tracking
- **Pivot System** - Advanced pivot table functionality with:
  - Filtering and aggregation
  - Finalization workflow
  - Approval/rejection system
  - Soft deletes and trash management
  - Bulk operations
  - Print functionality
  - JSON API endpoints

**17. Accessories Requisition (`apps/accessories-requisition`)**
- Separate requisition system for accessories
- Bulk operations support

### 2.6 Additional Modules

**18. Asset Management**
- Assets, Asset Types, Asset Statuses
- Asset Assignments
- Maintenance Tickets
- Audit Sessions & Items
- Requests & Approvals
- Depreciation Registers & Schedules
- Vendors

**19. Chat Module (`/chat`)**
- Real-time messaging
- Direct and group conversations
- Message reactions, stars, mentions
- File attachments
- Conversation pinning, muting, archiving
- Online status tracking
- Broadcast events

---

## 3. Key Features & Functionality

### 3.1 Requisitions System

The requisitions system is the **core business module** with sophisticated features:

**Knit/Woven Requisitions:**
- Complex filtering (buyer, brand, style, dates, etc.)
- Entry type filtering (knit, woven, all)
- Pagination with multiple options
- Bulk operations (copy, update, delete)
- Print functionality
- Totals calculation API
- Pivot table generation

**Pivot System:**
- Dynamic pivot table creation from filtered requisitions
- Supplier-based column organization
- Row-level data with calculations
- Total aggregation (FOB, costs, etc.)
- Finalization workflow (snapshot creation)
- Approval/rejection workflow with comments
- Soft delete with trash management
- Bulk restore/delete operations
- Print views for finalized pivots
- JSON API for data export

**Business Logic:**
- FOB value calculations
- Yarn cost calculations
- Woven cost calculations
- Process loss percentages
- Cutting percentages
- CAD consumption tracking
- Sample vs bulk yarn tracking

### 3.2 Authorization System

**Role-Based Access Control:**
- Users can have multiple roles
- Permissions assigned to roles
- Module-based permissions (e.g., `knit-woven-requisitions.create`)
- Super Admin override (bypasses all checks)
- Policy-based authorization for sensitive operations

**Policies:**
- `RequisitionPivotPolicy` - Controls finalize, approve, delete, restore
- `KnitWovenRequisitionPolicy` - Controls requisition operations

### 3.3 Chat System

**Features:**
- Real-time messaging via Laravel Broadcasting
- Direct conversations (1-on-1)
- Group conversations
- Public conversations
- Message reactions (emoji)
- Message starring
- Mentions (@user)
- File attachments
- Conversation management (pin, mute, archive, clear)
- Online status tracking
- Last seen timestamps
- Custom user statuses
- Theme support (light/dark)

**Events:**
- `MessageSent` - Broadcasts new messages
- `MessageUpdated` - Broadcasts message edits
- `MessageDeleted` - Broadcasts deletions
- `MessageRead` - Tracks read receipts
- `MessageReactionAdded/Removed` - Reaction events

### 3.4 Asset Management

**Features:**
- Asset tracking with photos and invoices
- Asset assignments to users
- Maintenance ticket system
- Audit sessions and items
- Request workflow (draft → submitted → approved → fulfilled)
- Depreciation tracking
- Vendor management

---

## 4. Database Design

### 4.1 Database Structure

**Total Migrations:** 100+ migration files

**Key Tables:**
- `users` - User accounts with chat fields
- `roles`, `permissions`, `role_user`, `permission_role` - RBAC
- `system_factories`, `system_locations`, `system_departments`, `system_designations` - Organizational structure
- `buyers`, `brands`, `depts` - Buyer hierarchy
- `knit_yarn_requisitions`, `woven_fabric_requisitions` - Core requisition data
- `requisition_pivots` - Pivot snapshots with JSON columns
- `conversations`, `messages`, `conversation_participants` - Chat system
- `assets`, `asset_assignments`, `maintenance_tickets` - Asset management

### 4.2 Database Features

**JSON Columns:**
- `requisition_pivots.filters` - Filter criteria
- `requisition_pivots.rows` - Pivot row data
- `requisition_pivots.totals` - Aggregated totals
- `requisition_pivots.supplier_headers` - Dynamic supplier columns

**Soft Deletes:**
- `requisition_pivots` (recently added)
- `system_suppliers`
- Other models as needed

**Relationships:**
- Well-defined Eloquent relationships
- Foreign key constraints enabled
- Cascading deletes where appropriate

**SQLite Configuration:**
- WAL mode enabled for better concurrency
- 10-second busy timeout
- Foreign key constraints enabled

---

## 5. Code Quality Assessment

### 5.1 Strengths

✅ **Well-Organized Structure**
- Clear module separation
- Namespace organization
- Consistent naming conventions

✅ **Laravel Best Practices**
- Form Request validation
- Policy-based authorization
- Service providers properly configured
- Event-driven architecture for chat

✅ **Database Design**
- Comprehensive migrations
- Proper relationships
- JSON columns for flexible data
- Soft deletes where appropriate

✅ **Frontend Organization**
- Modular JavaScript
- SCSS organization
- Vite configuration for modern build

✅ **Testing Infrastructure**
- PHPUnit setup
- Feature tests for key modules
- Browser tests for pivot flow

### 5.2 Areas for Improvement

⚠️ **Code Organization**
- Some controllers are very large (e.g., `KnitWovenRequisitionController` - 2400+ lines)
- Consider extracting service classes for complex business logic
- Some inline closures in routes could be moved to controllers

⚠️ **Documentation**
- README.md is generic Laravel template
- Missing API documentation
- Limited inline code comments
- No architecture documentation

⚠️ **Error Handling**
- Could benefit from more comprehensive exception handling
- Consider custom exception classes for business logic errors

⚠️ **Validation**
- Some validation logic in controllers could be in Form Requests
- Consider request classes for all endpoints

⚠️ **Testing Coverage**
- Limited test coverage (12 feature tests, 1 browser test)
- Missing unit tests for models
- No integration tests for complex workflows

⚠️ **Performance Considerations**
- Large pivot operations may need optimization
- Consider query optimization for complex filters
- Eager loading could be improved in some areas

⚠️ **Security**
- SQLite in production may not be ideal for high-traffic applications
- Consider rate limiting for API endpoints
- Input sanitization review needed

---

## 6. Security Review

### 6.1 Current Security Measures

✅ **Authentication**
- Laravel's built-in authentication
- Password hashing
- Lock screen functionality

✅ **Authorization**
- Policy-based authorization
- Role-based access control
- Super Admin override (with caution)

✅ **CSRF Protection**
- Laravel's CSRF middleware active
- Form tokens in place

✅ **SQL Injection Protection**
- Eloquent ORM usage (parameterized queries)
- Query builder with bindings

### 6.2 Security Recommendations

🔒 **Improvements Needed:**
1. **Rate Limiting** - Add rate limiting to API endpoints
2. **Input Validation** - Review all user inputs for XSS vulnerabilities
3. **File Upload Security** - Review chat attachment handling
4. **SQLite in Production** - Consider MySQL/PostgreSQL for production
5. **Environment Variables** - Ensure `.env` is properly secured
6. **API Authentication** - If API endpoints are exposed, add token authentication
7. **Audit Logging** - Consider comprehensive audit logging for sensitive operations

---

## 7. Testing Coverage

### 7.1 Current Tests

**Feature Tests (12):**
- `DashboardTotalsTest`
- `FabricsCrudTest`
- `PivotFinalizationTest`
- `PivotFinalizedViewTest`
- `PivotTrashTest`
- `PriceAndPurchaseCrudTest`
- `ProductionsAndBulkHangerCrudTest`
- `SampleStatusCrudTest`
- `StylingDetailsCrudTest`
- `TrimStatusCrudTest`
- `YarnsCrudTest`
- `ExampleTest`

**Browser Tests (1):**
- `PivotSnapshotFlowTest`

### 7.2 Testing Recommendations

📝 **Missing Test Coverage:**
1. **Unit Tests** - Model methods, helper functions
2. **Integration Tests** - Complete workflows (requisition → pivot → finalize → approve)
3. **Chat Module Tests** - Message sending, reactions, attachments
4. **Authorization Tests** - Policy enforcement
5. **API Tests** - JSON endpoints
6. **Edge Cases** - Error handling, validation failures
7. **Performance Tests** - Large dataset handling

---

## 8. Frontend Architecture

### 8.1 Technology Stack

- **Bootstrap 5.3.6** - UI framework
- **Vite 6.2.4** - Build tool
- **jQuery 3.7.1** - DOM manipulation
- **DataTables** - Advanced table functionality
- **ApexCharts/ECharts** - Data visualization
- **Multiple UI Libraries** - Select2, Flatpickr, Quill, etc.

### 8.2 Frontend Organization

**JavaScript Structure:**
```
resources/js/
├── app.js                    # Main application file
├── config.js                 # Configuration
├── pages/                    # Page-specific scripts (95 files)
├── maps/                     # Map data (13 files)
└── plugins/                  # Plugin configurations (5 files)
```

**SCSS Structure:**
```
resources/scss/
├── app.scss                  # Main stylesheet
├── _variables.scss           # Variables
├── components/               # Component styles
└── config/                   # Theme configurations (7 themes)
```

### 8.3 Frontend Recommendations

🎨 **Improvements:**
1. **Modern JavaScript** - Consider migrating from jQuery to vanilla JS or Vue.js
2. **Component Architecture** - Break down large page scripts into reusable components
3. **State Management** - Consider state management for complex UI
4. **Build Optimization** - Review Vite configuration for optimal builds
5. **Accessibility** - Add ARIA labels and keyboard navigation
6. **Responsive Design** - Ensure all modules are mobile-friendly

---

## 9. Module-Specific Observations

### 9.1 Requisitions Module (Critical)

**Strengths:**
- Comprehensive filtering system
- Flexible pivot table generation
- Approval workflow
- Bulk operations

**Concerns:**
- Very large controller (2400+ lines)
- Complex business logic could be extracted to services
- Performance may degrade with large datasets

**Recommendations:**
1. Extract business logic to `RequisitionService` class
2. Create `PivotService` for pivot operations
3. Add caching for frequently accessed data
4. Consider queue jobs for heavy operations

### 9.2 Chat Module

**Strengths:**
- Well-structured event system
- Real-time broadcasting
- Comprehensive features

**Recommendations:**
1. Add message encryption for sensitive conversations
2. Implement message retention policies
3. Add file size limits and virus scanning
4. Consider Redis for better performance

### 9.3 Asset Management

**Strengths:**
- Complete workflow system
- Audit trail
- Depreciation tracking

**Recommendations:**
1. Add barcode/QR code support
2. Implement asset location tracking
3. Add maintenance scheduling

---

## 10. Performance Considerations

### 10.1 Current Performance

**Potential Bottlenecks:**
1. **Large Pivot Operations** - May be slow with many requisitions
2. **Complex Filtering** - Multiple WHERE clauses
3. **Eager Loading** - Some N+1 query issues possible
4. **SQLite Limitations** - Not ideal for high concurrency

### 10.2 Optimization Recommendations

⚡ **Performance Improvements:**
1. **Database Indexing** - Review and add indexes for frequently queried columns
2. **Query Optimization** - Use `explain` to analyze slow queries
3. **Caching** - Implement Redis/Memcached for frequently accessed data
4. **Queue Jobs** - Move heavy operations to background jobs
5. **Database Migration** - Consider MySQL/PostgreSQL for production
6. **Pagination** - Ensure all lists are paginated
7. **Lazy Loading** - Use lazy loading for images and heavy assets

---

## 11. Deployment & DevOps

### 11.1 Current Setup

- **Development Script** - `composer dev` runs multiple services concurrently
- **Build Process** - Vite for frontend assets
- **Database** - SQLite (development), MySQL configured

### 11.2 Deployment Recommendations

🚀 **Improvements:**
1. **Environment Configuration** - Ensure proper `.env` management
2. **Database Migrations** - Automated migration strategy
3. **Asset Compilation** - Automated build process
4. **Backup Strategy** - Regular database backups
5. **Monitoring** - Application performance monitoring
6. **Logging** - Centralized logging system
7. **CI/CD Pipeline** - Automated testing and deployment

---

## 12. Recommendations Summary

### 12.1 High Priority

1. **Refactor Large Controllers** - Extract business logic to service classes
2. **Increase Test Coverage** - Add tests for critical workflows
3. **Database Migration** - Consider MySQL/PostgreSQL for production
4. **Security Hardening** - Review and implement security best practices
5. **Documentation** - Create comprehensive documentation

### 12.2 Medium Priority

1. **Performance Optimization** - Database indexing, query optimization
2. **Code Organization** - Better separation of concerns
3. **Error Handling** - Comprehensive exception handling
4. **Frontend Modernization** - Consider modern JavaScript frameworks
5. **API Documentation** - Document all API endpoints

### 12.3 Low Priority

1. **UI/UX Improvements** - Enhance user experience
2. **Accessibility** - Improve accessibility features
3. **Internationalization** - Add multi-language support if needed
4. **Advanced Features** - Additional business features as needed

---

## 13. Conclusion

**Overall Assessment:** ⭐⭐⭐⭐ (4/5)

This is a **well-structured, enterprise-level Laravel application** with comprehensive module coverage and sophisticated business logic. The codebase demonstrates good understanding of Laravel best practices and follows a clear organizational structure.

**Key Strengths:**
- Comprehensive module system
- Well-organized code structure
- Modern Laravel features (policies, events, broadcasting)
- Extensive functionality

**Key Areas for Improvement:**
- Code refactoring (large controllers)
- Test coverage
- Documentation
- Performance optimization
- Security hardening

**Recommendation:** The application is production-ready but would benefit from the improvements outlined above, particularly refactoring large controllers, increasing test coverage, and optimizing for performance.

---

## 14. Next Steps

1. **Immediate Actions:**
   - Review and implement security recommendations
   - Add database indexes for performance
   - Create service classes for complex business logic

2. **Short-term (1-3 months):**
   - Increase test coverage to 70%+
   - Refactor large controllers
   - Add comprehensive documentation
   - Performance optimization

3. **Long-term (3-6 months):**
   - Consider database migration to MySQL/PostgreSQL
   - Frontend modernization
   - Advanced features as needed
   - CI/CD pipeline setup

---

**Review Completed:** December 2025  
**Reviewed By:** AI Code Review Assistant  
**Version:** 1.0


