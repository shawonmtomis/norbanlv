# Daily Work Module – Developer Brief

## 1. Objective
> আমাদের system-এ একটি **Daily Work Module** যার মাধ্যমে User / Supervisor / Admin সবাই **Order-wise কাজ লগ করতে পারবে** এবং পরে **manual performance review** করা যাবে।

## 2. User Roles & Capability

| Role | Add Work | Add for Other User | Approve | Review Performance |
|----|----|----|----|----|
| User | ✅ | ❌ | ❌ | ❌ |
| Supervisor | ✅ | ✅ | ✅ | ✅ |
| Admin | ✅ | ✅ | ✅ | ✅ |

## 3. Core Workflow
```
1. User / Supervisor / Admin logs in
2. Select Daily Work Module
3. Select Order (dropdown, active orders only)
4. Select Task (order-wise)
5. Select User (Supervisor/Admin only; auto current user for User role)
6. Enter Work Date, Hours, Description
7. Save as Draft / Submit
8. Daily Work Approval by Supervisor/Admin (Approve / Reject)
9. Task Status updated automatically (Open → In Progress → Completed)
10. Performance Review prepared monthly
11. Supervisor manually sets performance scores
12. Review locked after submission
13. Reports generated (User-wise, Order-wise, Performance history)
```

## 4. Daily Work Entry Requirements

### Fields
- User (Supervisor/Admin only)
- Order (dropdown, active orders only)
- Task (order-wise)
- Work Date (no future)
- Description
- Hours Spent
- Status (Draft / Submitted / Approved / Rejected)

### Rules
- Completed task → no new entry
- Closed order → blocked
- Approved work → locked
- Audit fields required (created_by, approved_by)

## 5. Multi-Day Task Handling
- Task table থাকবে
- Daily work log হবে task-wise
- Task status: Open → In Progress → Completed
- One task → multiple daily logs

## 6. Approval Flow
- User submit → Supervisor approve
- Reject হলে remarks mandatory
- Supervisor/Admin direct approve করতে পারবে

## 7. Performance Review (Manual)
- Monthly period based
- System summary দেখাবে
- Supervisor final score manually set করবে
- Review locked after submit

## 8. Reports Required
- User daily work report
- Order-wise effort report
- Performance history

## 9. Deliverables Expected
- Migration files
- Models + relations
- Controllers + services
- Blade UI
- Validation
- Sample seed data
- README (workflow explained)

## 10. Acceptance Criteria
- Role-wise access verified
- Approval logic working
- Performance review locked
- Reports match approved data only

## 11. How to Talk to Developer (Tips)


