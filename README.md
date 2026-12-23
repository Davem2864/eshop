[![github-follow](https://img.shields.io/github/followers/Davem2864?label=Follow&logoColor=purple&style=social)](https://github.com/Davem2864)
[![GitHub stars](https://img.shields.io/github/stars/Davem2864/eshop.svg?style=social)](https://github.com/Davem2864/eshop/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/Davem2864/eshop.svg)](https://github.com/Davem2864/eshop/network)
[![license](https://img.shields.io/badge/License-MIT-brightgreen.svg)](https://choosealicense.com/licenses/mit/)

# 🚀 Eshop - Complete E-commerce Website in Laravel 10

A full-fledged **eCommerce solution** built on **Laravel 10**, featuring a modern UI, powerful admin panel, seamless payment integration, and a user-friendly shopping experience.

## 📋 Requirements

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- Laravel 10.x

## 🌟 Features

### 🔹 **Frontend**

- ⚡ **Progressive Web App (PWA) support**
- 🎨 **Modern & responsive design**
- 🛒 **Shopping cart, wishlist, and order tracking**
- 🔎 **SEO-friendly URLs & metadata**
- 💳 **Integrated PayPal payment gateway**
- 📢 **Social login (Google, Facebook, Github)**
- 💬 **Multi-level comments & reviews**

### 🔹 **Admin Dashboard**

- 🎛️ **Role management**
- 📊 **Advanced analytics & reporting**
- 🛍️ **Product & order management**
- 🔔 **Real-time notifications & messaging**
- 🏷️ **Coupon & discount system**
- 📰 **Blog & category management**
- 📸 **Media & banner manager**

### 🔹 **User Dashboard**

- 📦 **Order history & tracking**
- 💬 **Review & comment system**
- 🔧 **Profile customization**

---

## 🛠️ Installation Guide

### 🔹 **Step 1: Clone the Repository**

```sh
git clone [https://github.com/Davem2864/eshop.git](https://github.com/Davem2864/eshop.git)
cd eshop

🔹 Step 2: Install Dependencies
composer install
npm install

🔹 Step 3: Environment Setup
cp .env.example .env
php artisan key:generate

Update .env with your database credentials, PayPal settings, and social login configurations.
🔹 Step 4: Database Configuration
php artisan migrate --seed

Note: The seeder will create the admin user. Alternatively, you can import database/e-shop.sql manually.
🔹 Step 5: Setup Storage
php artisan storage:link

🔹 Step 6: Run the Application
php artisan serve

🔗 Open http://localhost:8000
Admin Login Credentials:
📧 Email: admin@gmail.com
🔑 Password: 1111
📷 Screenshots
Admin Panel
Product Management
User Dashboard
📩 Contact
💼 Found a bug or want to collaborate? Feel free to reach out on GitHub: Davem2864
🤝 Contributing
Contributions are welcome! Please feel free to submit a Pull Request.
 * Fork the repository (https://github.com/Davem2864/eshop)
 * Create your feature branch (git checkout -b feature/AmazingFeature)
 * Commit your changes (git commit -m 'Add some AmazingFeature')
 * Push to the branch (git push origin feature/AmazingFeature)
 * Open a Pull Request
📜 License
🔹 This project is MIT Licensed – Feel free to use & modify!
⭐ If you find this project helpful, don't forget to star it! ⭐
