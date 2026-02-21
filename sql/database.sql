CREATE DATABASE IF NOT EXISTS enterprise_v4_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE enterprise_v4_saas;

CREATE TABLE companies(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  status ENUM('active','suspended') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE plans(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  price_bdt DECIMAL(10,2) DEFAULT 0,
  limit_properties INT DEFAULT 10,
  limit_units INT DEFAULT 100,
  limit_users INT DEFAULT 5,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subscriptions(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  plan_id INT NOT NULL,
  status ENUM('trial','active','past_due','canceled','expired') DEFAULT 'trial',
  trial_ends_at DATE NULL,
  current_period_ends_at DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(plan_id) REFERENCES plans(id) ON DELETE RESTRICT
);

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin','admin','manager','staff') DEFAULT 'staff',
  status ENUM('active','disabled') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE SET NULL
);

CREATE TABLE properties(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE units(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  property_id INT NOT NULL,
  unit_no VARCHAR(60) NOT NULL,
  rent DECIMAL(10,2) DEFAULT 0,
  status ENUM('vacant','occupied') DEFAULT 'vacant',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(property_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE tenants(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  email VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE leases(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_id INT NOT NULL,
  unit_id INT NOT NULL,
  start_date DATE NOT NULL,
  status ENUM('active','ended') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(tenant_id), INDEX(unit_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
  FOREIGN KEY(unit_id) REFERENCES units(id) ON DELETE CASCADE
);

CREATE TABLE payments(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method VARCHAR(40) DEFAULT 'cash',
  status ENUM('pending','success','failed') DEFAULT 'success',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(tenant_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

CREATE TABLE invoices(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  payment_id INT NOT NULL,
  invoice_no VARCHAR(60) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(payment_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(payment_id) REFERENCES payments(id) ON DELETE CASCADE
);

CREATE TABLE reminders(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_id INT NOT NULL,
  type VARCHAR(60) NOT NULL,
  reminder_date DATE NOT NULL,
  status ENUM('pending','sent') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(tenant_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

CREATE TABLE api_tokens(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(80) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id),
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO plans(name,price_bdt,limit_properties,limit_units,limit_users) VALUES
('Starter',499.00,5,30,3),
('Business',999.00,20,200,10),
('Enterprise',1999.00,999,9999,50);

INSERT INTO users(company_id,email,password,role,status) VALUES
(NULL,'superadmin@demo.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','superadmin','active');


-- RENT INVOICES (Monthly auto generated)
CREATE TABLE rent_invoices(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_id INT NOT NULL,
  month TINYINT NOT NULL,
  year SMALLINT NOT NULL,
  rent_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  due_date DATE NOT NULL,
  status ENUM('unpaid','paid','overdue') DEFAULT 'unpaid',
  paid_payment_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_company_tenant_month (company_id, tenant_id, month, year),
  INDEX(company_id), INDEX(tenant_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);


-- PAYMENT TRANSACTIONS (SSLCommerz)
CREATE TABLE payment_transactions(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  user_id INT NOT NULL,
  plan_id INT NOT NULL,
  tran_id VARCHAR(64) NOT NULL UNIQUE,
  amount DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'BDT',
  gateway VARCHAR(30) DEFAULT 'sslcommerz',
  status ENUM('initiated','pending','success','failed','canceled') DEFAULT 'initiated',
  val_id VARCHAR(128) NULL,
  card_type VARCHAR(40) NULL,
  store_amount DECIMAL(10,2) NULL,
  bank_tran_id VARCHAR(64) NULL,
  verify_sign VARCHAR(255) NULL,
  verify_key VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(company_id), INDEX(user_id), INDEX(plan_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY(plan_id) REFERENCES plans(id) ON DELETE RESTRICT
);


-- TENANT INFORMATION FORM (Bangla Form / KYC)
CREATE TABLE tenant_forms(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_id INT NOT NULL,
  photo_path VARCHAR(255) NULL,

        agreement_pdf_path VARCHAR(255) NULL,
      house_rent_amount DECIMAL(10,2) NULL,
      gate_key_count INT NULL,
father_name VARCHAR(120) NULL,
  mother_name VARCHAR(120) NULL,
  dob DATE NULL,
  marital_status VARCHAR(30) NULL,
  spouse_name VARCHAR(120) NULL,

  religion VARCHAR(60) NULL,
  occupation VARCHAR(120) NULL,
  education VARCHAR(120) NULL,

  nid_no VARCHAR(60) NULL,
  passport_no VARCHAR(60) NULL,
  driving_license_no VARCHAR(60) NULL,
  mobile VARCHAR(30) NULL,

  present_address TEXT NULL,
  permanent_address TEXT NULL,
  village VARCHAR(120) NULL,
  post_office VARCHAR(120) NULL,
  police_station VARCHAR(120) NULL,
  district VARCHAR(120) NULL,

  current_flat_no VARCHAR(60) NULL,
  move_in_date DATE NULL,
  previous_address TEXT NULL,

  employer_name VARCHAR(180) NULL,
  employer_address TEXT NULL,
  emergency_name VARCHAR(120) NULL,
  emergency_relation VARCHAR(60) NULL,
  emergency_mobile VARCHAR(30) NULL,
  emergency_address TEXT NULL,

  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

  UNIQUE KEY uniq_company_tenant_form (company_id, tenant_id),
  INDEX(company_id), INDEX(tenant_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

CREATE TABLE tenant_family_members(
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  tenant_form_id INT NOT NULL,
  member_name VARCHAR(120) NOT NULL,
  dob DATE NULL,
  relation VARCHAR(60) NULL,
  occupation VARCHAR(120) NULL,
  mobile VARCHAR(30) NULL,
  nid_birth_no VARCHAR(80) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  INDEX(company_id), INDEX(tenant_form_id),
  FOREIGN KEY(company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY(tenant_form_id) REFERENCES tenant_forms(id) ON DELETE CASCADE
);


-- V5.1.3 ADDONS (If DB already imported earlier, run these ALTERs manually once)
-- ALTER TABLE tenant_forms ADD COLUMN agreement_pdf_path VARCHAR(255) NULL AFTER photo_path;
-- ALTER TABLE tenant_forms ADD COLUMN house_rent_amount DECIMAL(10,2) NULL AFTER agreement_pdf_path;
-- ALTER TABLE tenant_forms ADD COLUMN gate_key_count INT NULL AFTER house_rent_amount;
