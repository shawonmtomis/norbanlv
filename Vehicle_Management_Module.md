# 🚗 Vehicle Management Module
## Full Practical Blueprint (SRS / PRD Ready)

---

## 1. System Goal
The purpose of this system is to create a complete Vehicle Management solution where:
- Vehicle usage (Trip / Rent) will be tracked
- Bill will be calculated based on KM and time
- If more than 10 hours, OT (Overtime) will be calculated as minutes
- Rate_per_KM, Rate_per_Minute and Weekend rule will be variable
- Meter reading (Start KM / End KM) will be calculated
- Daily KM Run, Fuel, Maintenance and Invoice can be managed

---


## 2. Core Business Rules

### 2.1 Time Rule
- Start Time – End Time: Manual Entry
- Total Time = End Time − Start Time
- OT Threshold = 10 Hours (600 minutes)
- OT Minutes = max(0, TotalMinutes − 600)

### 2.2 KM Rule
- Start KM এবং End KM মিটার রিডিং থেকে ইনপুট
- Total KM = End KM − Start KM

### 2.3 Billing Rule
- KM Charge = Total KM × Rate_per_KM
- OT Charge = OT Minutes × Rate_per_Minute
- Weekend হলে আলাদা rule apply হবে
- সব Rate Configurable

---

## 3. High Level Modules
1. Setup / Configuration
2. Master Data
3. Trip / Rent Management
4. Billing Engine
5. Invoice & Payment
6. Fuel / Oil / Gas Management
7. Maintenance Management
8. Reports & Dashboard
9. User & Security

---

## 4. Module Details

---

## Module 1: Setup / Configuration

### Rate Card Setup
- Applies To: Global / Vehicle / Customer / Project
- Effective Date Range
- Rate_per_KM
- Rate_per_Minute
- OT Threshold (Default 10 Hours)
- Weekend Rule:
  - Multiplier
  - Different Rate
  - Fixed Extra

### Weekend / Holiday Setup
- Weekend Days
- Holiday Dates

---

## Module 2: Master Data

### Vehicle Master
- Vehicle Registration No
- Brand / Model
- Fuel Type
- Status
- Last Meter Reading

### Driver Master (Optional)
- Driver Name
- License
- Contact

### Customer / Project (Optional)
- Name
- Special Rate (if any)

---

## Module 3: Trip / Rent Management

### Trip Entry
- Date
- Vehicle
- Driver
- Start Time
- End Time
- Start KM
- End KM
- Purpose

### Auto Calculation
- Total Minutes
- OT Minutes
- Total KM

### Validation
- End KM < Start KM → Error
- End Time < Start Time → Next Day Handle

---

## Module 4: Billing Engine

### Calculation Formula
```
TotalKM = EndKM - StartKM
TotalMinutes = EndTime - StartTime
OTMinutes = max(0, TotalMinutes - 600)

KMAmount = TotalKM * Rate_per_KM
OTAmount = OTMinutes * Rate_per_Minute

Subtotal = KMAmount + OTAmount
WeekendAdjustment = ApplyWeekendRule()
TotalBill = Subtotal + WeekendAdjustment
```

---

## Module 5: Invoice & Payment

### Invoice
- Invoice No
- Date
- Trip Reference
- KM Charge
- OT Charge
- Weekend Adjustment
- Total Amount
- Status

### Payment
- Payment Date
- Amount
- Mode
- Due Amount

---

## Module 6: Daily KM Run
- Vehicle-wise daily start KM
- Vehicle-wise daily end KM
- Daily KM Run

---

## Module 7: Fuel / Oil / Gas Management

### Fuel Entry
- Date
- Vehicle
- Fuel Type
- Quantity (Liter)
- Amount
- Vendor

### Fuel Reports
- Daily Fuel Cost
- Monthly Fuel Cost
- Mileage (Optional)

---

## Module 8: Maintenance Management

### Maintenance Log
- Date
- Vehicle
- Type (Service / Repair / Parts)
- Cost
- Next Service Date / KM

### Alerts
- Service Due Alert

---

## Module 9: Reports & Dashboard

### Reports
- Trip Report
- Billing Report
- Fuel Report
- Maintenance Report
- Vehicle Cost Report

### Dashboard
- Today KM
- Today OT
- Fuel Cost
- Vehicles in Workshop

---

## Module 10: User & Security

### User Roles
- Admin
- Data Entry
- Accounts
- Viewer

### Security
- Edit Lock after Invoice Final
- Audit Log

---

## 5. Database Tables (Summary)
- vehicles
- drivers
- customers
- rate_cards
- trips
- invoices
- payments
- fuel_logs
- maintenance_logs
- users
- audit_logs

---

## 6. Menu Structure
Dashboard  
Vehicles  
Trips / Rent  
Billing & Invoice  
Payments  
Fuel Management  
Maintenance  
Reports  
Settings  
Users & Roles  

---

## 7. Implementation Status Checklist

| Module/Feature                | Status              | Notes |
|-------------------------------|---------------------|-------|
| Rate Card Setup               | ✅ Complete         | All rate config, weekend rules present |
| Weekend/Holiday Setup         | ⚠️ Partial         | Weekend config OK, holiday setup not confirmed |
| Vehicle Master                | ✅ Complete         | CRUD, all fields present |
| Driver Master                 | ✅ Complete         | CRUD, all fields present |
| Customer/Project              | ✅ Complete         | CRUD, special rates supported |
| Trip/Rent Management          | ✅ Complete         | CRUD, auto calculation, validation |
| Billing Engine                | ✅ Complete         | Formula, configurable rates |
| Invoice & Payment             | ✅ Complete         | CRUD, payment tracking |
| Daily KM Run                  | ✅ Complete         | Daily start/end KM, run calculation |
| Fuel/Oil/Gas Management       | ✅ Complete         | CRUD, reports, mileage optional |
| Maintenance Management        | ✅ Complete         | CRUD, next service, cost |
| Service Due Alerts            | ⚠️ Partial         | Alert logic not confirmed |
| Reports & Dashboard           | ✅ Complete         | All core reports, dashboard widgets |
| User Roles & Security         | ✅ Complete         | RBAC, edit lock, audit log |
| Holiday Dates Setup           | ❓ Missing          | Not confirmed in codebase |
| Advanced Reporting/Custom     | ❓ Missing          | Not implemented |
| Mobile App/API/Workflow/Backup| ❓ Missing          | Not implemented |

---

## Status
✅ Developer Ready  
✅ Accounts Friendly  
✅ Scalable
