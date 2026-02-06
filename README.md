# FOUR SQUARE® THREADS - Enterprise Inventory System
**Bombay Thread Works | Digital Transformation Project v1.0**

A custom-built, industrial-grade ERP system designed specifically for the unique 13-stage manufacturing workflow of Bombay Thread Works. This system transitions factory operations from manual tracking to a real-time, digital-first environment.

## 🚀 Core Features

### 🏢 13-Stage Manufacturing Ledger
* **End-to-End Tracking**: Full visibility from `Raw Storage` through `Dyeing` and `Oven` to `Packaging`.
* **Atomic Transactions**: Integrated database transactions ensuring "Double-Entry" integrity between departments.
* **Unit Conversion Engine**: Automated "Roll-to-Cone" logic (2/60 @ 15x, 3/68 @ 142.5x) to eliminate manual calculation errors.

### 📊 Live Operations Dashboard
* **WIP vs. FG Separation**: Real-time totals for Work-In-Progress (Rolls) and Finished Goods (Cones).
* **Smart Filtering**: Integrated thread-type toggles (2/60 & 3/68) within the "Thread & Shade" sticky header for instant data segmentation.
* **Audit Transparency**: Live system logs tracking every entry, modification, and deletion.

### 🚚 Dispatch & Dealer Management
* **Inventory Guard**: Prevents "Ghost Dispatches" by validating stock availability at the point of sale.
* **Encrypted Dispatch History**: Secure, tokenized access to order archives to prevent data leaks.
* **Professional Packing Lists**: 3-column, dealer-ready PDF generation with automated unit parsing.

## 🛠 Tech Stack
* **Framework**: Laravel 10+
* **Frontend**: Livewire 3 (Reactive Interface), Tailwind CSS, Alpine.js
* **Database**: MySQL with relational integrity and row-locking

## ⚙️ Deployment & Installation
1. Clone the repository: `git clone [repository-url]`
2. Install dependencies: `composer install && npm install`
3. Configure environment: Copy `.env.example` to `.env` and set `APP_KEY` and `DB_DATABASE`.
4. Run migrations: `php artisan migrate`
5. Start the server: Use the provided `Start_Inventory.bat` for one-click startup.

## 🔒 Security & Data Integrity
* **SQL Injection Protection**: Parameterized queries for all dashboard filters.
* **Cascade Protection**: Logic-based guards preventing the deletion of customers or shades with existing ledger history.
* **Transactional Reversals**: Intelligent "Chain-Reaction" delete logic to maintain balanced stock counts.

---
*Developed by Suchit Jagiasi*
