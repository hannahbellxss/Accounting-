# Accounting Management Using Libre Accounting

## Activity overview

**Activity title** — AS-IS Business Process Architecture Modeling for Accounting Management

**Objective** — Document how a fictional IT equipment reseller uses Libre Accounting to manage its sales, purchases, item catalog, stock, payments, and user access. Identify manual work in the current process and describe how a future inventory API could reduce it.

## Part 1 — Fictional company and local setup

| Company profile | Details |
| --- | --- |
| Company name | BrewNest IT Equipment Trading |
| Industry | IT equipment retail and distribution |
| Founded | 2021 |
| Headquarters | Cavite, Philippines |
| Staff in the fictional scenario | 21 — 1 owner, 2 managers, 4 accountants, 5 sales staff, 5 purchasing staff, and 4 admin staff |
| Application | Libre Accounting 3.5.3 |
| Deployment | Local web application using the PHP development server and MySQL |
| Company currency | Philippine peso (PHP) |

The company profile and staffing are fictional. The demo company and product catalog are configured in the local Libre Accounting database. After signing in as the local administrator, select **BrewNest IT Equipment Trading** in the company switcher, then open **Items**.

| Item code | Product | Category | Purchase price (PHP) | Sale price (PHP) | Opening stock |
| --- | --- | --- | ---: | ---: | ---: |
| IT-LAP-001 | Laptop i5, 16 GB RAM, 512 GB SSD | Computers | 29,000 | 34,900 | 8 |
| IT-MON-001 | 24-inch IPS Monitor | Displays | 4,700 | 5,990 | 12 |
| IT-SSD-001 | 1 TB NVMe SSD | Storage | 2,600 | 3,490 | 20 |
| IT-NET-001 | Wi-Fi 6 Router | Networking | 2,700 | 3,690 | 15 |
| IT-NET-002 | 8-Port Gigabit Switch | Networking | 1,250 | 1,790 | 16 |
| IT-PER-001 | USB Keyboard and Mouse Set | Peripherals | 450 | 690 | 30 |
| IT-PER-002 | 1080p USB Webcam | Peripherals | 850 | 1,290 | 18 |
| IT-PWR-001 | 650 VA UPS | Power Protection | 2,050 | 2,890 | 10 |

The catalog uses the existing **Product**, **Category**, **Sale Price**, **Purchase Price**, and stock tracking fields. The item code is in **Description**. The demo items have no preset tax. For a classroom tax exercise, create a test rate in **Settings → Taxes** and assign it to the relevant items or document lines.

**Current workflow.** Sales and purchasing staff encode invoices and bills in Libre Accounting. The app uses saved contacts, item prices, taxes, and recorded stock movements. Accountants record or match payments and review reports. External inventory and procurement API integration belongs to the TO-BE design.

**Strengths.** Staff can reuse saved contacts and products, calculate document totals, view recorded stock, and review accounting records within the selected company. Company assignments and roles govern access.

## Part 2 — AS-IS business processes

| Process and responsible staff | Sequence in Libre Accounting | Output |
| --- | --- | --- |
| Customer and sales entry — Sales | Add or select a customer in **Sales → Customers**. Open **Sales → Invoices** and create an invoice. Select the customer and IT equipment, enter quantity, then verify price, tax, discount, and due date. Save as a draft and mark as sent when issued. | Customer record and sales invoice |
| Item and stock maintenance — Sales or Purchasing | Open **Items**. Search for the product, check the item code in **Description**, then verify category, prices, and stock. Add or edit the product when required. For tracked products, review stock movements or enter an adjustment after a physical count. | Updated catalog or stock movement |
| Vendor and purchase entry — Purchasing | Add or select a supplier in **Purchases → Vendors**. Open **Purchases → Bills**, add a bill, and enter the products, quantities, purchase prices, and due date. Review the vendor document and mark the bill as received when appropriate. | Vendor record and purchase bill |
| Invoice and payment management — Accounting | Open **Sales → Invoices**. Search by invoice number or use the available filters. Review the amount due and compare the payment with supporting records. Record the payment on the invoice or match the bank transaction through the banking workflow. | Updated outstanding balance and payment record |
| User management — Administrator | The new user selects **Create account** on the login page. The administrator opens **Users** from the profile menu, selects the new account, assigns the company and appropriate role, then enables the account. | Enabled account with assigned access |
| Company configuration — Administrator | Switch to the demo company. Open **Settings → Company** for business details, **Settings → Localisation** for date and number formats, **Settings → Currencies** and **Defaults** for currency, and **Settings → Invoice** for invoice numbering. Verify each setting before saving. | Company preferences and document numbering |
| Reporting — Accounting or Manager | Open **Dashboard** for a summary, then use **Reports** to review Profit and Loss or other reports for the selected period. Compare figures against invoices, bills, and payments. | Reviewed financial summary |

### Walkthrough scenario

Create the fictional customer **Cavite IT Training Center** and prepare a draft invoice for **2 × 24-inch IPS Monitor** at ₱5,990 each and **1 × 8-Port Gigabit Switch** at ₱1,790. The subtotal is **₱13,770** before discounts or tax. Review the invoice number, due date, quantities, and totals. For the purchasing exercise, create a bill from the fictional supplier **Cavite Tech Supply** for **5 × 1 TB NVMe SSD** at ₱2,600 each, for a subtotal of **₱13,000**. Use the item records and their stock movement history to explain how recorded activity affects the local inventory count.

Capture the company and Items list, draft invoice, draft bill, and report for the walkthrough. Label draft documents as draft in the process model. Use fictional contact details.

## Part 3 — Pain point identification

| ID | Area | Pain point and impact | Current mitigation |
| --- | --- | --- | --- |
| P1 | Sales | Staff select customers and quantities manually. A wrong selection can result in incorrect billing. | Review the selected customer, line items, and totals before issuing the invoice. |
| P2 | Items and stock | Staff maintain catalog entries, item codes, and stock adjustments in Libre Accounting. Separate records can drift from physical counts. | Review item history and compare counts and prices against source records. |
| P3 | Invoices and payments | Staff verify whether payments correspond to open invoices. Unmatched payments can delay collections or cause duplicate recording. | Review outstanding balances and bank references before recording or matching a payment. |
| P4 | Users | Company and role assignments require an administrator to review each signup. Incorrect assignments can expose company data. | Check the company and role before enabling an account. |
| P5 | Settings | Wrong currency, tax, or numbering settings can affect newly created documents. | Check the selected company and review a draft invoice after configuration changes. |
| P6 | Dashboard and reporting | Missing or incorrectly recorded documents can make summaries misleading. | Reconcile source documents and inspect the report period and underlying transactions. |
| P7 | Purchases | Staff encode vendor bills from source documents. Duplicate bills or quantity errors can distort purchase balances and stock. | Cross-check the supplier reference, quantities, and totals before accepting the bill. |

## Part 4 — GAP analysis

| Area | AS-IS | TO-BE | Gap and risk |
| --- | --- | --- | --- |
| Sales entry (P1) | Staff choose saved customers and products, then review the transaction. | Show available stock from the inventory system during invoice preparation. | The local count and external availability can differ, leading to overselling. |
| Item and stock management (P2) | Libre Accounting maintains a local catalog and stock ledger. Item codes are stored in descriptions. | Use the inventory system as the source of truth for product codes and availability. Map its stable SKU to the Libre Accounting item ID and log sync failures. | A durable mapping and sync contract are needed to prevent duplicates and quantity drift. |
| Payments (P3) | Accounting staff review invoice balances and record or match payments. | Match payments by reference and amount, then send ambiguous matches for review. | Similar payments or missing references can delay posting or create a wrong match. |
| User access (P4) | The administrator reviews signups and assigns roles and company access. | Define role assignments for staff and use separate scoped credentials for integrations. | Sharing staff credentials would complicate access auditing and revocation. |
| Configuration (P5) | The administrator sets company-level preferences in the application. | Maintain an approved configuration checklist and review a sample document after changes. | Changes can affect accounting documents if they go unchecked. |
| Reporting (P6) | Reports depend on transactions recorded in Libre Accounting. | Review sync exceptions and reconcile reports against inventory and accounting records. | Missing source records can produce inaccurate totals. |
| Purchases (P7) | Staff record vendor bills from supplier documents. | Link accepted purchasing records to the relevant accounting bill using an external reference. | A single reference and duplicate check are needed to prevent recurring entries during retries. |

The first integration exercise is **inventory product catalog → Libre Accounting Items**. Propose the SKU-to-item-ID mapping and a repeatable import for the eight demo items. Keep purchase bills and sales invoices in Libre Accounting during that exercise. Decide who owns stock changes before adding any synchronization of quantities.
