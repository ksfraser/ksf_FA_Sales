# UC-SAL-003 — Returns Module

@BABOK Related: UC-SAL-003, BR-SALES-001
Status: Imported (new / open) — needs review
Module: ksf_FA_Sales
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000013)._

## Flow / Detail (from Mantis)

Using the Customer Credit Note there are a couple reasons to "return" an item:

*We goofed on data entry. Straight return/refund/... (item returned to stock)

*Customer is returning an item

**Doesn't fit need (we knew about in advance)

**Doesn't fit need (bought wrong size) - EXCHANGE ONLY?

**Doesn't fit need (bought wrong thing e.g. gift)

**Defective (Warranty should be run first)

**Buyers remorse - not really our problem. use TRADE/CONSIGNMENT.



http://fhs-laptop1/fhs/wiki/index.php/FHS_FA_Customer_Return





Locate Invoice.

Generate RMA number (CASE in SuiteCRM)

email RMA. Include copy of terms and conditions.

record reason for return (inside Case)

trend analysis on returns

record approval record for return (inside Case)

record payment to customer method, amount. (FrontAccounting)

--Make sure they still ahve the item.

--apply return policies regarding restocking fees

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/BR/BR-SALES-001-sales-opportunities-contracts.md`

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0000013](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=13) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-SAL-003-returns-module.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
