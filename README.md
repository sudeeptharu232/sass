# Multi-Tenant SaaS Feature  

---

## Features Implemented

- **Tenant Isolation** using a **Global Scope**
  - `Project` and `Task` models are automatically filtered by the logged-in user's `company_id`.
  - Developers cannot accidentally query data from other tenants.
- **Tenant Context Middleware**
  - Stores the current authenticated user's `company_id` for global access.
- **Models**
  - `Company` – Represents a tenant.
  - `User` – Belongs to a company (`company_id` foreign key).
  - `Project` – Tenant-aware model with `TenantScope`.
- **Testing**
  - Pest feature tests confirm that users from one company **cannot see** projects from other companies.

---

## Database Structure

### companies table

id          BIGINT
name        VARCHAR
created_at  TIMESTAMP
updated_at  TIMESTAMP

### users table

id          BIGINT
company_id  BIGINT 
name        VARCHAR
email       VARCHAR (unique)
password    VARCHAR
created_at  TIMESTAMP
updated_at  TIMESTAMP


### projects table

id          BIGINT
company_id  BIGINT 
name        VARCHAR
created_at  TIMESTAMP
updated_at  TIMESTAMP

---

## ⚙ Installation

1. Clone the repository:

```bash
git clone https://github.com/sudeeptharu232/sass.git
