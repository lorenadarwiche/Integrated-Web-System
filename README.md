# Integrated Web System

## 📋 Project Overview
The Integrated Web System is a comprehensive full-stack web application built using **MySQL**, **PHP**, **CSS**, and **HTML**. This system features:

- **User Authentication System** - Secure login and registration with password hashing
- **Content Management System (CMS)** - Edit and manage dynamic content
- **Shopping Cart** - Add products, manage quantities, and checkout
- **Personal Portfolio Pages** - Resume, university info, and calculator tool
- **Auto-Redirect Feature** - Automatically redirects to localhost when opened via file system

---

# 🚀 Complete Setup Guide

## Prerequisites
- A computer running **Windows**, **macOS**, or **Linux**
- At least **500 MB** of free disk space
- A modern web browser (Chrome, Firefox, Safari, or Edge)

---

## Step 1: Download & Install XAMPP

### What is XAMPP?
XAMPP is a free, open-source web server package that includes Apache (web server), MySQL (database), and PHP - everything you need to run this project locally.

### Installation Steps:

1. **Download XAMPP:**
   - Visit: [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Download the version for your operating system:
     - **Windows:** xampp-windows-x64-installer.exe
     - **macOS:** xampp-osx-installer.dmg
     - **Linux:** xampp-linux-x64-installer.run

2. **Install XAMPP:**
   - **Windows:** Run the installer and follow the prompts. Install to `C:\xampp`
   - **macOS:** Open the .dmg file and drag XAMPP to Applications
   - **Linux:** Make the installer executable and run it
     ```bash
     chmod +x xampp-linux-x64-installer.run
     sudo ./xampp-linux-x64-installer.run
     ```

3. **Start XAMPP:**
   - **Windows/macOS:** Open "XAMPP Control Panel"
   - **Linux:** Run `sudo /opt/lampp/manager-linux-x64.run`

4. **Start Required Services:**
   - Click **"Start"** next to **Apache**
   - Click **"Start"** next to **MySQL**
   - Both should show green "Running" status

---

## Step 2: Download Project Files

### Option A: Download ZIP (Easiest)
1. Click the green **"Code"** button on the GitHub repository
2. Select **"Download ZIP"**
3. Extract the ZIP file to get the `IntegratedWebSystem-main` folder

### Option B: Clone with Git
```bash
git clone https://github.com/yourusername/IntegratedWebSystem-main.git
```

---

## Step 3: Place Files in XAMPP Directory

### Move the Project Folder:

**Windows:**
1. Navigate to `C:\xampp\htdocs\`
2. Copy the `IntegratedWebSystem-main` folder here
3. Final path: `C:\xampp\htdocs\IntegratedWebSystem-main\`

**macOS:**
1. Navigate to `/Applications/XAMPP/xamppfiles/htdocs/`
2. Copy the `IntegratedWebSystem-main` folder here
3. Final path: `/Applications/XAMPP/xamppfiles/htdocs/IntegratedWebSystem-main/`

**Linux:**
1. Navigate to `/opt/lampp/htdocs/`
2. Copy the `IntegratedWebSystem-main` folder here
3. Final path: `/opt/lampp/htdocs/IntegratedWebSystem-main/`

---

## Step 4: Set Up Databases

This project requires **THREE** databases. Follow these steps carefully:

### 4.1 Access phpMyAdmin
1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. You should see the phpMyAdmin dashboard

### 4.2 Import All Three Databases

**Method 1: Using SQL Tab (Recommended)**

1. In phpMyAdmin, click the **"SQL"** tab at the top
2. Copy and paste the following SQL code:

```sql
-- Database 1: User Registration/Login
CREATE DATABASE IF NOT EXISTS registeredUsers;
USE registeredUsers;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Database 2: Shopping Cart
CREATE DATABASE IF NOT EXISTS shopping_cart;
USE shopping_cart;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    availability INT NOT NULL
);

INSERT INTO products (name, price, availability) VALUES
('Apple iPhone 15', 999.99, 10),
('Samsung Galaxy S24', 899.99, 15),
('Apple MacBook Pro', 2499.99, 5),
('Dell XPS 15', 1799.99, 8),
('Sony WH-1000XM5 Headphones', 399.99, 20),
('Apple AirPods Pro', 249.99, 25),
('Apple Watch Series 9', 429.99, 12),
('iPad Air', 599.99, 18),
('Apple Charger', 19.99, 8),
('Logitech MX Master 3', 99.99, 30);

-- Database 3: Content Management
CREATE DATABASE IF NOT EXISTS contentEdit;
USE contentEdit;

CREATE TABLE IF NOT EXISTS content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_text TEXT
);

INSERT INTO content (content_text) VALUES
('Professor Kahanda is an amazing professor!'),
('You can edit as much as you want in here!'),
('My favorite artist is Fares Karem! I love his song called Shefta and El Tanoura!');
```

3. Click **"Go"** button at the bottom
4. You should see success messages

**Method 2: Import Individual SQL Files**

Alternatively, you can import each `.sql` file separately:

1. In phpMyAdmin, click **"Import"** tab
2. Click **"Choose File"**
3. Navigate to project folder and select:
   - `registeringUser.sql`
   - `shopping_cart.sql`
   - `contentEdit.sql`
4. Click **"Go"** for each file
5. Repeat for all three files

### 4.3 Verify Database Setup

1. In phpMyAdmin left sidebar, you should now see:
   - ✅ `registeredUsers` (with `users` table)
   - ✅ `shopping_cart` (with `products` table + 10 products)
   - ✅ `contentEdit` (with `content` table + 3 entries)

---

## Step 5: Test the Application

### 5.1 Access the Main Page

**Option 1: Through Browser**
- Open your browser
- Go to: `http://localhost/IntegratedWebSystem-main/index.html`

**Option 2: Double-Click (Auto-Redirect Feature)**
- Navigate to the project folder in Finder/File Explorer
- Double-click `index.html`
- It will automatically redirect to localhost!

### 5.2 Test Login/Registration

1. Click on link **#4**: "Go to the Content Management Systems!"
2. You'll see the **Login page**
3. Click **"Register"** link
4. Create a test account:
   - Username: `testuser`
   - Password: `password123`
5. Click **"Register"**
6. You'll be redirected to login with a success message
7. Login with your credentials
8. You should see the **Dashboard** with:
   - Content editing section
   - Product list with 10 items
   - Shopping cart
   - Checkout option

### 5.3 Test Shopping Cart

1. On the dashboard, scroll to **"Product List"**
2. Enter quantities for products you want
3. Click **"Add to Cart"**
4. View your cart below
5. Update quantities or remove items
6. Enter email and click **"Checkout"**

---

## 🎯 Features Overview

| Feature | Description | Files Involved |
|---------|-------------|----------------|
| **Homepage** | Personal portfolio landing page | `index.html`, `mystyle.css` |
| **Login System** | Secure user authentication with password hashing | `homepage.html`, `hplogin.php` |
| **Registration** | New user account creation | `registerform.html`, `hpregister.php` |
| **Dashboard** | Main user interface after login | `dashboard.php` |
| **CMS** | Edit dynamic content in database | `contentEdit.php` |
| **Shopping Cart** | Browse products, add to cart, checkout | `productList.php`, `cart.php`, `view_cart.php`, `checkout.php` |
| **Calculator** | Simple calculator tool | `Calculator.html` |
| **Resume Page** | Personal resume display | `resume.html`, `LDResume.pdf` |
| **University Info** | University information page | `myUniversity.html` |

---

## 🔧 Configuration Files

The project uses three configuration files for database connections:

- **`configure1.php`** - Shopping cart database (`shopping_cart`)
- **`configure2.php`** - User registration database (`registeredUsers`)
- **`configure3.php`** - Content management database (`contentEdit`)

Default configuration (works out of the box):
```php
'servername' => 'localhost',
'username' => 'root',
'password' => '',  // Empty password for default XAMPP installation
```

---

## 🐛 Troubleshooting

### Problem: "Connection failed" error
**Solution:** 
- Ensure MySQL is running in XAMPP Control Panel
- Check that databases exist in phpMyAdmin
- Verify configuration files have correct credentials

### Problem: Seeing raw PHP code instead of webpage
**Solution:**
- Make sure Apache is running in XAMPP
- Access pages through `http://localhost/...` NOT `file:///...`
- The auto-redirect feature should handle this automatically

### Problem: Login/Registration not working
**Solution:**
- Verify `registeredUsers` database exists
- Check `users` table was created
- Look for error messages on the page

### Problem: Product list is empty
**Solution:**
- Verify `shopping_cart` database exists
- Check that products were inserted (should have 10 items)
- Run the SQL insert statements again if needed

### Problem: Can't edit content
**Solution:**
- Verify `contentEdit` database exists
- Check that sample content was inserted
- Ensure you're logged in (access through dashboard)

---

## 📁 Project Structure

```
IntegratedWebSystem-main/
│
├── index.html                  # Main landing page
├── homepage.html               # Login page
├── registerform.html           # Registration page
├── hplogin.php                 # Login processing
├── hpregister.php              # Registration processing
├── dashboard.php               # Main dashboard (after login)
│
├── contentEdit.php             # CMS functionality
├── productList.php             # Product display
├── cart.php                    # Add to cart handler
├── view_cart.php               # Display cart
├── checkout.php                # Checkout processing
├── remove_item.php             # Cart item removal
├── get_product.php             # Fetch products from DB
│
├── configure1.php              # Shopping cart DB config
├── configure2.php              # User registration DB config
├── configure3.php              # Content management DB config
│
├── registeringUser.sql         # User database schema
├── shopping_cart.sql           # Shopping cart database schema
├── contentEdit.sql             # CMS database schema
│
├── Calculator.html             # Calculator tool
├── myUniversity.html           # University info page
├── resume.html                 # Resume page
│
├── mystyle.css                 # Main stylesheet
├── styling.css                 # Login/register styles
├── myUniversity.css            # University page styles
├── resume.css                  # Resume page styles
├── styles.css                  # Calculator styles
│
├── sunset.jpeg                 # Background image
├── marble.jpeg                 # Background image
├── rutgers.png                 # University logo
├── calculator.png              # Calculator image
├── LDResume.pdf                # Resume PDF
│
└── README.md                   # This file
```

---

## 🔐 Security Notes

- Passwords are hashed using PHP's `password_hash()` function
- Prepared statements prevent SQL injection
- Session management for user authentication
- Input validation on forms

---

## 🌐 Browser Compatibility

Tested and working on:
- ✅ Google Chrome (Latest)
- ✅ Mozilla Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Microsoft Edge (Latest)

---

## 📚 Resources & References

This project was built using knowledge from:
- [PHP Tutorial - W3Schools](http://www.w3schools.com/php)
- [PHP Official Documentation](https://www.php.net)
- [HTML Tutorial - W3Schools](https://www.w3schools.com/html)
- [SQL Tutorial - W3Schools](https://www.w3schools.com/sql)
- [YouTube Tutorial](https://youtu.be/scd8YKiuS7I?si=jP-5ELILV12qaYB2)

---

## 👤 Author

**Lorena**
- University: Rutgers University Newark
- Major: Computer Science
- Email: darwichelorena2@gmail.com

---

## 📄 License

This project is open-source and available for educational purposes.

---

## ✨ Quick Start Summary

1. ✅ Install XAMPP
2. ✅ Start Apache & MySQL
3. ✅ Copy project to `htdocs` folder
4. ✅ Import all 3 databases via phpMyAdmin
5. ✅ Open `http://localhost/IntegratedWebSystem-main/index.html`
6. ✅ Register a new account
7. ✅ Login and explore!

**That's it! Enjoy using the Integrated Web System! 🎉**
