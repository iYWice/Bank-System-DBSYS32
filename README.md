# 🏦 Bank Management System (Laravel + Oracle)

A web-based **Bank Management System** built using **Laravel Framework** and **Oracle Database 11g Express Edition**.  
This system manages customers, banks, loans, and transactions while demonstrating proper database design, CRUD operations, and financial logic.

---

## 📌 Features

### ✅ Customer Management
- Create, view, edit, and delete customers
- Track customer balances
- View customer profile with loans and transaction history

### ✅ Bank Management
- Maintain bank balance
- Track total loans and total interest earned

### ✅ Loan Management
- Create loans with interest rate
- Automatic loan total calculation
- Approve loans
- Loan payment handling
- Prevent deletion when dependent records exist

### ✅ Transaction Management
- Deposit
- Withdraw
- Loan payment
- Full transaction history
- Linked to customers and loans

### ✅ Dashboard
- Total customers
- Total loans
- Total transactions
- Bank balance summary
- Recent transactions
- Customer-based transaction history
- Charts:
  - Transactions by type
  - Loan status distribution
  - Amount by transaction type
  - Top customers by loan amount

---

## 🧱 System Architecture

- **Backend**: Laravel (MVC Architecture)
- **Database**: Oracle Database 11g XE
- **Frontend**: Blade Templates, Bootstrap 5
- **Charts**: Chart.js
- **Database Driver**: OCI8 (Yajra Laravel OCI8)

---

## 🗄️ Database Information

- **Database**: Oracle Database 11g Express Edition
- **Schema**: `HR`
- **Connection String**:
