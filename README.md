# Pos_Final  
**A simple PHP‑based Point‑of‑Sale (POS) system for retail and sales management.**  

---  

## Overview  
Pos_Final is a lightweight, web‑based POS application written in PHP. It provides separate interfaces for administrators and cashiers, allowing you to manage products, categories, users, and orders, as well as process sales transactions. The repository includes the source code, a sample MySQL dump, and documentation to get you up and running quickly.

---  

## Features  

| Admin Panel | Cashier Panel |
|-------------|---------------|
| Secure login (`admin_login.php`) | Secure login (`cashier_home.php`) |
| Add / edit / delete **categories** | Browse product catalog |
| Add / edit / delete **products** (with image upload) | Add items to cart (`cart.php`) |
| Manage **users** (add, edit, delete) | Checkout & generate PDF receipt (`checkout.php`) |
| View **order history** (`view_order.php`) | View current cart and totals |
| Simple navigation (`admin_navbar.php`) | Simple navigation (`cashier_home.php`) |
| Configuration file (`admin/config.php`) | Configuration file (`cashier/config.php`) |
| Export / import database (`pos_db.sql`) |  |

*All pages are built with plain PHP and minimal external dependencies, making the system easy to host on any standard LAMP stack.*

---  

## Tech Stack  

| Layer | Technology |
|-------|------------|
| Backend | PHP 7.4+ |
| Database | MySQL / MariaDB |
| Front‑end | HTML5, CSS3 (Bootstrap optional) |
| PDF Generation | FPDF library (`cashier/fpdf/`) |
| Version Control | Git |

---  

## Installation  

1. **Clone the repository**  
   ```bash
   git clone https://github.com/yourusername/Pos_Final.git
   cd Pos_Final
   ```

2. **Set up the database**  
   - Create a new MySQL database (e.g., `pos_db`).  
   - Import the provided schema and sample data:  
     ```bash
     mysql -u root -p pos_db < Database/pos_db.sql
     ```

3. **Configure the application**  
   - Open `admin/config.php` and `cashier/config.php`.  
   - Update the following constants with your environment values:  
     ```php
     define('DB_HOST', 'YOUR_DB_HOST');
     define('DB_USER', 'YOUR_DB_USER');
     define('DB_PASS', 'YOUR_DB_PASSWORD');
     define('DB_NAME', 'pos_db');
     ```
   - Save the files.

4. **Set up the web server**  
   - Place the project folder inside your web root (e.g., `/var/www/html/Pos_Final`).  
   - Ensure the `admin/product_images/` directory is writable for image uploads.  
   - (Optional) Enable URL rewriting if you prefer clean URLs.

5. **Install Composer dependencies (optional)**  
   The only Composer package used is the FPDF library. If you wish to manage it via Composer:  
   ```bash
   cd cashier/fpdf
   composer install
   ```

6. **Start the server**  
   - For a quick test, you can use PHP’s built‑in server:  
     ```bash
     php -S localhost:8000 -t .
     ```
   - Navigate to `http://localhost:8000/admin/admin_login.php` to access the admin panel.

---  

## Usage  

### Admin Workflow  

1. **Login** – Open `admin/admin_login.php` and sign in with the default credentials (admin / admin).  
2. **Add Categories** – `admin/add_category.php` →