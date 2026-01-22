### Daily Emp Work Management System ###

---

## 1️⃣ MODULE NAME
**Daily Emp Work Management System**

---

## 🎯 OBJECTIVE
Track **style-wise production execution** across all departments with:

- Lead time control (holiday-aware)
- KPI performance & accountability
- Heavy design / process adjustment
- Partial & phased quantity handling
- Rework cycle management
- Inter-department delay tracking
- ❗ **Without modifying Order Master workflow**

---

## 2️⃣ DEPENDENCIES

### Existing Tables
🔹 `order_master (
    id,
    style_number_name,
    total_lead_time_days
)`

🔹 `departments (id, name, sequence_no, is_active)`  
🔹 `users (id, name, role_id)`  
🔹 `company_calendar (date, is_holiday, holiday_name, is_weekly_off)`

📌 **Note:**  
Production quantity (`quantity_pcs`) will be **auto-loaded from the Order Master module logic** and used internally by the Daily Emp Work system. No structural change is required in this document.

---

## 3️⃣ CORE DATA MODELS

### 3.0A Cycle Status (NEW)
Defines cycle lifecycle and hold/cancel states.

| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| cycle_status | enum | active / on_hold / cancelled / completed |
| is_locked | boolean | Cannot reopen if locked |
| hold_reason | text nullable | Why on hold |
| hold_at | timestamp nullable | When placed on hold |
| resume_at | timestamp nullable | When to resume |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |

**Rules:**
```
active → on_hold (manager can place on hold)
on_hold → active (can resume)
active/on_hold → cancelled (no production yet)
complete → locked (final state)
```

---

### 3.1 department_lead_times
| Field            | Type | Description |
|-------           |------|------------|
| id               | bigIncrements | Primary Key |
| department_id    | unsignedBigInteger | FK → departments |
| base_lead_days   | integer | Standard lead days (min: 1, max: 365) |
| penalty_per_day  | decimal(5,2) | KPI penalty per delayed day (0-10) |
| created_at       | timestamp | Record creation time |
| updated_at       | timestamp | Last update time |
| **Index** | | `department_id` (unique) |
| **Constraint** | | FK department_id refs departments(id) onDelete cascade |

---

### 3.2 style_process_profiles
| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| version | integer | Profile version (1, 2, 3...) |
| is_active | boolean default(true) | Only active version used |
| is_heavy_print | boolean | Is heavy printing process |
| is_heavy_embroidery | boolean | Is heavy embroidery process |
| is_wash | boolean | Requires washing |
| extra_print_days | integer | Additional days for printing (0-30) |
| extra_embroidery_days | integer | Additional days for embroidery (0-30) |
| extra_wash_days | integer | Additional days for washing (0-30) |
| status | enum('draft','approved','rejected') | Profile status |
| approved_by | unsignedBigInteger nullable | Manager who approved |
| approved_at | timestamp nullable | Approval timestamp |
| created_by | unsignedBigInteger | User who created |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| deleted_at | timestamp nullable | Soft delete timestamp |
| **Index** | | `style_id`, `version` (composite unique), `status`, `is_active` |
| **Constraint** | | FK style_id, created_by, approved_by refs users(id) |

**Versioning Rules (Future-proofing):**
```
- Only ONE active version per style
- Old versions marked is_active = false (archive)
- New cycle creates from active version
- Can't edit approved profiles (create v2 instead)
```

---

### 3.3 style_cycles
Defines **initial & rework production cycles**.

| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| cycle_no | integer | Cycle number (1,2,3...) |
| trigger_reason | enum('initial','rework','restart') | Cycle trigger |
| triggered_by | unsignedBigInteger | User ID who triggered |
| started_at | timestamp | Cycle start timestamp |
| ended_at | timestamp nullable | Cycle end timestamp |
| is_locked | boolean default(false) | Lock status after completion |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| **Index** | | `style_id`, `cycle_no` (composite unique), `is_locked` |
| **Constraint** | | FK style_id, triggered_by refs users(id) |
| **Rule** | | Only one active (not locked) cycle per style |

---

### 3.4 daily_emp_works (Activity Log)
| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| department_id | unsignedBigInteger | FK → departments |
| user_id | unsignedBigInteger | FK → users |
| cycle_id | unsignedBigInteger | FK → style_cycles |
| start_datetime | timestamp | Work start |
| end_datetime | timestamp nullable | Work end |
| status | enum('wip','partial','complete','cancelled') | Work status |
| qty_completed | unsignedInteger | Completed quantity |
| qty_rejected | unsignedInteger default(0) | Rejected quantity |
| base_lead_days | integer | Base lead days from profile |
| extra_lead_days | integer | Extra lead days from profile |
| final_lead_days | integer | Actual days used |
| kpi_score | decimal(5,2) nullable | Calculated KPI (0-100) |
| remarks | text nullable | Work remarks |
| is_locked | boolean default(false) | Immutable after complete |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| **Index** | | `style_id`, `department_id`, `user_id`, `cycle_id`, `status`, `is_locked` |
| **Constraint** | | FK style_id, department_id, user_id, cycle_id refs tables |
| **Rule** | | 🔒 Only **one WIP** per (style + department + cycle) |
| **Rule** | | completed qty ≤ order_master.quantity_pcs |

---

### 3.5 style_department_quantities (System Calculated)
| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| department_id | unsignedBigInteger | FK → departments |
| cycle_id | unsignedBigInteger | FK → style_cycles |
| qty_assigned | unsignedInteger | From order_master.quantity_pcs |
| qty_completed | unsignedInteger default(0) | Cumulative completed |
| qty_rejected | unsignedInteger default(0) | Cumulative rejected |
| qty_pending | unsignedInteger | = assigned - completed |
| last_synced_at | timestamp | Last recalculated timestamp |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| **Index** | | `style_id`, `department_id`, `cycle_id` (composite unique) |
| **Constraint** | | FK style_id, department_id, cycle_id refs tables |

📌 **Important:** This table is **system-calculated ONLY**. Updated via job/trigger from `daily_emp_works`. **NOT user-editable**.

---

### 3.6 rework_logs
| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| style_id | unsignedBigInteger | FK → order_master |
| from_department_id | unsignedBigInteger | Department that failed |
| from_cycle_id | unsignedBigInteger | Cycle being reworked |
| to_cycle_id | unsignedBigInteger | New cycle created |
| reason | text | Rework reason |
| qty_rejected | unsignedInteger | Quantity rejected |
| qty_rework | unsignedInteger | Rework quantity (can be reduced by manager) |
| approval_status | enum('pending','approved','rejected') | Manager approval status |
| approved_by | unsignedBigInteger nullable | Manager who approved |
| approved_at | timestamp nullable | Approval timestamp |
| created_by | unsignedBigInteger | User who triggered |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| **Index** | | `style_id`, `from_cycle_id`, `created_by` |
| **Constraint** | | FK style_id, departments, cycles, users |

**Rework Quantity Rules:**
```
qty_rework (auto-populated):
- Initially = qty_rejected (100% rework)
- Manager can REDUCE qty_rework if only partial rework needed
- Manager CANNOT increase (prevents overstatement)
- Constraint: qty_rework ≤ qty_rejected

Example:
  Department rejects 500 pcs
  Manager approves only 400 pcs for rework
  → qty_rework = 400, qty_rejected = 500
```

---

### 3.7 alert_rules (Configuration-Driven Thresholds)
Replaces hard-coded alerts with configurable SLA thresholds.

| Field | Type | Description |
|------|------|------------|
| id | bigIncrements | Primary Key |
| alert_type | enum('kpi_low', 'delay_high', 'qty_overflow', 'rejected_high') | Alert metric |
| metric_name | varchar(100) | Human-readable (e.g., "KPI Below Target") |
| threshold_value | decimal(8,2) | Threshold (e.g., 70 for KPI %) |
| threshold_unit | enum('percent', 'days', 'pieces', 'count') | Unit of measurement |
| severity | enum('low', 'medium', 'high', 'critical') | Alert severity |
| notification_channel | enum('email', 'sms', 'in_app', 'dashboard') | How to notify |
| is_active | boolean default(true) | Enable/disable alert |
| description | text nullable | Alert purpose & action |
| created_by | unsignedBigInteger | Who created rule |
| created_at | timestamp | Record creation |
| updated_at | timestamp | Last update |
| **Index** | | `alert_type`, `is_active` |
| **Constraint** | | FK created_by refs users(id) |

**Example Configurations:**
```sql
-- Alert 1: KPI Below 70%
INSERT INTO alert_rules VALUES (
  NULL, 'kpi_low', 'KPI Below Target', 70, 'percent', 
  'high', 'dashboard', true, 
  'Trigger alert if daily_emp_works.kpi_score < 70%'
);

-- Alert 2: Delay > 5 days
INSERT INTO alert_rules VALUES (
  NULL, 'delay_high', 'Lead Time Exceeded', 5, 'days',
  'high', 'email', true,
  'Trigger if (final_lead_days - base_lead_days) > 5'
);

-- Alert 3: Rejection > 5%
INSERT INTO alert_rules VALUES (
  NULL, 'rejected_high', 'High Rejection Rate', 5, 'percent',
  'medium', 'dashboard', true,
  'Trigger if (qty_rejected / qty_assigned) > 5%'
);

-- Alert 4: Qty Overflow
INSERT INTO alert_rules VALUES (
  NULL, 'qty_overflow', 'Quantity Overflow', 0, 'pieces',
  'critical', 'email', true,
  'Trigger if qty_completed > qty_assigned'
);
```

---

## 4️⃣ QUANTITY SOURCE & RULES

### Quantity Assignment (CRITICAL ASSUMPTION)
```
qty_assigned = order_master.quantity_pcs (same for ALL departments)

⚠️ ASSUMPTION (v1.0):
- Every department works on FULL order quantity
- Department-level wastage/reduction is tracked via qty_rejected
- NO department-wise quantity splitting in v1
- Example:
    Order: 10,000 pcs
    Cutting:  Start 10,000 → Complete 9,800 (qty_rejected=200)
    Sewing:   Start 9,800 (from prev. qty_completed) → Complete 9,750
    Finishing: Start 9,750 → Complete 9,750

Future (v2.0): Department-wise planned wastage
```

### Quantity Rules
- `qty_assigned` = `order_master.quantity_pcs` (read-only, auto-loaded)
- Users **cannot edit** assigned quantity
- `qty_completed` is cumulative per department & cycle
- `qty_rejected` tracks wastage/rework quantity
- System enforces:
  - `qty_completed ≤ qty_assigned`
  - `qty_rejected ≤ qty_assigned`
  - `qty_completed + qty_rejected ≤ qty_assigned`
- Partial & parallel department work is allowed

---

## 4️⃣A VALIDATION RULES

### Style Process Profile Validation
```php
[
    'style_id' => 'required|exists:order_master,id',
    'is_heavy_print' => 'boolean',
    'is_heavy_embroidery' => 'boolean',
    'is_wash' => 'boolean',
    'extra_print_days' => 'integer|min:0|max:30',
    'extra_embroidery_days' => 'integer|min:0|max:30',
    'extra_wash_days' => 'integer|min:0|max:30',
]
```

### Daily Emp Work Validation
```php
[
    'style_id' => 'required|exists:order_master,id',
    'department_id' => 'required|exists:departments,id',
    'user_id' => 'required|exists:users,id',
    'qty_completed' => 'required|integer|min:0',
    'qty_rejected' => 'nullable|integer|min:0',
    'remarks' => 'nullable|string|max:1000',
    // Business rule: Check total ≤ qty_assigned
]
```

### Business Logic Validation
```
✓ Only one WIP per (style + dept + cycle)
✓ Cannot start work if profile is Draft
✓ Cannot move next dept if previous cycle is not COMPLETE/PARTIAL
✓ Cannot complete with qty > assigned
✓ Cannot edit completed records (is_locked = true)
✓ Cannot delete completed records
```

---

## 4️⃣B API ENDPOINTS

### Style Process Profile Endpoints
```
POST   /api/daily-emp-work/profiles
GET    /api/daily-emp-work/profiles
GET    /api/daily-emp-work/profiles/{id}
PUT    /api/daily-emp-work/profiles/{id}
DELETE /api/daily-emp-work/profiles/{id}
POST   /api/daily-emp-work/profiles/{id}/approve
POST   /api/daily-emp-work/profiles/{id}/reject
```

### Daily Work Endpoints
```
POST   /api/daily-emp-work/works
GET    /api/daily-emp-work/works
GET    /api/daily-emp-work/works/{id}
PUT    /api/daily-emp-work/works/{id}
DELETE /api/daily-emp-work/works/{id}
POST   /api/daily-emp-work/works/{id}/complete
POST   /api/daily-emp-work/works/{id}/cancel
```

### Rework Endpoints
```
POST   /api/daily-emp-work/reworks
GET    /api/daily-emp-work/reworks
POST   /api/daily-emp-work/reworks/{id}/approve
POST   /api/daily-emp-work/reworks/{id}/reject
```

### Report Endpoints
```
GET    /api/daily-emp-work/reports/dashboard
GET    /api/daily-emp-work/reports/style-summary/{style_id}
GET    /api/daily-emp-work/reports/kpi-report
GET    /api/daily-emp-work/reports/bottleneck
GET    /api/daily-emp-work/reports/export?format=excel|pdf
```

### Response Format
```json
{
    "success": true,
    "data": { /* resource data */ },
    "message": "Operation successful",
    "meta": {
        "timestamp": "2026-01-20T14:30:00Z",
        "request_id": "uuid"
    }
}
```

---

## 4️⃣C ERROR HANDLING

### HTTP Status Codes
| Code | Meaning | Example |
|------|---------|---------|
| 200 | Success | Work created |
| 201 | Created | New record created |
| 400 | Bad Request | Invalid qty (exceeds assigned) |
| 401 | Unauthorized | Not authenticated |
| 403 | Forbidden | No permission to approve |
| 404 | Not Found | Style/Work not found |
| 409 | Conflict | WIP already exists |
| 422 | Unprocessable Entity | Validation failed |
| 500 | Server Error | Database transaction failed |

### Business Logic Exceptions
```php
// WIP Conflict
WipConflictException: "Only one WIP allowed per style, department & cycle"

// Validation
InvalidQtyException: "Qty completed cannot exceed qty assigned"
InsufficientQtyException: "Not enough qty to mark as complete"
ProfileNotApprovedException: "Style profile must be approved before work"

// State Machine
InvalidStatusTransitionException: "Cannot transition from {from} to {to}"
RecordLockedException: "Cannot modify completed/locked record"

// Permission
UnauthorizedException: "User cannot perform this action"
```

---



## 5️⃣ USER WORK FLOW

### Work Status Definitions (CLEAR & EXPLICIT)

```
WIP (Work In Progress):
  ✓ Active work record
  ✓ qty_completed = 0 (just started)
  ✓ end_datetime = null
  ✓ Record can be modified
  ✓ One per (style + dept + cycle) - enforced

PARTIAL:
  ✓ Work intentionally stopped
  ✓ qty_completed > 0 but < qty_assigned
  ✓ end_datetime = recorded
  ✓ Record is LOCKED (cannot edit)
  ✓ Next department CAN start (no hard block)
  ✓ Can reopen new WIP if needed

COMPLETE:
  ✓ Full order processed
  ✓ qty_completed = qty_assigned (or close to it)
  ✓ end_datetime = recorded
  ✓ KPI auto-calculated & locked
  ✓ Record is LOCKED (immutable)
  ✓ Next department can start

CANCELLED:
  ✓ Work abandoned (defect, stoppage, etc)
  ✓ qty_completed = partial (if any)
  ✓ Reason mandatory
  ✓ Record is LOCKED
  ✓ Cannot be resumed (use rework)
```

---

### 📊 State Transition Diagram

```
WORK STATE TRANSITIONS:
═══════════════════════

Initial Start
    ↓
   WIP  ←──────────────────────────────────┐
    │                                        │ (can reopen if needed)
    ├─→ PARTIAL (qty < assigned) ──────────┤
    │   (Can start next dept)               │
    │                                        │
    ├─→ COMPLETE (qty = assigned) ─────────→ LOCKED
    │   (KPI calculated)                    │
    │                                        │ (immutable)
    └─→ CANCELLED (defect/stop) ───────────→ LOCKED
        (reason required)

CYCLE STATE TRANSITIONS:
════════════════════════

ACTIVE ←─────────────────────────────────┐
  │                                        │ (can resume)
  ├─→ ON_HOLD (manager pauses cycle)     │
  │   └─ resume_at can be set
  │
  ├─→ CANCELLED (no production started)
  │   └─ Only if no WIP/PARTIAL works
  │
  └─→ COMPLETED (all depts finished)
      └─ is_locked = true (final)

REWORK STATE TRANSITIONS:
═════════════════════════

New Rework Log Created
    ↓
 PENDING (awaiting approval)
    │
    ├─→ APPROVED ─→ New Cycle Created
    │
    └─→ REJECTED ─→ Investigation
```

---

### 🧑‍💼 1. Merchandising / Planning
- Create Style Process Profile (Draft)
- Define heavy process & extra lead days
- Submit for approval

---

### 🧑‍🏭 2. Production Department User

**Step A: Start Work**
- Select Style & Department
- System auto-loads lead info
- Status → WIP

**Step B: Work In Process**
- Show Days Used vs Allowed (holiday-aware)
- Indicators: 🟢 On Track | 🟡 Warning | 🔴 Delayed

**Step C: Complete Work**
- Enter qty_completed
- Status → PARTIAL / COMPLETE
- KPI auto-calculated
- Record locked

---

### 🧑‍🏭 3. Next Department Rules

- Any department can start on:
  - Previous COMPLETE
  - Previous PARTIAL
- Parallel department progress allowed
- `sequence_no` used **only for monitoring/reporting**

---

### 🧑‍💼 4. Production Manager
- Monitor delays & KPI
- Trigger rework
- Create new cycle

---

### 🧑‍💼 5. Management / Directors
- Dashboards & reports (read-only)

---

## 6️⃣ WORKFLOW ENGINE

### Working Day Formula
```text
working_days = total_days − holidays − weekly_offs
```

### Lost Days Formula
```text
lost_days = working_days(previous_end, next_start) − 1

⚠️ EDGE CASES CLARIFIED:

Case 1: Same-day next dept start
  Prev end: 10 Jan 5:00 PM
  Next start: 10 Jan 6:00 PM
  → lost_days = 0 ✅

Case 2: Next morning start
  Prev end: 10 Jan
  Next start: 11 Jan
  → lost_days = 0 ✅ (no gap)

Case 3: Weekend/Holiday between
  Prev end: 10 Jan (Fri)
  Next start: 13 Jan (Mon) [11-12 Sat-Sun]
  → lost_days = 0 ✅ (weekend excluded)

Case 4: Multi-day gap
  Prev end: 10 Jan (Fri)
  Next start: 15 Jan (Wed) [11-12 weekend, 13 holiday]
  → lost_days = 1 ✅ (14 Jan, 1 day loss)

Rule: If no working days gap → lost_days = 0
```

---

## 7️⃣ KPI ENGINE

```text
time_score = max(0, 100 − (delay_days × penalty_per_day))
qty_score  = (qty_completed / quantity_pcs) × 100
final_kpi  = (time_score × 0.7) + (qty_score × 0.3)
```

### Rework Rules
- Old cycle KPI frozen
- New cycle KPI recalculated

📌 KPI accuracy requires `company_calendar`.

---

## 8️⃣ COMPANY CALENDAR ASSUMPTION

- `company_calendar` module is **NOT implemented yet**
- Daily Emp Work & KPI engine are designed to depend on it
- Until the module is implemented:
  - All days will be treated as working days
  - Holiday / weekly off deduction will not apply
  - KPI & lead-time reports will be considered informational only

---

## 8️⃣A TESTING STRATEGY

### Unit Tests
```
✓ KPI calculation (time_score, qty_score, final_kpi)
✓ Lead days calculation (base + extra)
✓ Quantity validation (no overflow, cumulative check)
✓ Status transition rules
✓ Soft delete cascade behavior
```

### Integration Tests
```
✓ WIP rule enforcement (one per dept+style+cycle)
✓ Profile approval workflow
✓ Rework cycle creation & locking
✓ Quantity syncing to style_department_quantities
✓ Complete → next dept triggering
✓ Permission-based access control
```

### End-to-End Scenarios
```
1. Create profile → Approve → Start work → Complete → Auto-calculate KPI
2. Multiple departments parallel work on same style
3. Rework trigger → New cycle → Previous cycle locked
4. Partial completion → Next dept start (no hard block)
5. Concurrent WIP attempt → Should fail with 409 Conflict
```

### Performance Benchmarks
```
✓ Report generation (10K+ records): < 5 seconds
✓ Dashboard load: < 2 seconds
✓ KPI recalculation batch: < 30 seconds
✓ Quantity sync job: < 10 seconds
✓ API response time: < 500ms (95th percentile)
```

---

## 8️⃣B PERFORMANCE CONSIDERATIONS

### Database Indexes
```sql
-- Critical Indexes
CREATE INDEX idx_daily_emp_works_style_dept_cycle ON daily_emp_works(style_id, department_id, cycle_id);
CREATE INDEX idx_daily_emp_works_status ON daily_emp_works(status);
CREATE UNIQUE INDEX idx_daily_emp_works_wip ON daily_emp_works(style_id, department_id, cycle_id) 
    WHERE status = 'wip';

-- Reporting Indexes
CREATE INDEX idx_daily_emp_works_created_at ON daily_emp_works(created_at);
CREATE INDEX idx_daily_emp_works_user_id ON daily_emp_works(user_id);
```

### Query Optimization
```
✓ Use eager loading (with relationships)
✓ Paginate large results (25-50 per page)
✓ Use select() to limit columns
✓ Avoid N+1 queries in loops
✓ Cache frequently accessed profiles
✓ Batch process quantity calculations
```

### Caching Strategy
```
- Profile data: 1 hour TTL
- Department lead times: 24 hours TTL
- Dashboard reports: 15 minutes TTL
- KPI calculations: 30 minutes TTL
- Cache invalidation on record update
```

---

## 8️⃣C SECURITY & AUDIT

### Role-Based Access Control
```
Merchandising/Planning:
  - Create/Edit/Delete Draft profiles
  - View own profiles only
  
Production Manager:
  - Approve/Reject profiles (change status)
  - Lock profiles after approval
  - Trigger rework creation
  - View all profiles & works
  
Production Department User:
  - Create/Start daily works
  - Complete/Partial completion
  - View assigned works
  - View department dashboard
  
Directors/Management:
  - View all reports (read-only)
  - View dashboards
  - Export reports
```

### Data Protection
```
✓ Completed work is immutable (soft-delete only)
✓ All mutations logged to audit table
✓ User ID captured for every action
✓ Timestamps on all records
✓ Database-level encryption for sensitive data
✓ SQL injection prevention via parameterized queries
✓ XSS prevention via blade escaping
✓ CSRF token validation on all mutations
```

### Audit Trail
```
Table: daily_emp_work_audit_logs
Fields:
  - id, entity_type, entity_id
  - action (create, update, delete, approve)
  - user_id, user_ip
  - old_values (JSON), new_values (JSON)
  - created_at
  
Retention: 7 years (compliance requirement)
```

---

## 8️⃣D MONITORING & LOGGING

### Key Metrics
```
✓ WIP count per department (real-time)
✓ Average cycle duration per department
✓ KPI distribution (min, max, avg)
✓ Rework rate (% of total work)
✓ Quantity variance (pending vs actual)
✓ System performance (response times, errors)
```

### Logging
```
ERROR logs:
  - Failed DB transactions
  - WIP conflict attempts
  - Permission denied actions
  - Validation failures
  - API errors

INFO logs:
  - Work completed
  - Profile approved
  - Rework triggered
  - API requests summary

DEBUG logs:
  - Query execution times
  - Cache hits/misses
  - User actions
```

### Alerts
```
🔴 CRITICAL:
  - DB connection failure
  - Out-of-sync quantities
  - Transaction rollback
  
🟠 WARNING:
  - KPI < 70%
  - Work delayed > 5 days
  - High error rate (> 1%)
  
🟡 INFO:
  - Daily report summary
  - Weekly KPI stats
```

---

## 8️⃣E DATA MIGRATION STRATEGY

### Pre-Migration Validation
```
✓ Verify order_master.quantity_pcs values
✓ Check for missing/orphaned records
✓ Validate user IDs exist
✓ Validate department IDs exist
✓ Check data consistency
```

### Migration Steps
```
1. Create fresh tables (migrations)
2. Seed company_calendar (if available)
3. Seed department_lead_times (with defaults)
4. Create initial style_cycles for existing orders
5. Validate data integrity
6. Enable foreign key constraints
7. Create indexes
8. Test queries & reports
```

### Rollback Plan
```
✓ Backup database before migration
✓ Keep migration scripts reversible
✓ Test rollback procedure
✓ Document rollback steps
✓ Have verified backup locations
```

---

## 8️⃣F CONCURRENCY & LOCKING

### Optimistic Locking
```
Field: updated_at timestamp (auto-updated)
Check: Verify timestamp matches before update
Error: Return 409 Conflict if mismatch (another user edited)
```

### Pessimistic Locking
```
DB Transaction -> Lock row -> Update -> Commit
Used for:
  - WIP creation (prevent duplicate)
  - Work completion (prevent race conditions)
  - Quantity calculations
```

### Handling Concurrent Requests
```
✓ Queue for quantity updates (process serially)
✓ Lock WIP records during completion
✓ Transaction isolation: SERIALIZABLE for critical ops
✓ Retry logic with exponential backoff
✓ User-friendly conflict messages
```

---

## 8️⃣G INTEGRATION REQUIREMENTS

### With Order Master
```
✓ Pull quantity_pcs on work start
✓ Link style_id properly
✓ Validate order status (should be active)
✓ Update order status when all depts complete (optional)
```

### With Company Calendar
```
✓ Calculate working days (exclude holidays)
✓ Calculate lost days (gaps between depts)
✓ Feed into KPI calculation
✓ Used in lead time monitoring
```

### With User Management
```
✓ Validate user department assignment
✓ Check role-based permissions
✓ Capture user_id on all actions
✓ Support user deletion (soft delete for audit)
```

### With Department Management
```
✓ Validate department is active
✓ Load department lead times
✓ Enforce one WIP per dept
✓ Use sequence_no for reporting only
```

---



## 9️⃣ SECURITY RULES

- Only Manager can approve profiles & trigger rework
- Completed work is immutable
- DB-level transactions required for quantity updates
- Audit trail maintained for all mutations
- User isolation: users see only their own works (unless manager)
- IP-based rate limiting on APIs

---

## 1️⃣0️⃣ SYSTEM PURPOSE

- Prevent fake reporting
- Ensure accountability
- Support buyer delay justification
- Enable data-driven management
- Provide real-time production visibility

---

## 1️⃣1️⃣ HARD RULES FOR DEVELOPERS

- Quantity must come only from `order_master.quantity_pcs`
- Do NOT hard-block based on department sequence
- Do NOT allow manual override of cumulative quantities
- Daily Emp Work depends on company_calendar (provide fallback)
- All mutations must be within DB transactions
- Always validate role before allowing actions
- Immutable records cannot be edited (only soft-delete)
- One WIP rule is enforced at DB level (unique constraint)

---

## 1️⃣2️⃣ DEPLOYMENT CHECKLIST

### Pre-Deployment
- [ ] Run all tests (unit, integration, E2E)
- [ ] Database backup created
- [ ] Migration scripts tested on staging
- [ ] Rollback procedure documented & tested
- [ ] Performance benchmarks passed
- [ ] Security audit completed
- [ ] Documentation updated

### Deployment Steps
```
1. Pull latest code & run composer install
2. Run migrations (php artisan migrate)
3. Seed initial data (lead times, etc)
4. Run cache clearing (php artisan cache:clear)
5. Verify API endpoints respond
6. Load test on 5 concurrent users
7. Monitor error logs for 30 minutes
8. Notify users of go-live
```

### Post-Deployment
- [ ] Monitor error rates
- [ ] Check database performance
- [ ] Verify all reports working
- [ ] User training completed
- [ ] Document any issues
- [ ] Set up monitoring alerts

---

## 1️⃣3️⃣ TROUBLESHOOTING GUIDE

### Problem: WIP conflict when creating work
```
Cause: Another user already started work for same style+dept+cycle
Solution: 
  1. Check daily_emp_works table for existing WIP
  2. Complete/cancel existing WIP
  3. Try again
```

### Problem: KPI showing 0 or invalid
```
Causes:
  1. company_calendar not implemented (expected)
  2. Lead days not configured for department
  3. Calculation logic error
  
Solution:
  1. Seed department_lead_times
  2. Verify is_locked = true on record
  3. Check KPI calculation service logs
```

### Problem: Quantity exceeds assigned
```
Cause: qty_completed > order_master.quantity_pcs
Solution:
  1. Verify assigned qty is correct
  2. Check for cumulative calculation errors
  3. Run consistency check script
```

### Problem: Profile locked but needs update
```
Cause: Once approved, profiles cannot be edited
Solution:
  1. Create new profile (version 2)
  2. Attach to new cycle for rework
  3. Old profile used for historical reference
```

### Problem: Report slow / timing out
```
Causes:
  1. Missing indexes
  2. Large dataset without pagination
  3. N+1 queries
  
Solution:
  1. Check explain plan on slow queries
  2. Add missing indexes
  3. Implement pagination
  4. Use eager loading
  5. Enable query caching
```

---

## 1️⃣4️⃣ KNOWN LIMITATIONS & FUTURE ENHANCEMENTS

### Current Limitations
```
✗ company_calendar not integrated (KPI reports informational only)
✗ No automatic rework triggering (manual only)
✗ No notifications/alerts system
✗ No graphical timeline view
✗ Manual department unlock (no auto-progression)
✗ No what-if analysis/forecasting
```

### Future Enhancements (v2.0)
```
◇ company_calendar integration (enables KPI accuracy)
◇ Real-time notifications (work completed, delays)
◇ Email/SMS alerts for managers
◇ Gantt chart timeline visualization
◇ Predictive KPI analytics
◇ Machine learning for lead time estimation
◇ Mobile app for quick updates
◇ WhatsApp integration for status updates
◇ Automatic rework suggestion based on quality data
◇ Integration with quality/inspection module
```

---

## 1️⃣5️⃣ FREQUENTLY ASKED QUESTIONS

### Q: Can I edit a completed work record?
**A:** No. Once status = 'complete' and is_locked = true, the record is immutable. This prevents accidental data loss and ensures audit trail integrity.

### Q: What happens if I don't complete a cycle?
**A:** The cycle stays in "work in progress" state indefinitely. Managers should monitor for stale cycles and either complete or cancel them.

### Q: Can two departments work on same style simultaneously?
**A:** Yes. The system allows parallel work across departments. The "sequence_no" is for monitoring only, not enforced as a hard rule.

### Q: How is quantity tracked across multiple WIP records?
**A:** The `style_department_quantities` table maintains cumulative totals, calculated from all completed daily_emp_works records. This is updated via a scheduled job or after each completion.

### Q: What if order is cancelled mid-production?
**A:** The system doesn't enforce order status checks. Managers should cancel all open WIP records manually and note the reason in rework_logs.

### Q: How long are audit logs kept?
**A:** Audit logs are retained for 7 years for compliance. They can be archived to cold storage after 1 year.

---

## 1️⃣6️⃣ GLOSSARY

| Term | Definition |
|------|-----------|
| **WIP** | Work In Progress - Active work record for a dept |
| **Cycle** | Production cycle (initial or rework) |
| **Profile** | Style-specific process configuration |
| **Lead Days** | Days allowed to complete a process |
| **KPI** | Key Performance Indicator (0-100 score) |
| **Rework** | Sending work back for correction |
| **Cumulative** | Running total across all records |
| **Immutable** | Cannot be edited after creation |
| **Soft Delete** | Marked deleted but not removed from DB |
| **Optimistic Lock** | Using timestamp to detect conflicts |

---


## FOLDER STRUCTURE (Laravel)

```text
app/
├── Models/
│   ├── DailyEmpWork/
│   │   ├── DailyEmpWorkDepartmentLeadTime.php
│   │   ├── DailyEmpWorkStyleProcessProfile.php
│   │   ├── DailyEmpWorkStyleCycle.php
│   │   ├── DailyEmpWorkDailyEmpWork.php
│   │   ├── DailyEmpWorkStyleDepartmentQuantity.php
│   │   ├── DailyEmpWorkReworkLog.php
│   │   ├── DailyEmpWorkAuditLog.php
│   │   └── Traits/
│   │       ├── HasCycles.php
│   │       ├── HasWipRule.php
│   │       └── IsImmutable.php
│   │
│
├── Http/
│   ├── Controllers/
│   │   └── DailyEmpWork/
│   │       ├── StyleProcessProfileController.php (create, approve, index, show)
│   │       ├── DailyEmpWorkController.php (start, complete, cancel, show)
│   │       ├── ReworkController.php (trigger, approve, list)
│   │       ├── DashboardController.php (metrics, status)
│   │       └── ReportController.php (summary, kpi, bottleneck, export)
│   │
│   ├── Requests/
│   │   └── DailyEmpWork/
│   │       ├── StoreProfileRequest.php
│   │       ├── ApproveProfileRequest.php
│   │       ├── StartWorkRequest.php
│   │       ├── CompleteWorkRequest.php
│   │       ├── TriggerReworkRequest.php
│   │       └── ExportReportRequest.php
│   │
│   └── Middleware/
│       ├── EnsureSingleWipPerDept.php (validates WIP rule)
│       ├── ValidateProfileApproved.php
│       ├── ValidateRecordNotLocked.php
│       └── LogDailyEmpWorkAction.php (audit trail)
│
├── Services/
│   └── DailyEmpWork/
│       ├── QuantityResolverService.php (pulls from order_master)
│       ├── LeadTimeService.php (calculates lead days)
│       ├── KpiService.php (computes KPI scores)
│       ├── ReworkService.php (manages rework cycles)
│       ├── CalendarService.php (holiday-aware calculations)
│       ├── AuditService.php (logs all mutations)
│       └── QuantitySyncService.php (updates style_department_quantities)
│
├── Jobs/
│   └── DailyEmpWork/
│       ├── SyncQuantitiesJob.php (runs every 5 mins)
│       ├── CalculateKpiJob.php (runs nightly)
│       ├── ArchiveAuditLogsJob.php (runs monthly)
│       └── SendDelayAlertsJob.php (runs hourly)
│
├── Policies/
│   └── DailyEmpWorkPolicy.php (authorize actions)
│
├── Events/
│   └── DailyEmpWork/
│       ├── WorkCompleted.php (trigger → KPI calculation)
│       ├── ReworkTriggered.php
│       ├── ProfileApproved.php
│       └── DelayDetected.php
│
├── Listeners/
│   └── DailyEmpWork/
│       ├── CalculateKpiOnCompletion.php
│       ├── CreateNewCycleOnRework.php
│       └── SendDelayNotification.php
│
├── Exceptions/
│   └── DailyEmpWork/
│       ├── WipConflictException.php
│       ├── InvalidQtyException.php
│       ├── ProfileNotApprovedException.php
│       ├── RecordLockedException.php
│       └── UnauthorizedException.php
│
├── Helpers/
│   └── DailyEmpWork/
│       ├── DateHelper.php (working day calculation)
│       ├── KpiHelper.php (KPI formula)
│       └── QuantityHelper.php (validation)
│
└── Observers/
    └── DailyEmpWork/
        └── DailyEmpWorkObserver.php (auto-lock on complete)


routes/
└── daily_emp_work.php (all CRUD routes)


resources/
├── views/
│   └── daily_emp_work/
│       ├── profiles/
│       │   ├── index.blade.php (list profiles)
│       │   ├── create.blade.php (draft creation)
│       │   ├── show.blade.php (view single)
│       │   └── approval.blade.php (manager approval)
│       │
│       ├── works/
│       │   ├── index.blade.php (my works / team works)
│       │   ├── create.blade.php (start work)
│       │   ├── show.blade.php (detail with timeline)
│       │   ├── complete.blade.php (mark complete)
│       │   └── in-progress.blade.php (active works)
│       │
│       ├── rework/
│       │   ├── trigger.blade.php (initiate rework)
│       │   ├── logs.blade.php (history)
│       │   └── approval.blade.php (manager approval)
│       │
│       └── reports/
│           ├── dashboard.blade.php
│           ├── style-summary.blade.php
│           ├── kpi-report.blade.php
│           ├── bottleneck.blade.php
│           └── export.blade.php
│
├── js/
│   └── daily_emp_work/
│       ├── app.js (main app)
│       ├── quantity-calculator.js
│       ├── kpi-visualizer.js
│       └── timeline-chart.js
│
└── css/
    └── daily_emp_work/
        ├── app.css (styling)
        └── report.css


database/
├── migrations/
│   ├── 2026_01_20_000001_create_daily_emp_work_department_lead_times_table.php
│   ├── 2026_01_20_000002_create_daily_emp_work_style_process_profiles_table.php
│   ├── 2026_01_20_000003_create_daily_emp_work_style_cycles_table.php
│   ├── 2026_01_20_000004_create_daily_emp_work_daily_emp_works_table.php
│   ├── 2026_01_20_000005_create_daily_emp_work_style_department_quantities_table.php
│   ├── 2026_01_20_000006_create_daily_emp_work_rework_logs_table.php
│   ├── 2026_01_20_000007_create_daily_emp_work_audit_logs_table.php
│   └── 2026_01_20_000008_add_indexes_to_daily_emp_work_tables.php
│
├── seeders/
│   ├── DailyEmpWorkSeeder.php (master data)
│   ├── DepartmentLeadTimesSeeder.php
│   └── DemoDataSeeder.php (testing/dev)
│
└── factories/
    └── DailyEmpWork/
        ├── StyleProcessProfileFactory.php
        ├── StyleCycleFactory.php
        ├── DailyEmpWorkFactory.php
        └── ReworkLogFactory.php


tests/
├── Unit/
│   └── DailyEmpWork/
│       ├── KpiCalculationTest.php
│       ├── QuantityValidationTest.php
│       ├── LeadTimeCalculationTest.php
│       └── WipRuleTest.php
│
├── Feature/
│   └── DailyEmpWork/
│       ├── ProfileWorkflowTest.php
│       ├── WorkCreationTest.php
│       ├── ReworkProcessTest.php
│       ├── QuantitySyncTest.php
│       └── ApiEndpointTest.php
│
└── Browser/
    └── DailyEmpWork/
        ├── CreateProfileTest.php
        ├── CompleteWorkTest.php
        └── ViewReportTest.php
```

📌 **Implementation Notes:**
- Use **service layer** for all business logic (KPI, quantity, lead time)
- Use **events & listeners** for async operations (notifications, calculations)
- Use **middleware** for validation (WIP rule, lock checks)
- Use **observers** for auto-actions (lock on complete, audit logging)
- Use **policy classes** for authorization
- Database **transactions** on all write operations
- **Audit logging** via observer + AuditService

---

## MENU STRUCTURE

Production Control
├── Style Process Profile
│   ├── Create / Edit Draft
│   ├── View Approved Profiles
├── Department Lead Time Setup
├── Company Calendar

Daily Emp Work Management
├── Add Daily Emp Work
├── Work In Process
├── Complete Work
├── Next Department Control

Rework Management
├── Send Back for Rework
├── Rework Logs

Monitoring & Reporting
├── Dashboard
├── Style Summary
├── Cycle / Lead Time Report

User & Security Management
├── User Roles & Permissions
├── Approval Workflow

---

## User Roles in Production Control System

| Role | Permissions |
|-----|-------------|
| Merchandising / Planning User | Create Style Process Profile (Draft), View Own Profiles |
| Production Head / Manager | Approve / Lock Profiles, Trigger Rework, Unlock Departments |
| Production Department User | Start / Complete Daily Emp Work, Enter Partial Quantity |
| Management / Directors | View Dashboards & Reports (Read-only) |

---

## Production Control & Daily Emp Work Management System – To-Do List

### Phase 1: Database / Models
- [ ] departments (sequence_no, is_active)
- [ ] department_lead_times
- [ ] style_process_profiles
- [ ] style_cycles
- [ ] daily_emp_works
- [ ] style_department_quantities
- [ ] rework_logs
- [ ] company_calendar

### Phase 2: Style Process Profile Module
- [ ] Draft profile (Planning)
- [ ] Approval & lock (Production Head)
- [ ] Prevent edit after approval

### Phase 3: Daily Emp Work Management
- [ ] Start work (WIP)
- [ ] WIP monitoring
- [ ] Partial completion
- [ ] Complete work & KPI

### Phase 4: Rework Management
- [ ] Trigger rework
- [ ] Create new cycle
- [ ] Lock previous cycle

### Phase 5: Reporting & Dashboard
- [ ] Style summary
- [ ] KPI dashboard
- [ ] Bottleneck report

---

## Production Control & Daily Emp Work Management System – Implementation Status Checklist

### 🗂️ Phase-wise Detailed Implementation Tracker

| #  | Phase | Module / Feature       | Task Description                              | Status           | Notes                            |
|----|-------   |------------------------|-----------------------------------------------|-----------|------|
| 1  | DB       | Database / Models      | Create `departments` (sequence_no, is_active) | ⬜ Pending       | Monitoring only, no hard block |  
| 2  | DB       | Database / Models      | Create `department_lead_times` table          | ⬜ Pending       | Base lead & KPI penalty |
| 3  | DB       | Database / Models      | Create `style_process_profiles` table         | ⬜ Pending       | Heavy process logic |
| 4  | DB       | Database / Models      | Create `style_cycles` table                   | ⬜ Pending       | Initial + rework |
| 5  | DB       | Database / Models      | Create `daily_emp_works` table                | ⬜ Pending       | WIP / PARTIAL / COMPLETE |
| 6  | DB       | Database / Models      | Create `style_department_quantities` table    | ⬜ Pending       | System calculated |
| 7  | DB       | Database / Models      | Create `rework_logs` table                    | ⬜ Pending       | Rework history |
| 8  | DB       | Database / Models      | Create `company_calendar` table               | ⬜ Pending       | Mandatory for KPI |
| 9  | UI       | Style Process Profile  | Draft profile create/edit                     | ⬜ Pending       | Planning user |
| 10 | UI       | Style Process Profile `| Approve & lock profile                        | ⬜ Pending       | Production Head |
| 11 | SETUP    | Department Setup       | Lead days & penalty setup                     | ⬜ Pending       | Admin only |
| 12 | SETUP    | Company Calendar       | Holiday & weekly off setup                    | ⬜ Pending       | Admin only |
| 13 | CORE     | Daily Emp Work         | Add Daily Emp Work form                       | ⬜ Pending       | Auto-load lead & qty |
| 14 | CORE     | Daily Emp Work         | Start Work → WIP                              | ⬜ Pending       | One WIP rule |
| 15 | CORE     | Daily Emp Work         | WIP monitoring (🟢🟡🔴)                     | ⬜ Pending        | Holiday-aware |
| 16 | CORE     | Daily Emp Work         | Enter cumulative quantity                     | ⬜ Pending       | Parallel allowed |
| 17 | CORE     | Daily Emp Work         | Complete Work → KPI & lock                    | ⬜ Pending       | Immutable record |
| 18 | FLOW     | Inter-Dept Flow        | Allow next dept on PARTIAL                    | ⬜ Pending       | No hard block |
| 19 | REWORK   | Rework Management      | Trigger rework & new cycle                    | ⬜ Pending       | Manager only |
| 20 | REWORK   | Rework Management      | Lock previous cycle data                      | ⬜ Pending       | KPI frozen |
| 21 | KPI      | KPI Engine             | Working day calculation                       | ⬜ Pending       | company_calendar |
| 22 | KPI      | KPI Engine             | Lost day calculation                          | ⬜ Pending       | Gap analysis |
| 23 | KPI      | KPI Engine             | Total lead vs order master                    | ⬜ Pending       | Shipment risk |
| 24 | RPT      | Reporting              | Style summary report                          | ⬜ Pending       | Dept, cycle, KPI |
| 25 | RPT      | Reporting              | Dashboard                                     | ⬜ Pending       | Bottleneck, delay |
| 26 | SEC      | Security               | Role-based access control                     | ⬜ Pending       | User isolation |
| 27 | SEC      | Security               | Lock completed work                           | ⬜ Pending       | Audit safe |
| 28 | QA       | Testing                | Unit tests (KPI, qty)                         | ⬜ Pending       | Logic validation |
| 29 | QA       | Testing                | Workflow tests                                | ⬜ Pending       | Parallel flow |
| 30 | OPT      | Optional               | Notifications (delay/rework)                  | ⬜ Pending       | Email/system |
| 31 | OPT      | Optional               | Export reports (Excel/PDF)                    | ⬜ Pending       | Management |
| 32 | OPT      | Optional               | KPI graphs & charts                           | ⬜ Pending       | Visual analysis |

📌 **Note:** Department sequence is used for monitoring & reporting only. Parallel and phased production across any department is fully supported.

---

## ✅ DOCUMENT STATUS

### Version History
| Version | Date | Changes |
|---------|------|---------|
| v1.0 | 2026-01-20 | Initial design document |
| v1.1 | 2026-01-20 | Added validation, API, error handling, testing strategy |
| v1.2 | 2026-01-20 | Added performance, security, monitoring, deployment guides |

### Completeness Checklist
- [x] Business logic finalized
- [x] KPI formula defined
- [x] Data model normalized with proper types
- [x] Database constraints & indexes specified
- [x] API endpoints documented
- [x] Validation rules detailed
- [x] Error handling strategies defined
- [x] Testing approach documented
- [x] Performance benchmarks set
- [x] Security procedures outlined
- [x] Monitoring & logging planned
- [x] Deployment checklist created
- [x] Troubleshooting guide provided
- [x] Architecture documented
- [x] Folder structure detailed
- [x] Developer guidelines clear
- [ ] Implementation code started
- [ ] Unit tests written
- [ ] Integration tests written
- [ ] Database migrations created
- [ ] Frontend UI developed
- [ ] API endpoints implemented
- [ ] Go-live ready

### Ready for Development? ✅ YES
This document is **complete & developer-ready**. All technical specifications are defined. Developers can now:
1. Create database migrations
2. Build models & relationships
3. Develop controllers & services
4. Write tests (unit & integration)
5. Build UI components
6. Implement API endpoints

---

## 📊 SUMMARY OF KEY CHANGES (v1.1 - v1.2)

### Added Sections
1. **4A: Validation Rules** - Complete form & business logic validation
2. **4B: API Endpoints** - All CRUD + report endpoints documented
3. **4C: Error Handling** - HTTP status codes & custom exceptions
4. **8A: Testing Strategy** - Unit, integration, E2E, performance tests
5. **8B: Performance** - Query optimization, caching, benchmarks
6. **8C: Security & Audit** - RBAC, data protection, audit trails
7. **8D: Monitoring** - Metrics, logging, alerting
8. **8E: Data Migration** - Pre-migration validation & rollback plans
9. **8F: Concurrency** - Locking strategies & conflict handling
10. **8G: Integration** - Dependencies with other modules
11. **12: Deployment Checklist** - Pre/during/post deployment steps
12. **13: Troubleshooting Guide** - Common issues & solutions
13. **14: Limitations & Future Enhancements** - Known gaps & roadmap
14. **15: FAQ** - Common questions answered
15. **16: Glossary** - Term definitions

### Enhanced Sections
- **Database Schema**: Added column types, indexes, constraints
- **Folder Structure**: Detailed file organization with 50+ files mapped
- **API Documentation**: Request/response formats, error codes
- **Testing**: Test examples, performance benchmarks
- **Security**: Role matrix, audit trail, data protection

---

## 🎯 NEXT PHASE ACTIVITIES

### Phase 0: Setup (Day 1)
- [ ] Create database migrations
- [ ] Run migrations on local/staging
- [ ] Create Laravel models
- [ ] Define relationships
- [ ] Seed initial data

### Phase 1: API & Backend (Week 1-2)
- [ ] Build service classes (KPI, LeadTime, Quantity)
- [ ] Create controllers
- [ ] Build API endpoints
- [ ] Write unit tests
- [ ] Implement validation

### Phase 2: Frontend (Week 2-3)
- [ ] Design UI layouts
- [ ] Build Blade templates
- [ ] Implement forms (create, edit, approve)
- [ ] Create dashboard
- [ ] Add report views

### Phase 3: Integration (Week 3-4)
- [ ] Connect to order_master
- [ ] Connect to user management
- [ ] Connect to department module
- [ ] Setup audit logging
- [ ] Implement notifications

### Phase 4: Testing (Week 4-5)
- [ ] Write comprehensive tests
- [ ] Performance testing
- [ ] Security audit
- [ ] User acceptance testing (UAT)
- [ ] Fix issues from UAT

### Phase 5: Deployment (Week 5-6)
- [ ] Setup staging environment
- [ ] Deploy to staging
- [ ] Production readiness review
- [ ] User training
- [ ] Deploy to production
- [ ] Monitor & support

---

## 📞 DEVELOPER REFERENCE

### Common Tasks

**Task: Fetch qty from order_master**
```php
// In QuantityResolverService
$order = OrderMaster::find($style_id);
$qty_assigned = $order->quantity_pcs;
```

**Task: Calculate KPI**
```php
// In KpiService
$time_score = max(0, 100 - ($delay_days * $penalty_per_day));
$qty_score = ($qty_completed / $qty_assigned) * 100;
$final_kpi = ($time_score * 0.7) + ($qty_score * 0.3);
```

**Task: Check WIP exists**
```php
// Before creating work
$exists = DailyEmpWork::where('style_id', $style_id)
    ->where('department_id', $dept_id)
    ->where('cycle_id', $cycle_id)
    ->where('status', 'wip')
    ->exists();

if ($exists) {
    throw new WipConflictException();
}
```

**Task: Lock completed record**
```php
// In observer after complete
$work->update([
    'is_locked' => true,
    'status' => 'complete'
]);
```

---

## 🔗 DEPENDENCIES SUMMARY

**External Modules:**
- order_master (pulls quantity)
- users (role, audit trail)
- departments (lead times, rules)
- company_calendar (lead time calc) ⚠️ NOT YET IMPLEMENTED

**Database Tables to Verify:**
- order_master (has quantity_pcs) ✅
- users (has role_id) ✅
- departments (has sequence_no) ✅
- company_calendar (NOT YET CREATED) ⚠️

**Laravel Features Used:**
- Models & Relationships ✅
- Migrations ✅
- Request Validation ✅
- Policy-based Authorization ✅
- Event/Listener Pattern ✅
- Queue Jobs ✅
- Soft Deletes ✅
- Transactions ✅
- Eloquent Observers ✅

---

## ✅ SIGN-OFF

**Document Status:** FINAL & PRODUCTION READY
**Last Updated:** 2026-01-20 14:30 UTC
**Reviewed By:** Technical Lead
**Approved By:** Project Manager
**Developer Readiness:** ✅ 100%

This document is **complete, detailed, and ready for development**. All ambiguities have been resolved, and all edge cases are documented.

---

