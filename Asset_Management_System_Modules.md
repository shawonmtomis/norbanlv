# Asset Management System (AMS)

## 1. উদ্দেশ্য ও ব্যবহার
Asset Management System (AMS) ব্যবহৃত হয়:
- কোম্পানির সব সম্পদের কেন্দ্রীয় তালিকা ও লাইফসাইকেল ম্যানেজমেন্ট
- কে কোন সম্পদ ব্যবহার করছে তার ট্র্যাকিং
- রক্ষণাবেক্ষণ (Maintenance) ও মেয়াদ (Warranty) মনিটরিং
- অবচয় (Depreciation) ও বাজেট ব্যবস্থাপনায় সহায়তা
- অডিটে কার কাছে কোন ডিভাইস আছে এবং কী অবস্থায় আছে তা যাচাই

---

## 2. প্রধান ফিচারসমূহ
- **Asset Registration**: ইউনিক Asset Tag/Barcode সহ রেজিস্ট্রেশন
- **Asset Assignment**: কর্মচারীদের কাছে সম্পদ হস্তান্তর ও রিটার্ন
- **Maintenance Tracking**: সার্ভিস/রিপেয়ার/ইনভয়েস ট্র্যাকিং
- **Depreciation Calculation**: স্বয়ংক্রিয় অবচয় গণনা
- **Reports & Dashboards**: ম্যানেজমেন্ট রিপোর্ট ও KPI
- **Alerts & Notifications**: Warranty/Service/Overdue নোটিফিকেশন

---

## 3. টপ-লেভেল মডিউলসমূহ

### Dashboard
- KPIs: Total Assets, In Stock, Assigned, In Maintenance
- Expiring Warranties (30/60/90)
- Overdue Returns, Open Requests, Audit Progress
- Quick Filters, Recent Activity Log

### Assets
- Asset List, Create/Edit, Bulk Import
- Files/Photos, History (Assignment/Maintenance/Depreciation)

### Assignments
- Assign Asset, Return Asset
- Assignment History, Overdue Returns

### Maintenance
- Maintenance Records
- Create/Close Ticket
- Cost Report

### Audits
- Audit Sessions
- Scan/Check
- Results, Variance/Missing Report

### Requests (User Asset Request)
- New Request, My Requests
- Approvals (Manager/Asset Manager)
- Fulfillment, Cancellations

### Depreciation & Warranty
- Depreciation Register, Monthly Schedule
- Warranty Expiring

### Reports & Export
- Asset Register, Status/Type/Dept/Location Pivot
- Assignment Log, Maintenance Cost, Audit Results
- Export: CSV/PDF

### Catalog & Masters
- Asset Types, Statuses, Locations, Departments, Vendors

### Users & Roles
- Users, Roles/Permissions

### Notifications & Activity
- Alerts Center, Activity Logs

### Settings
- Depreciation Policy, Request Workflow
- Numbering/Barcode, File Storage
- Scheduler Windows

---

## 4. Detailed User Workflow – কে কোন দায়িত্ব পালন করবে

এই অংশে **প্রতিটি Role কোন কোন মডিউল ব্যবহার করবে এবং কী দায়িত্ব পালন করবে** তা পরিষ্কারভাবে দেখানো হলো।

---

### 👤 Employee (সাধারণ ব্যবহারকারী)

**ব্যবহৃত মডিউল**
- Dashboard (My Assets, My Requests)
- Requests (User Asset Request)
- Assignments (Read-only: Own Assets)
- Notifications

**দায়িত্ব / কাজ**
- নিজের বা অন্যের জন্য Asset Request তৈরি করা
- Request Submit, Withdraw করা
- Request Status ও Timeline দেখা
- নিজের কাছে Assign করা Asset দেখা
- Asset Return এর জন্য Asset Manager কে জানানো

**Employee Workflow**
```
Dashboard → New Request → Submit
→ Track Status → Receive Asset → Use Asset
```

---

### 👔 Manager (Department Head)

**ব্যবহৃত মডিউল**
- Dashboard (Dept Pending Requests)
- Requests → Approvals
- Notifications

**দায়িত্ব / কাজ**
- নিজের Department-এর Asset Request রিভিউ করা
- Business justification যাচাই করা
- Approve / Reject করা (Comment সহ)
- SLA অনুযায়ী সিদ্ধান্ত দেওয়া

**Manager Workflow**
```
Notification → Approvals → Review → Approve / Reject
```

---

### 🧑‍🔧 Asset Manager (System Operator)

**ব্যবহৃত মডিউল**
- Dashboard (All KPIs)
- Assets (Create/Edit/Bulk/History)
- Assignments (Assign/Return/Overdue)
- Maintenance (Tickets & Cost)
- Requests (Fulfillment)
- Audits
- Depreciation & Warranty
- Reports
- Notifications

**দায়িত্ব / কাজ**
- Asset Register ও Lifecycle Maintain করা
- Approved Request Fulfill করা
- Asset Assign ও Return Process করা
- Maintenance Ticket Manage করা
- Warranty ও Depreciation মনিটর করা
- Audit Session পরিচালনা করা
- Management Reports প্রস্তুত করা

**Asset Manager Workflow**
```
Assets → Requests Fulfillment → Assignment
→ Maintenance → Audit → Reports
```

---

### 🧑‍💼 Auditor

**ব্যবহৃত মডিউল**
- Audits (Scan/Check)
- Assets (Read-only)
- Reports (Audit Results)

**দায়িত্ব / কাজ**
- নির্ধারিত Audit Session এ অংশগ্রহণ
- Physical Asset Verification করা
- Missing / Damaged Asset রিপোর্ট করা
- Audit Result Submit করা

**Auditor Workflow**
```
Audit Session → Scan Assets → Submit Result
```

---

### 👨‍💻 Admin

**ব্যবহৃত মডিউল**
- Catalog & Masters
- Users & Roles
- Settings
- Reports

**দায়িত্ব / কাজ**
- Master Data Setup (Asset Type, Location, Dept)
- User & Role Management
- Depreciation Policy, Workflow, SLA সেট করা
- System Configuration ও Governance

**Admin Workflow**
```
Setup Masters → Configure Policies → Monitor System
```

---

## 5. 🔄 Assignments Module

### Index
- Asset Tag/Name
- From → To (User)
- Assigned At, Expected Return, Returned At
- Condition Out/In
- Status (Active/Returned/Overdue)
- Actions (Return/View)

**Filters**: Active, Overdue, User, Dept, Date range

### Create (Assign)
- Asset (scan/search)
- User
- Assigned At (default now)
- Expected Return (optional)
- Condition Out (new/good/fair/poor)
- Remarks

### Return
- Condition In
- Returned At (default now)
- Remarks

**Auto**: asset.status → In Stock; assigned_to → null

---

## 6. 🛠 Maintenance Module

### Index
- Ticket ID
- Asset (Tag/Name)
- Type (Service/Repair/Inspection)
- Vendor
- Opened/Closed At
- Cost
- Status (Open/Closed)

**Filters**: Status, Type, Vendor, Date, Cost range

### Create/Edit
- Asset, Type
- Opened At (default now)
- Vendor (optional), Description
- Estimated Cost (optional)
- Attachments (Invoice/Report)

**Close**: Closed At, Final Cost, Notes

---

## 7. 🔍 Audits Module

### Audit Sessions (Index)
- Audit Name
- Scheduled For
- Status (Scheduled/In Progress/Completed/Cancelled)
- Progress (% checked/missing)
- Created By / Started / Ended

### Audit Scan / Items
- Asset Tag/Name
- Found Location
- Holder at Check
- Physical Condition (new/good/fair/poor/missing)
- Checked At / By
- Notes

### Create/Edit Audit
- Name, Scheduled For
- Scope (All/By Dept/By Location/By Type)
- Assignees (Auditors)
- Notes

---

## 8. 📉 Depreciation & Warranty

### Depreciation Register
- Asset Tag/Name
- Cost/Residual
- Useful Life (months)
- Months Elapsed
- Monthly Depreciation
- Accumulated Depreciation
- NBV

**Filters**: Dept, Type, Purchase Year, Life Window

**Export**: CSV/PDF

### Warranty Expiring
- Asset Tag/Name, Vendor
- Purchase Date, Warranty End, Days Remaining
- Action: Create Maintenance Ticket

---

## 9. 🧑‍💼 Requests Module (User Asset Request)

### Workflow States
```
Draft
→ Submitted
→ Manager_Approved / Manager_Rejected
→ AssetMgr_Approved / AssetMgr_Rejected
→ Fulfillment_InProgress
→ Fulfilled
→ Cancelled
```

### Views
- **My Requests (Employee)**: Request No, Item Type, Qty, Needed By, Status, Last Update
- **Approvals (Manager/Asset Manager)**: Requester, Dept, Item/Qty, Justification, Needed By, SLA Due
- **All Requests (Asset Team)**: All with filters

**Filters**: Status, Dept, Requester, Needed By, Type, Date, SLA Breach

### Create/Edit (Requester)
- Requested For (self/other)
- Asset Type বা Catalog SKU
- Quantity
- Needed By
- Justification
- Priority (Low/Normal/High)
- Attachments (optional)
- Delivery: Preferred Location/Instructions
- Notes (internal optional)

**Submit** → Status = Submitted

### Approval Screens
- Header: Request No, Requester, Dept, Priority, Needed By, Age/SLA
- Body: Line Items, Justification, Attachments

**Actions**
- Manager: Approve/Reject + Comment
- Asset Manager: Approve/Reject + Fulfillment Plan

**On Approve**
- Assign from stock → Assignment created & linked
- Procure → Maintenance/PO/Reference created

### Request Details
- Timeline: Submitted → Manager Approved → AssetMgr Approved → Fulfilled
- Linked Objects: Assignments, Notes, Activity Log

**SLA**: Manager ≤ X days; AssetMgr ≤ Y days (Configurable)

**Tables (Logical)**
- requests: request_no (REQ-YYYY-####), requester_id, requested_for_id, department_id, priority, needed_by, status, items_count, qty_total, created_at, updated_at
- request_items: request_id, asset_type_id/catalog_sku, quantity, justification

---

## 10. 📚 Catalog & Masters

### Asset Types
- Name, Description, Default Depreciation (method/life), Default Warranty (months), Active?

### Statuses (Seeded)
- Code, Label, Is Final?, Visible?

### Locations
- Name, Parent (Tree), Assets Count

### Departments
- Name, Manager, Users Count

### Vendors
- Name, Contact, Phone/Email, Address, Notes, Assets Count

---

## 11. 👥 Users & Roles

### Users
- Name, Email, Dept, Role(s), Active
- Assets in Hand, Requests Count

### Roles/Permissions (Summary)
- **Admin**: All
- **Asset Manager**: Assets/Assignments/Maintenance/Audits/Approvals
- **Auditor**: Audits + Read-only Assets
- **Manager**: Approve Dept Requests
- **Employee**: Create Requests, View Own Assignments

---

## 12. 🔔 Notifications & Activity

### Alerts Center
- Warranty Expiring
- Maintenance Due
- Overdue Returns
- Pending Approvals
- Audit Reminders

### Activity Logs
- Event, Entity, Actor, Timestamp, Meta (JSON)
- Filters: User/Entity/Date

---

## 13. Security & Governance
- RBAC (Role-based Access Control)
- Department-wise Data Isolation
- Full Audit Trail
- SLA Enforcement

---

## 14. Outcome & Readiness
- Centralized Asset Governance
- Audit & Compliance Ready
- Factory/Corporate Ready
- HRMS/ERP Integration Friendly

---

**End of AMS – Complete Development & User Workflow Document**

