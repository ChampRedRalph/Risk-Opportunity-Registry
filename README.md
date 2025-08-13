# Risk & Opportunity Registry (Mock)

A lightweight, **public-safe** mock of an ISO-style risk & opportunity registry built with **PHP + MySQL**.
It matches the style of your other mock repos: login, Bootstrap UI, and clean CRUD — all on **dummy data**.

## ✨ Features
- Login (demo account)
- List, add, edit, delete registry entries
- Filter by type and search by title/owner/status
- Impact & Likelihood (1–5) with auto **Score = Impact × Likelihood**

## 🔑 Demo Login
- **Username:** `manager`
- **Password:** `manager123`

## 🧱 Tech
- PHP (procedural), MySQL/MariaDB
- Bootstrap 5 (via CDN)

## ⚙️ Setup
1. Copy the folder to your web root (e.g., `htdocs/risk-opportunity-registry-mock`).
2. Import `database.sql` into MySQL (creates `risk_registry_mock`).
3. Adjust DB creds in `db.php` if needed (defaults: root / empty password).
4. Visit `http://localhost/risk-opportunity-registry-mock/login.php` and log in.

## 📂 Database
- Database: `risk_registry_mock`
- Table: `users`, `registry`

## ✅ Notes
- Plaintext passwords for demo only — **not for production**.
- All data here is mock-only and safe for public sharing.
