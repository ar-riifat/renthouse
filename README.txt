ENTERPRISE V4.1 PRODUCTION READY (PHP + MySQL, cPanel-friendly)

✅ Upgrades in V4.1:
- CSRF protection for POST forms
- Prepared statements on core CRUD (tenant/property/unit/payment)
- Edit/Delete for: Tenants, Properties, Units
- Invoice PDF download: invoice/pdf.php (no external library)
- .htaccess: disables directory listing + adds basic security headers

RUN:
1) Import: sql/database.sql
2) Edit config/db.php credentials (host/user/pass/db_name).
3) Upload to XAMPP htdocs or cPanel public_html.
4) Open: /auth/login.php

Superadmin:
  email: superadmin@demo.com
  password: password

Company signup:
  /auth/signup.php

Invoice PDF:
  Payments -> PDF -> Download


===== V5 APP-LIKE RENT ENGINE =====
Rent Module:
  - /modules/rent/invoices.php
  - /modules/rent/generate_now.php
Tenant Profile:
  - /modules/tenant/profile.php

Cron (cPanel):
  - cron/monthly_invoice_generate.php   (Monthly on 1st)
  - cron/due_overdue_update.php         (Daily)
  - cron/rent_reminder_queue.php        (Daily)

DB:
  - Updated sql/database.sql includes rent_invoices table at the end.


===== V5.1 PAYMENT + SUBSCRIPTION (SSLCommerz) =====
New:
  - Billing UI: /modules/billing/index.php
  - SSLCommerz init: /modules/billing/pay_sslcommerz.php
  - Callbacks: /payment/sslcommerz/success.php | fail.php | cancel.php | ipn.php
  - Transactions table: payment_transactions (added in sql/database.sql)
  - Mail helper + cron sender: cron/send_pending_reminders.php

IMPORTANT:
  1) Set APP_BASE_URL in config/payment.php (your real domain).
  2) Put your SSLCommerz Store ID/Pass in config/payment.php (sandbox or live).
  3) Add cPanel Cron:
     - cron/send_pending_reminders.php (daily/hourly)


===== TENANT FORM (Bangla) =====
New:
  - modules/tenant/form.php?tenant_id=ID  (Save tenant information form + photo)
  - modules/tenant/form_print.php?tenant_id=ID (Print)
  - Family members list inside form

DB:
  - tenant_forms, tenant_family_members tables added at end of sql/database.sql
Uploads:
  - uploads/ folder used for tenant photos


===== V5.1.3 AGREEMENT PDF + KEY INFO =====
Tenant Form updates:
  - Agreement PDF upload saved in uploads/agreements/
  - Added fields: house_rent_amount (বাসার ধরা/মাসিক ভাড়া), gate_key_count (গেটের চাবি কয়টা)
DB:
  - tenant_forms columns added: agreement_pdf_path, house_rent_amount, gate_key_count
  - If your DB already existed, run the ALTER statements written at bottom of sql/database.sql
