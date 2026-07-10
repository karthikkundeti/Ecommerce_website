# 🛒 E-Commerce Website

A full-stack PHP e-commerce web application with a user-facing storefront and an admin dashboard for managing products and users.

---

## 🎥 Demo Video

[![Watch Demo](https://img.shields.io/badge/Watch-Demo%20Video-red?style=for-the-badge&logo=google-drive)](https://drive.google.com/file/d/1wudCHV0aKfqK2Nx0JRq054WQjRIZepwK/view?usp=sharing)

> 📽️ Click the badge above to watch the full project demo on Google Drive.

---

## 🌐 Live Preview

> Run locally using XAMPP:
> - User Side: `http://localhost/ecommerce/`
> - Admin Side: `http://localhost/ecommerce/admin/login.php`

---

## 📸 Features

### 👤 User Side
- User Registration & Login
- Browse all products
- Add products to cart
- Update cart quantity
- Remove items from cart
- Logout

### 🔐 Admin Side
- Secure Admin Login
- Dashboard with stats (Products, Users, Orders, Revenue)
- Add / Edit / Delete Products
- Manage Users
- Upload product images

---

## 🗂️ Project Structure

```
ecommerce/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── add_product.php
│   ├── edit_product.php
│   ├── delete_product.php
│   ├── manage_products.php
│   ├── manage_users.php
│   └── logout.php
├── css/
│   └── style.css
├── images/
│   └── (product images)
├── includes/
│   └── db.php
├── pages/
│   ├── register.php
│   ├── login.php
│   ├── cart.php
│   └── logout.php
├── index.php
└── README.md
```

---

## 🛠️ Tech Stack

| Technology | Usage |
|------------|-------|
| PHP | Backend logic |
| MySQL | Database |
| HTML/CSS | Frontend |
| PDO | Database connection |
| XAMPP | Local server |

---

## ⚙️ Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed
- PHP 7.4+
- MySQL

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/karthikkundeti/Ecommerce_website.git
   ```

2. **Move to XAMPP directory**
   ```
   C:\xampp\htdocs\ecommerce
   ```

3. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL**

4. **Create the database**
   - Go to `http://localhost/phpmyadmin`
   - Create a database named `ecommerce`
   - Run the SQL below

5. **Configure DB connection**
   - Open `includes/db.php`
   - Update credentials if needed (default: root / no password)

---

## 🗄️ Database Schema

```sql
CREATE DATABASE ecommerce;

USE ecommerce;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

---

## 👑 Create Admin User

Run this in phpMyAdmin after registering:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your_email@example.com';
```

Or insert directly:

```sql
INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
```
> Default password for above hash: `password`

---

## 🔗 Pages & Routes

| Page | URL |
|------|-----|
| Home / Products | `http://localhost/ecommerce/` |
| User Register | `http://localhost/ecommerce/pages/register.php` |
| User Login | `http://localhost/ecommerce/pages/login.php` |
| Cart | `http://localhost/ecommerce/pages/cart.php` |
| Admin Login | `http://localhost/ecommerce/admin/login.php` |
| Admin Dashboard | `http://localhost/ecommerce/admin/dashboard.php` |
| Manage Products | `http://localhost/ecommerce/admin/manage_products.php` |
| Manage Users | `http://localhost/ecommerce/admin/manage_users.php` |

---

## 🔒 Security Features

- Passwords hashed using `password_hash()` / `password_verify()`
- PDO prepared statements to prevent SQL injection
- Session-based authentication for both users and admins
- `htmlspecialchars()` used to prevent XSS attacks

---

## 📦 GitHub Repository

🔗 [https://github.com/karthikkundeti/Ecommerce_website](https://github.com/karthikkundeti/Ecommerce_website)

---

## 👨‍💻 Author

**Karthik Kundeti**  
GitHub: [@karthikkundeti](https://github.com/karthikkundeti)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
