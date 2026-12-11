# UAT-SAL-003 — Returns module

@BABOK Related: UAT-SAL-003, UC-SAL-003, BR-SALES-001

| | |
|---|---|
| ID | UAT-SAL-003 |
| Status | Draft — not executed |
| Module | ksf_FA_Sales |
| Environment | FA 2.4.19 + ksf_FA_Sales, MySQL |

## Use Cases

- `ksf_FA_Sales/ProjectDcs/UC-SAL-003-returns-module.md`

## Test Cases

### UAT-SAL-003-001-return

**Given** an invoiced order,
**When** items are returned,
**Then** a credit note reverses the stock and revenue.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/UC-SAL-003-returns-module.md`
**Requirements covered:** BR-SALES-001
**Tests:** _none_
