# UC-SAL-004 — Passthrough sales

@BABOK Related: UC-SAL-004, BR-SALES-001
Status: Historical (resolved / fixed) — imported from archive
Module: ksf_FA_Sales
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000044)._

## Flow / Detail (from Mantis)

For Marcia's travel, we are taking deposits by e-transfer and then paying for them on our CC. This allows customers to pay by cash, and allows us to get the 1% CC rewards.



Process 

 - Generate Supplier Invoice for deposit item.

 - Generate Supplier Payment onto our CC (Select which GL)

 - Generate Sales Invoice to customer

 - Generate Customer Payment into our bank account (Select which GL)



Have 1 screen which takes care of all these pieces in 1 fell swoop.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/BR/BR-SALES-001-sales-opportunities-contracts.md`

**Children:** _none_

**Related:** _none_

## Source & traceability

- **Mantis:** [#0000044](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=44) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-SAL-004-passthrough-sales.md`
- **Original Mantis status:** resolved / fixed

## Acceptance

_To be defined when this archived use case is promoted._
