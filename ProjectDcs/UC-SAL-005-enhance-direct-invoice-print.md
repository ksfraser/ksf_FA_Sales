# UC-SAL-005 — Enhance Direct Invoice PRINT

@BABOK Related: UC-SAL-005, BR-SALES-001
Status: Imported (new / open) — needs review
Module: ksf_FA_Sales
Imported as: Use Case (Mantis type: IDEA)

## Primary Actor

_To be determined when promoted (from Mantis #0000050)._

## Flow / Detail (from Mantis)

sales/sales_order_entry.php?AddedDI=275&Type=0

http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=275-10&PARAM_1=275-10&PARAM_2=&PARAM_3=0&PARAM_4=&PARAM_5=&PARAM_6=0&REP_ID=107 (Print = invoice)

http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=275-10&PARAM_1=275-10&PARAM_2=&PARAM_3=1&PARAM_4=&PARAM_5=&PARAM_6=0&REP_ID=107 (Email invoice)

http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=297-12&PARAM_1=297-12&PARAM_2=&PARAM_3=&PARAM_4=0&REP_ID=112 (Print receipt)

  ??





Email not only the invoice but also the payment receipt. 



Prompt to include receipt?



Customer portal - include a link...



Reports 107 and 112 generate the invoice and the receipt. For most invoices we could probably include the payment info.



Alter header from INVOICE and RECEIPT to INVOICE (PAID).

Include Receipt info on invoice

Handle split payments.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/BR/BR-SALES-001-sales-opportunities-contracts.md`

**Children:** _none_

**Related:** `ksf_FA_Mail/ProjectDcs/BR-MAIL-001-email-customer-payment-receipt.md` ([#0000361](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=361))

## Source & traceability

- **Mantis:** [#0000050](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=50) (project: Frontaccounting)
- **Import log:** [`ProjectDcs/MANTIS-IMPORT.md`](MANTIS-IMPORT.md)
- **Doc:** `UC-SAL-005-enhance-direct-invoice-print.md`
- **Original Mantis status:** new / open

## Acceptance

_To be defined when this archived use case is promoted._
