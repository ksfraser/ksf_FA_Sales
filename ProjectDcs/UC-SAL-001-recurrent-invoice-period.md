# UC-SAL-001 — Recurrent invoice period coverage

@BABOK Related: UC-SAL-001, BR-SAL-001

Status: Draft — design only
Module: ksf_FA_Sales

## Summary
A recurrent invoice defines the period it covers ("in arrears": from-date
through to-date minus one day) so billing cycles are unambiguous.

## Actors
- Billing clerk

## Preconditions
- Customers and items configured.

## Main flow
1. Clerk creates/edits a recurrent invoice with from/to dates.
2. System covers the period in arrears and generates invoices accordingly.

## Alternate flows
- **2a. Missing dates:** default from the last invoiced period.

## Postconditions
- Recurrent invoices carry explicit period coverage.

## Acceptance
- Period coverage per UAT-SAL-001.

## Relationships

**Parent:** `ksf_FA_Sales/ProjectDcs/BR-SAL-001-recurrent-invoices-show-period-coverage-in-arrears.md`
**Children:** _none_
**Requirements covered:** BR-SAL-001
**Tests:** UAT-SAL-001
