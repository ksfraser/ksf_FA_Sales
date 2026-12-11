# UAT-SAL-001 — Recurrent invoice period coverage

@BABOK Related: UAT-SAL-001, UC-SAL-001, BR-SAL-001

| | |
|---|---|
| ID | UAT-SAL-001 |
| Status | Draft — not executed |
| Module | ksf_FA_Sales |
| Environment | FA 2.4.19 + ksf_FA_Sales, MySQL |

## Use Cases

- `ksf_FA_Sales/ProjectDcs/UC-SAL-001-recurrent-invoice-period.md`

## Test Cases

### UAT-SAL-001-001-coverage

**Given** from/to dates on a recurrent invoice,
**When** invoices generate,
**Then** they cover from-date through to-date minus one day.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/UC-SAL-001-recurrent-invoice-period.md`
**Requirements covered:** BR-SAL-001
**Tests:** _none_
