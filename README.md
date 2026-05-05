# 🚀 Cooperative Societies Fund Management System
A full-featured **Laravel-based financial management system** designed to digitize and streamline operations for cooperative societies (সমিতি) in Bangladesh.

This system provides secure access for members to view their financial data and a powerful admin panel for complete transaction and report management.

---

## 📌 Project Overview

The **CSFMS** is built to solve real-world problems faced by cooperative societies, such as:

* Manual record keeping
* Lack of transparency
* Difficulty in generating reports
* Limited access for members

This application automates these processes and ensures **accuracy, security, and efficiency**.

---

## ✨ Key Features

### 👤 Member Panel

* Secure registration & login system -> Admin Only
* View personal transaction history
* Download monthly & yearly financial statements

---

### 🛠️ Admin Panel

* Interactive dashboard with financial summary
* Add, update, and delete transactions
* Full control over member data
* Advanced search and filtering system
* Generate downloadable PDF reports
* Export financial data to Excel

---

### 🔐 Authentication & Security

* Laravel Jetstream authentication
* Password reset functionality
* Secure route protection

---

## 🧰 Tech Stack

| Technology        | Description                           |
| ----------------- | ------------------------------------- |
| Laravel           | PHP framework for backend development |
| Laravel Jetstream | Authentication scaffolding            |
| Livewire          | Dynamic frontend without heavy JS     |
| MySQL             | Database management                   |
| Tailwind CSS      | UI styling                            |
| PHP               | Core programming language             |

---

## ⚙️ Installation Guide

Follow these steps to run the project locally:

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/skupie/radiant-association-system.git
cd CSFMS
```

---

### 2️⃣ Install Dependencies

```bash
composer install
npm install
npm run dev
```

---

### 3️⃣ Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

---

### 4️⃣ Configure Database

Update your `.env` file:

```env
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

---

### 5️⃣ Run Migrations

```bash
php artisan migrate
```

---

### 6️⃣ Start Development Server

```bash
php artisan serve
```

Visit:

```
http://127.0.0.1:8000
```

---


## 📂 Project Structure

```
app/
├── Models/
├── Http/
│   ├── Controllers/
│   └── Middleware/
resources/
├── views/
routes/
├── web.php
database/
├── migrations/
```

---

## 🔄 Core Functionalities

* Member authentication and dashboard
* Transaction management system
* Financial reporting (PDF & Excel)
* Admin control panel
* Notification system

---

## 📈 Future Improvements

* Role-based access control (RBAC)
* REST API integration
* Mobile-friendly UI improvements
* Advanced analytics dashboard
* Multi-language support

---

## 🎯 Use Case

This system is ideal for:

* Cooperative societies (সমিতি)
* Small financial organizations
* Community savings groups

---

## 👨‍💻 Author

**MD Yasin Ahmed Shuvo**
💼 Credentialing Analyst | 💻 Laravel Developer

---

## 📬 Contact

* GitHub: https://github.com/skupie

---

## 📜 License

This project is open-source and available under the **MIT License**.

---

## ⭐ Support

If you found this project useful:

* ⭐ Star this repository
* 🍴 Fork it
* 📢 Share it

---
