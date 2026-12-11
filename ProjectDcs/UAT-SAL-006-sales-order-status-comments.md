# UAT-SAL-006 — Sales order status comments

@BABOK Related: UAT-SAL-006, UC-SAL-006, BR-SALES-001

| | |
|---|---|
| ID | UAT-SAL-006 |
| Status | Draft — not executed |
| Module | ksf_FA_Sales |
| Environment | FA 2.4.19 + ksf_FA_Sales, MySQL |

## Use Cases

- `ksf_FA_Sales/ProjectDcs/UC-SAL-006-sales-order-status-comments.md`

## Test Cases

### UAT-SAL-006-001-comment

**Given** a sales order,
**When** a status comment is added,
**Then** it is audited against the order.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/UC-SAL-006-sales-order-status-comments.md`
**Requirements covered:** BR-SALES-001
**Tests:** _none_
