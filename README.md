# 🛒 Shopping Project (E-Commerce Website)

## 📌 Overview  
Shopping Project is a full-stack e-commerce web application built using Laravel. It provides a seamless online shopping experience where users can explore products, add them to cart, and place orders, while admins can manage products and system data efficiently.

---

## 🚀 Features  

### 👤 User Side
- User Registration & Login  
- Browse Products  
- View Product Details  
- Add to Cart  
- Checkout System  
- Responsive Design  

### 🔐 Admin Side
- Admin Authentication  
- Add / Edit / Delete Products  
- Manage Orders  
- Dashboard Control  

---

## 🛠️ Technologies Used  

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP (Laravel Framework)  
- **Database:** MySQL  
- **Tools:** VS Code, Laragon, GitHub  

---

## 📂 Project Structure  
shopping_Project/
│── app/
│── routes/
│── resources/
│── public/
│── database/
│── .env
│── artisan

## ⚙️ Installation & Setup  

### 🔹 Step 1: Clone Repository  
```bash
git clone https://github.com/KazmaBatool/Shopping_Project.git
🔹 Step 2: Navigate to Project Folder
cd Shopping_Project
🔹 Step 3: Install Dependencies
composer install
🔹 Step 4: Environment Setup
cp .env.example .env
php artisan key:generate
🔹 Step 5: Database Configuration

Create a database in phpMyAdmin and update .env file:

DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
🔹 Step 6: Run Migrations
php artisan migrate
🔹 Step 7: Run the Application
php artisan serve

👉 Open in browser:
http://127.0.0.1:8000

🎥 Project Demo

Watch the complete working demo here:
(https://drive.google.com/file/d/1L9tA60ckGylhcfBbhG1fz-lzfTJ7hH38/view?usp=drive_link)

🔮 Future Improvements
Online Payment Integration (Stripe / JazzCash)
Order Tracking System
Product Reviews & Ratings
AI-based Recommendations
👩‍💻 Author

Kazma Batool
GitHub: https://github.com/KazmaBatool
