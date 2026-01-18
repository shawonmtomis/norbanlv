### Daily Work Management System ###

---

## 1️⃣ MODULE NAME
**Daily Work Management System**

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
Production quantity (`quantity_pcs`) will be **auto-loaded from the Order Master module logic** and used internally by the Daily Work system. No structural change is required in this document.

---

## 3️⃣ CORE DATA MODELS

### 3.1 department_lead_times
| Field            | Description |
|-------           |------------|
| department_id    | FK → departments |
| base_lead_days   | Standard lead days |
| penalty_per_day  | KPI penalty per delayed day |

---

### 3.2 style_process_profiles
| Field | Description |
|------|------------|
| style_id | FK → order_master |
| is_heavy_print | Boolean |
| is_heavy_embroidery | Boolean |
| is_wash | Boolean |
| extra_print_days | Integer |
| extra_embroidery_days | Integer |
| extra_wash_days | Integer |
| status | Draft / Approved |
| created_by | User ID |
| approved_by | User ID |

---

### 3.3 style_cycles
Defines **initial & rework production cycles**.

| Field | Description |
|------|------------|
| id | PK |
| style_id | FK → order_master |
| cycle_no | 1,2,3... |
| trigger_reason | Initial / Rework |
| triggered_by | User ID |
| started_at | Timestamp |
| ended_at | Timestamp |

---

### 3.4 daily_works (Activity Log)
| Field | Description |
|------|------------|
| style_id | FK → order_master |
| department_id | FK → departments |
| user_id | FK → users |
| cycle_no | FK → style_cycles |
| start_datetime | Timestamp |
| end_datetime | Timestamp |
| status | WIP / PARTIAL / COMPLETE / CANCEL |
| qty_completed | Entered per transaction |
| base_lead_days | Integer |
| extra_lead_days | Integer |
| final_lead_days | Integer |
| kpi_score | Numeric |

🔒 **Rule:** Only **one WIP** allowed per style + department + cycle.

---

### 3.5 style_department_quantities (System Calculated)
| Field | Description |
|------|------------|
| style_id | FK → order_master |
| department_id | FK → departments |
| cycle_no | FK → style_cycles |
| qty_assigned | Auto from order_master.quantity_pcs |
| qty_completed | System-calculated cumulative |
| qty_pending | Auto = assigned − completed |

📌 **Important:**  
This table is **NOT user-editable**. It is derived from `daily_works`.

---

### 3.6 rework_logs
| Field | Description |
|------|------------|
| style_id | FK → order_master |
| from_department_id | FK → departments |
| cycle_no | FK → style_cycles |
| reason | Text |
| created_by | User ID |
| created_at | Timestamp |

---

## 4️⃣ QUANTITY SOURCE & RULES

- `qty_assigned` = `order_master.quantity_pcs`
- Users **cannot edit** assigned quantity
- `qty_completed` is cumulative per department & cycle
- System enforces:
  - `qty_completed ≤ quantity_pcs`
- Partial & parallel department work is allowed

---

## 5️⃣ USER WORK FLOW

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
```

**Example:**
- Prev end: 10 Jan  
- Next start: 13 Jan  
- 11–12 Jan holiday  
- Lost days = 0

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
- Daily Work & KPI engine are designed to depend on it
- Until the module is implemented:
  - All days will be treated as working days
  - Holiday / weekly off deduction will not apply
  - KPI & lead-time reports will be considered informational only

---

## 9️⃣ SECURITY RULES

- Only Manager can approve profiles & trigger rework
- Completed work is immutable
- DB-level transactions required for quantity updates

---

## 1️⃣0️⃣ SYSTEM PURPOSE

- Prevent fake reporting
- Ensure accountability
- Support buyer delay justification
- Enable data-driven management

---

## 1️⃣1️⃣ HARD RULES FOR DEVELOPERS

- Quantity must come only from `order_master.quantity_pcs`
- Do NOT hard-block based on department sequence
- Do NOT allow manual override of cumulative quantities
- Daily Work depends on company_calendar

---
## FOLDER STRUCTURE (Laravel)

```text
app/
├── Models/
│   └── DailyWork/
│       ├── DailyWorkDepartment.php
│       ├── DailyWorkDepartmentLeadTime.php
│       ├── DailyWorkStyleProcessProfile.php
│       ├── DailyWorkStyleCycle.php
│       ├── DailyWorkDailyWork.php
│       ├── DailyWorkStyleDepartmentQuantity.php
│       ├── DailyWorkReworkLog.php
│       └── DailyWorkCompanyCalendar.php
│
├── Http/
│   ├── Controllers/
│   │     └── DailyWork/
│   │         ├── DailyWorkStyleProcessProfileController.php
│   │         ├── DailyWorkDailyWorkController.php
│   │         ├── DailyWorkReworkController.php
│   │         ├── DailyWorkDashboardController.php
│   │         └── DailyWorkReportController.php
│   │
│   ├── Requests/
│   │     └── DailyWork/
│   │         ├── DailyWorkStoreRequest.php
│   │         ├── DailyWorkUpdateRequest.php
│   │         └── DailyWorkApproveProfileRequest.php
│   │
│   └── Middleware/
│       └── DailyWorkEnsureSingleWipPerDept.php
│
├── Services/
│   └── DailyWork/
│       ├── DailyWorkQuantityResolverService.php
│       ├── DailyWorkLeadTimeService.php
│       ├── DailyWorkKpiService.php
│       ├── DailyWorkReworkService.php
│       └── DailyWorkCalendarService.php
│
├── Policies/
│   └── DailyWorkPolicy.php
│
└── Helpers/
    └── DailyWorkDateHelper.php


routes/
    ├── daily_work_web.php
    └── daily_work.php


resources/
    ├── views/
    │   └── daily_work/
    │       ├── style_profiles/
    │       ├── daily_work/
    │       ├── rework/
    │       └── reports/
    │
    ├── js/
    │   └── daily_work/
    └── css/
    └── daily_work/


database/
├── migrations/
│   └── daily_work/
│       ├── create_daily_work_department_lead_times_table.php
│       ├── create_daily_work_style_process_profiles_table.php
│       ├── create_daily_work_style_cycles_table.php
│       ├── create_daily_work_daily_works_table.php
│       ├── create_daily_work_style_department_quantities_table.php
│       ├── create_daily_work_rework_logs_table.php
│       └── create_daily_work_company_calendar_table.php
│
└── seeders/
    └── DailyWorkSeeder.php
```

📌 **Notes:**
- `QuantityResolverService` অবশ্যই `order_master.quantity_pcs` থেকে quantity pull করবে
- সব write অপারেশন DB transaction-এর ভিতরে হবে
- `EnsureSingleWipPerDept` middleware একাধিক WIP ব্লক করবে

---

## MENU STRUCTURE

Production Control
├── Style Process Profile
│   ├── Create / Edit Draft
│   ├── View Approved Profiles
├── Department Lead Time Setup
├── Company Calendar

Daily Work Management
├── Add Daily Work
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
| Production Department User | Start / Complete Daily Work, Enter Partial Quantity |
| Management / Directors | View Dashboards & Reports (Read-only) |

---

## Production Control & Daily Work Management System – To-Do List

### Phase 1: Database / Models
- [ ] departments (sequence_no, is_active)
- [ ] department_lead_times
- [ ] style_process_profiles
- [ ] style_cycles
- [ ] daily_works
- [ ] style_department_quantities
- [ ] rework_logs
- [ ] company_calendar

### Phase 2: Style Process Profile Module
- [ ] Draft profile (Planning)
- [ ] Approval & lock (Production Head)
- [ ] Prevent edit after approval

### Phase 3: Daily Work Management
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

## Production Control & Daily Work Management System – Implementation Status Checklist

### 🗂️ Phase-wise Detailed Implementation Tracker

| #  | Phase | Module / Feature       | Task Description                              | Status           | Notes                            |
|----|-------|------------------------|-----------------------------------------------|-----------|------|
| 1  | DB    | Database / Models      | Create `departments` (sequence_no, is_active) | ⬜ Pending       | Monitoring only, no hard block |
| 2  | DB    | Database / Models      | Create `department_lead_times` table          | ⬜ Pending       | Base lead & KPI penalty |
| 3  | DB    | Database / Models      | Create `style_process_profiles` table         | ⬜ Pending       | Heavy process logic |
| 4  | DB    | Database / Models      | Create `style_cycles` table                   | ⬜ Pending       | Initial + rework |
| 5  | DB    | Database / Models      | Create `daily_works` table                    | ⬜ Pending       | WIP / PARTIAL / COMPLETE |
| 6  | DB    | Database / Models      | Create `style_department_quantities` table    | ⬜ Pending       | System calculated |
| 7  | DB    | Database / Models      | Create `rework_logs` table                    | ⬜ Pending       | Rework history |
| 8  | DB    | Database / Models      | Create `company_calendar` table               | ⬜ Pending       | Mandatory for KPI |
| 9  | UI    | Style Process Profile  | Draft profile create/edit                     | ⬜ Pending       | Planning user |
| 10 | UI    | Style Process Profile `| Approve & lock profile                        | ⬜ Pending       | Production Head |
| 11 | SETUP | Department Setup       | Lead days & penalty setup                     | ⬜ Pending       | Admin only |
| 12 | SETUP | Company Calendar       | Holiday & weekly off setup                    | ⬜ Pending       | Admin only |
| 13 | CORE  | Daily Work             | Add Daily Work form                           | ⬜ Pending       | Auto-load lead & qty |
| 14 | CORE  | Daily Work             | Start Work → WIP                              | ⬜ Pending       | One WIP rule |
| 15 | CORE  | Daily Work             | WIP monitoring (🟢🟡🔴)                     | ⬜ Pending        | Holiday-aware |
| 16 | CORE  | Daily Work             | Enter cumulative quantity                     | ⬜ Pending       | Parallel allowed |
| 17 | CORE  | Daily Work             | Complete Work → KPI & lock                    | ⬜ Pending       | Immutable record |
| 18 | FLOW  | Inter-Dept Flow        | Allow next dept on PARTIAL                    | ⬜ Pending       | No hard block |
| 19 | REWORK| Rework Management      | Trigger rework & new cycle                    | ⬜ Pending       | Manager only |
| 20 | REWORK| Rework Management      | Lock previous cycle data                      | ⬜ Pending       | KPI frozen |
| 21 | KPI   | KPI Engine             | Working day calculation                       | ⬜ Pending       | company_calendar |
| 22 | KPI   | KPI Engine             | Lost day calculation                          | ⬜ Pending       | Gap analysis |
| 23 | KPI   | KPI Engine             | Total lead vs order master                    | ⬜ Pending       | Shipment risk |
| 24 | RPT   | Reporting              | Style summary report                          | ⬜ Pending       | Dept, cycle, KPI |
| 25 | RPT   | Reporting              | Dashboard                                     | ⬜ Pending       | Bottleneck, delay |
| 26 | SEC   | Security               | Role-based access control                     | ⬜ Pending       | User isolation |
| 27 | SEC   | Security               | Lock completed work                           | ⬜ Pending       | Audit safe |
| 28 | QA    | Testing                | Unit tests (KPI, qty)                         | ⬜ Pending       | Logic validation |
| 29 | QA    | Testing                | Workflow tests                                | ⬜ Pending       | Parallel flow |
| 30 | OPT   | Optional               | Notifications (delay/rework)                  | ⬜ Pending       | Email/system |
| 31 | OPT   | Optional               | Export reports (Excel/PDF)                    | ⬜ Pending       | Management |
| 32 | OPT   | Optional               | KPI graphs & charts                           | ⬜ Pending       | Visual analysis |

📌 **Note:** Department sequence is used for monitoring & reporting only. Parallel and phased production across any department is fully supported.

---

## ✅ STATUS
✔ Business logic finalized  
✔ KPI defined  
✔ Data model normalized  
✔ Developer-ready

