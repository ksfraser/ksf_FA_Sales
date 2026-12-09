# MANTIS-IMPORT — Imported Mantis items for ksf_FA_Sales

**Repo:** `ksf_FA_Sales`  
**Source:** Mantis — https://fhsws002.ksfraser.com/infra/software-devel/mantis/  
**Source project(s):** Frontaccounting  
**Imported:** 2026-12-08 by opencode  
**Items:** 8 total (4 active, 4 resolved historical) — Business Requirement 1, Idea 6, Defect 1

> **Import log, not a spec.** Each entry preserves the original Mantis id for traceability (source of truth). Items may be stale and/or superseded by newer requirements or code — verify before implementing, then mint a formal `BR-/FR-/UT-` doc (see AGENTS_ARCH.md) and link it back here.

**Legend:** BR=Business Requirement · FR=Functional Requirement · IDEA=idea/proposal · BUG=defect · HOWTO=developer note · UT/FT/AT=tests · MOD=module/architecture.  
**Disposition:** *Active* = needs assessment · *Historical* = resolved in Mantis · *Already documented* = existing ProjectDcs file(s) cover it.

## Business Requirements

### Mantis #0003103 — Recurrent Invoices show period coverage in arrears
- **Type:** Business Requirement (BR)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0003103 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3103
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> Out of the box: Recurrent Invoice covers period %s - %s."), $from, add_days($to, -1));
> 
> Desired Recurrent Invoice covers period from %s."), $to);



## Ideas / Proposals

### Mantis #0000006 — daily Category sale
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000006 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=6
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> See Woocommerce plugin "product of the day". Looks like initial list setup could be time consuming but it does have a random display component. Might be able to borrow code.
> 
> Choose an item at random for sale from a category specified in config.
> 
> i.e. Monday Piping
> 
> Tues Drumming
> 
> Wed Dance
> 
> Thurs costume/dress
> 
> Fri at random
> 
> Config variable that allow/disallow random to choose repeat
> 
> Config variable to set how many days in advance to create
> 
> Config to decide whether to create FA coupons and push WOO also has sale pricing on items;
> 
> Config variable as to how much of a sale ($ off or %). have the ability to choose by category + default
> 
> 1_meta_category
> 
> id, description
> 
> List of sellable, active categories
> 
>  select category_id, description, dflt_dim1, dflt_dim2 from 1_stock_category where inactive=0 and dflt_no_sale=0 limit 10;
> 
>  select category_id, description, dflt_dim1, dflt_dim2 from 1_stock_category where inactive=0 and dflt_no_sale=0 and dflt_dim1 in (select 0,id from 1_dimensions where name like '%rum%') limit 10;
> 
> Dimensions (active)
> 
> select id,name,type_ from 1_dimensions where closed=0;
> 
>  select stock_id, category_id, description, actual_cost, last_cost, material_cost 
> 
>  from 1_stock_master 
> 
>  where inactive=0 
> 
>    and no_sale=0 
> 
>    and category_id in (select sc_id from 1_meta_category_x_stock_category where meta_id=1) 
> 
>    and stock_id not in (select stock_id from 1_day_sale_listed)
> 
>  order by rand();
> 
> ---DRUMMING
> 
> select stock_id, category_id, description, actual_cost, last_cost, material_cost from 1_stock_master where inactive=0 and no_sale=0 and category_id in ('6', '38','39','40','57') and material_cost > 0 order by rand();
> 
> ---DANCE
> 
>  select stock_id, category_id, description, actual_cost, last_cost, material_cost 
> 
>  from 1_stock_master 
> 
>  where inactive=0 
> 
>    and no_sale=0 
> 
>    and category_id in ('16','34','35','37') and material_cost > 0 order by rand();
> 
> ---PIPING
> 
> select stock_id, category_id, description, actual_cost, last_cost, material_cost from 1_stock_master where inactive=0 and no_sale=0 and category_id in ( '5', '10', '9', '11', '36', '43', '53', '36', '58', '59') and material_cost > 0 order by rand();
> 
> ---Jewelry
> 
> select stock_id, category_id, description, actual_cost, last_cost, material_cost from 1_stock_master where inactive=0 and no_sale=0 and category_id in ( 8, 18, 19, 24, 27, 72, 73, 74, 75, 76, 77, 78) and material_cost > 0 order by rand();
> 
>  select category_id, description, dflt_dim1, dflt_dim2 from 1_stock_category where inactive=0 and dflt_no_sale=0 and dflt_dim1 in (select id from 1_dimensions where name like '%rum%')
> 
> select category_id, description, dflt_dim1, dflt_dim2 from 1_stock_category where inactive=0 and dflt_no_sale=0 and dflt_dim1 in ('0', '8')
> 
> select category_id, description, dflt_dim1, dflt_dim2 from 1_stock_category where inactive=0 and dflt_no_sale=0 and description like '%rum%';
> 
> 1_meta_category_x_stock_category
> 
> id, meta_id, meta_description, sc_id, sc_description
> 
>      Allow a sc_category to be in multiple meta
> 
>  select category_id, description from 1_stock_category where inactive=0;
> 
> 1_day_sale_listed
> 
> id, stock_id, date
> 
> Get order of items to 1 day sale
> 
>  select stock_id, category_id, description, actual_cost, last_cost, material_cost 
> 
>  from 1_stock_master 
> 
>  where inactive=0 
> 
>    and no_sale=0 
> 
>    and category_id in (select sc_id from 1_meta_category_x_stock_category where meta_id=1) 
> 
>    and stock_id not in (select stock_id from 1_day_sale_listed)
> 
>  order by rand();
> 
> Create WP Post announcing sale
> 
> Create Woo sale data push
> 
> insert stock_id into 1-day_sale_listed
> 
> Create Twitter post
> 
> Create FB post
> 
> Create Instagram post


### Mantis #0000013 — Returns Module
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000013 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=13
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Using the Customer Credit Note there are a couple reasons to "return" an item:
> 
> *We goofed on data entry. Straight return/refund/... (item returned to stock)
> 
> *Customer is returning an item
> 
> **Doesn't fit need (we knew about in advance)
> 
> **Doesn't fit need (bought wrong size) - EXCHANGE ONLY?
> 
> **Doesn't fit need (bought wrong thing e.g. gift)
> 
> **Defective (Warranty should be run first)
> 
> **Buyers remorse - not really our problem. use TRADE/CONSIGNMENT.
> 
> http://fhs-laptop1/fhs/wiki/index.php/FHS_FA_Customer_Return
> 
> Locate Invoice.
> 
> Generate RMA number (CASE in SuiteCRM)
> 
> email RMA. Include copy of terms and conditions.
> 
> record reason for return (inside Case)
> 
> trend analysis on returns
> 
> record approval record for return (inside Case)
> 
> record payment to customer method, amount. (FrontAccounting)
> 
> --Make sure they still ahve the item.
> 
> --apply return policies regarding restocking fees


### Mantis #0000044 — Passthrough sales
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0000044 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=44
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> For Marcia's travel, we are taking deposits by e-transfer and then paying for them on our CC. This allows customers to pay by cash, and allows us to get the 1% CC rewards.
> 
> Process 
> 
>  - Generate Supplier Invoice for deposit item.
> 
>  - Generate Supplier Payment onto our CC (Select which GL)
> 
>  - Generate Sales Invoice to customer
> 
>  - Generate Customer Payment into our bank account (Select which GL)
> 
> Have 1 screen which takes care of all these pieces in 1 fell swoop.


### Mantis #0000050 — Enhance Direct Invoice PRINT
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000050 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=50
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> sales/sales_order_entry.php?AddedDI=275&Type=0
> 
> http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=275-10&PARAM_1=275-10&PARAM_2=&PARAM_3=0&PARAM_4=&PARAM_5=&PARAM_6=0&REP_ID=107 (Print = invoice)
> 
> http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=275-10&PARAM_1=275-10&PARAM_2=&PARAM_3=1&PARAM_4=&PARAM_5=&PARAM_6=0&REP_ID=107 (Email invoice)
> 
> http://fhs-laptop1.ksfraser.com/devel/fhs/frontaccounting/reporting/prn_redirect.php?PARAM_0=297-12&PARAM_1=297-12&PARAM_2=&PARAM_3=&PARAM_4=0&REP_ID=112 (Print receipt)
> 
>   ??
> 
> Email not only the invoice but also the payment receipt. 
> 
> Prompt to include receipt?
> 
> Customer portal - include a link...
> 
> Reports 107 and 112 generate the invoice and the receipt. For most invoices we could probably include the payment info.
> 
> Alter header from INVOICE and RECEIPT to INVOICE (PAID).
> 
> Include Receipt info on invoice
> 
> Handle split payments.


### Mantis #0000066 — Sales Order - Status Comments
- **Type:** Idea (IDEA)
- **Mantis status:** new / resolution: open
- **Source:** mantis #0000066 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=66
- **Source project:** Frontaccounting
- **Disposition:** Active — verify against current code (may be superseded)

> Allow a note to be attached to a sales order for status tracking.
> 
> Push Note to CRM. Do we need to generate CASEs for outstanding sales orders and track that way?


### Mantis #0002498 — Product not in drop down in Direct Invoice
- **Type:** Idea (IDEA)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002498 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2498
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> New product not showing as saleable in Direct Invoice.



## Defects

### Mantis #0002538 — Undefined offset: 0 in file: /var/www/html/fhs/frontaccounting/sales/sales_order_entry.php at line 147
- **Type:** Defect (BUG)
- **Mantis status:** resolved / resolution: fixed
- **Source:** mantis #0002538 — https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2538
- **Source project:** Frontaccounting
- **Disposition:** Historical — resolved (fixed)

> https://fhsws002/fhs/frontaccounting/sales/sales_order_entry.php?UpdatedID=1317
> 
> Updated a Sales Order. (StA Fire PD in this case).

## Promoted requirement docs (individual files)

Minted per AGENTS.md (one requirement per file). Each doc carries the
Mantis source link and points back to this import log.

| Mantis | Type | Doc |
|---|---|---|
| [#0000006](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=6) | UC | [`UC-SAL-002-daily-category-sale.md`](UC-SAL-002-daily-category-sale.md) |
| [#0000013](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=13) | UC | [`UC-SAL-003-returns-module.md`](UC-SAL-003-returns-module.md) |
| [#0000044](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=44) | UC | [`UC-SAL-004-passthrough-sales.md`](UC-SAL-004-passthrough-sales.md) |
| [#0000050](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=50) | UC | [`UC-SAL-005-enhance-direct-invoice-print.md`](UC-SAL-005-enhance-direct-invoice-print.md) |
| [#0000066](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=66) | UC | [`UC-SAL-006-sales-order-status-comments.md`](UC-SAL-006-sales-order-status-comments.md) |
| [#0002498](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=2498) | UC | [`UC-SAL-007-product-not-in-drop-down-in-direct-invoice.md`](UC-SAL-007-product-not-in-drop-down-in-direct-invoice.md) |
| [#0003103](https://fhsws002.ksfraser.com/infra/software-devel/mantis/view.php?id=3103) | BR | [`BR-SAL-001-recurrent-invoices-show-period-coverage-in-arrears.md`](BR-SAL-001-recurrent-invoices-show-period-coverage-in-arrears.md) |
