# 📊 School Finance Management System (ERP)

A **Laravel-based School Finance Management System** designed to manage and track all financial activities of a school including income, expenses, and payroll in an organized and efficient way.

---

## 🚀 Features

- 📊 Dashboard with financial overview (Income, Expense, Payroll, Net Profit)
- 💰 Income Management (Add / View / Edit / Delete)
- 💸 Expense Management (CRUD operations)
- 👨‍🏫 Payroll Management for employees
- 🗄️ MySQL Database integration and template Integartion
- 📡 API testing support using Postman
- 🔐 Authentication system 

---

## 🛠️ Tech Stack

- Laravel (PHP Framework)
- MySQL Database
- HTML, CSS, Bootstrap
- JavaScript
- Postman (API Testing)

---

## 📂 Project Structure

- app/Http/Controllers → Business logic  
- app/Models → Database models  
- resources/views → Frontend (Blade templates)  
- routes/ → Web & API routes  
- database/migrations → Database schema  

---

## ⚙️ Installation & Setup

### 1. Clone the repository
git clone https://github.com/amisha-webdev/school_finance.git

---

### 2. Go to project folder
cd school_finance

---

### 3. Install dependencies
composer install  
npm install  

---

### 4. Create .env file
cp .env.example .env

---

### 5. Generate app key
php artisan key:generate

---

### 6. Configure database in .env
DB_DATABASE=your_database_name  
DB_USERNAME=root  
DB_PASSWORD=

---

### 7. Run migrations
php artisan migrate

---

### 8. Start server
php artisan serve
npm install
npm run dev

---

## 📡 API Testing (Postman)

- Import Postman collection from school-api.postman_collection.json
- Test all CRUD APIs for Income, Expense, Payroll modules

---

## 👨‍💻 Author

Developed by: Amisha Gupta
