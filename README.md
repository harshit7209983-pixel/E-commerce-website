# ShopEase - Full-Stack E-Commerce Web Application

ShopEase is a complete, lightweight, and responsive E-Commerce web application built using **HTML5**, **CSS3**, **JavaScript**, **PHP**, and **MySQL (SQL)**. Developed as an academic BCA project, it demonstrates end-to-end online retail workflows including product browsing, quick-view product modals, interactive shopping cart management, user authentication, checkout processing, and a 3-step live order delivery tracking system.

---

## Key Features

- **Product Catalog & Quick-View Modal (`index.html`):** Browse featured electronics and accessories with responsive product cards, hover animations, and a dynamic modal popup displaying enlarged product visuals, descriptions, pricing, and instant cart addition.
- **Interactive Shopping Cart (`cart.html`):** Real-time cart state management using `localStorage`, automatic subtotal and grand total calculation, item deletion, and a checkout form for delivery address and payment method selection.
- **User Authentication (`login.html` & `backend.php`):** Secure user registration and login powered by PHP sessions and `password_hash()` encryption connected to a MySQL database.
- **Order & 3-Step Delivery Tracking (`orders.php`):** Live order history fetched from MySQL with interactive status transitions (`Pending` -> `Shipped` -> `Delivered`).
- **Normalized Relational Database (`database.sql`):** Clean 5-table SQL schema (`users`, `categories`, `products`, `orders`, and `order_items`) with foreign key constraints and sample seed data.

---

## Project Folder Structure

```text
ecommerce/
├── index.html       # Main storefront, hero banner, product grid, toast alerts & quick-view modal
├── style.css        # Responsive layout, modern gradient banner, card hover effects & styling
├── login.html       # User login and registration interface
├── cart.html        # Shopping cart table, item removal, total calculation & checkout form
├── orders.php       # User order history and 3-step live delivery status tracking
├── backend.php      # Server-side PHP logic for registration, login, and order placement
├── database.sql     # Complete MySQL database schema and sample product/category records
└── README.md        # Project documentation and setup guide
```

---

## Technology Stack

| Layer | Technology |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, Vanilla JavaScript (ES6), LocalStorage API |
| **Backend** | PHP 8.x (MySQLi Prepared Statements, Sessions) |
| **Database** | MySQL / MariaDB (`ecommerce_db`) |
| **Local Server** | XAMPP (Apache + MySQL + phpMyAdmin) |

---

## Installation & Setup Instructions (Localhost via XAMPP)

### 1. Prerequisites
- Install **XAMPP** (includes Apache, PHP, and MySQL).
- A modern web browser (Chrome, Edge, or Firefox).

### 2. Place Project Files
1. Extract the project archive and rename the folder to `ecommerce`.
2. Move or copy the `ecommerce` folder into your XAMPP `htdocs` directory:
   - Windows default path: `C:\xampp\htdocs\ecommerce` (or `C:\xampp2\htdocs\ecommerce`).

### 3. Start Local Servers
1. Open **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and **MySQL** until both indicators turn green.

### 4. Import the SQL Database
1. Open your browser and navigate to `http://localhost/phpmyadmin`.
2. Click **New** in the left sidebar, enter the database name **`ecommerce_db`**, and click **Create**.
3. Select **`ecommerce_db`**, open the **Import** tab at the top, click **Choose File**, and select `database.sql` from the `ecommerce` folder.
4. Scroll down and click **Import** (or **Go**) to create all tables and sample data.

### 5. Run the Application
Open a new browser tab and visit:
- **Home Page:** `http://localhost/ecommerce/index.html`
- **Login / Register:** `http://localhost/ecommerce/login.html`
- **Shopping Cart:** `http://localhost/ecommerce/cart.html`
- **My Orders & Delivery Tracking:** `http://localhost/ecommerce/orders.php`

---

## Database Schema Overview (`ecommerce_db`)

1. **`users`**: Stores `user_id`, `full_name`, `email`, hashed `password`, and `created_at`.
2. **`categories`**: Stores product categories (`category_id`, `category_name`, `description`).
3. **`products`**: Stores catalog items (`product_id`, `category_id`, `product_name`, `description`, `price`, `stock_quantity`).
4. **`orders`**: Stores customer orders (`order_id`, `user_id`, `total_amount`, `shipping_address`, `status`, `order_date`).
5. **`order_items`**: Links ordered products to orders (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price`).

---

## Usage Workflow

1. **Register & Login:** Open `login.html`, create a new user account, and sign in.
2. **Browse & Add to Cart:** Explore products on `index.html`, click any product card to view details in the popup modal, and click **Add to Cart**.
3. **Review & Checkout:** Navigate to `cart.html`, verify quantities or remove unwanted items, enter a delivery address, and click **Place Order**.
4. **Track Delivery:** Open `orders.php` to view the newly saved database order and test the **Mark as Shipped** and **Mark as Delivered** workflow.
