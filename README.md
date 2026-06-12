# HomeBites 🍽️

HomeBites is a modern, responsive, PHP-based web application designed for a home-based food delivery and pickup service. It features a complete customer frontend portal with dynamic menus and reviews, alongside a secure, robust administrative panel for menu, order, and review moderation.

---

## 🚀 Features

### 👨‍🍳 Client Portal (Frontend)
- **Categorized Daily Menu**: Organized dynamically into *Entrées (Starters)*, *Main Courses*, and *Desserts*.
- **Interactive Card Slider**: Automatic sliding layout for categories containing more than 3 dishes, fully responsive (3 cards on desktop, 2 on tablet, 1 on mobile) with custom touch-hover controls.
- **Detailed Dish Overlays**: Click on any menu item to view descriptions, lists of ingredients, select quantities, and add items directly to your shopping cart.
- **Cart & Checkout**: Real-time shopping cart updates and order checkout system.
- **Personal Order Tracking**: Access to complete personal order history and live status tracking (Pending, Confirmed, Cancelled) including the estimated **Arrival Time**.
- **Customer Reviews Carousel**: Displays approved reviews dynamically using an infinite autoplay slider with a pause-on-hover feature.
- **Custom Modals**: Elegant, custom-designed modal alert and confirmation dialogs replacing default browser alert overlays.

### 🔑 Administrator Portal (Backend)
- **Menu Management**: Full CRUD capabilities. Add new menu items or edit existing dish details (Category, Name, Price, Description, Ingredients) and upload new dish images (with automatic old image cleanup).
- **Order Management & Fulfillment**: Live list of orders. Approve pending orders and set estimated arrival times to notify customers, or cancel orders via clean confirmation interfaces.
- **Review Moderation**: View all customer review submissions, approve pending reviews to display them on the website, or delete reviews.
- **Security**: Complete admin session authentication protection.

---

## 🛠️ Technology Stack
- **Backend**: PHP 8.0+
- **Database**: MySQL / MariaDB (using PDO for secure, prepared SQL execution)
- **Frontend**: HTML5, Vanilla CSS3 (custom responsive styling with transitions & keyframe animations), Vanilla Javascript
- **Icons**: FontAwesome v6.1.1

---

## 📂 Project Directory Structure
```text
backend-homebite/
├── admin/                     # Admin dashboard files
│   ├── assets/                # Admin CSS, SCSS, JS, and vendor libs
│   ├── includes/              # Admin layout headers, footers, sidebars
│   ├── index.php              # Admin main menu management page
│   ├── orders.php             # Admin orders fulfillment page
│   ├── reviews.php            # Admin review moderation page
│   └── signin.php             # Admin dashboard login page
├── assets/                    # Frontend assets
│   ├── css/
│   │   └── style.css          # Main styling stylesheet
│   ├── images/                # Static asset images
│   └── js/
│       └── script.js          # Core JavaScript frontend controller
├── includes/                  # Reusable frontend components
│   ├── actions.php            # Cart operations, review and checkout PHP handlers
│   ├── footer.php             # Footer layouts and custom confirm/alert dialogs
│   ├── head.php               # HTML Head meta-tags and asset imports
│   ├── header.php             # Header navbars and account buttons
│   └── modals.php             # Account registration, login, and cart sliders
├── sections/                  # Modular homepage sections
│   ├── about.php              # About us details
│   ├── faq.php                # Accordion FAQ sections
│   ├── home.php               # Hero banner slide-show
│   ├── menu.php               # Categorized product menu layout
│   └── reviews.php            # Customer review slides and forms
├── uploaded_img/              # Folder containing uploaded dish images
├── config.php                 # Core PDO database connection file
├── database.sql               # Seeding database dump schema
├── logout.php                 # Customer session logout controller
└── README.md                  # Project documentation
```

---

## ⚙️ Installation & Setup

### 1. Requirements
Ensure you have a local web server tool installed (e.g., **XAMPP**, **WAMP**, or **MAMP**) with **PHP 8.0+** and **MySQL** enabled.

### 2. Clone the Repository
Clone the project folder inside your local server's web directory (e.g., `htdocs` for XAMPP, or `www` for WAMP):
```bash
cd c:/xampp/htdocs/
git clone https://github.com/molkaadhh1/homebite.git
```

### 3. Setup the Database
1. Start **Apache** and **MySQL** from your local server dashboard control panel.
2. Go to **phpMyAdmin** (`http://localhost/phpmyadmin/`).
3. Create a new database named **`HomeBites_db`**.
4. Click on the **Import** tab, choose the **`database.sql`** file located in the root of the project folder, and click **Go** to import the database schemas.

### 4. Configuration Check
Open **`config.php`** in the root directory and ensure the database credentials match your environment:
```php
<?php
   $db_name = "mysql:host=localhost;dbname=HomeBites_db";
   $username = "root"; // Default username for XAMPP
   $password = "";     // Default empty password for XAMPP

   $conn = new PDO($db_name, $username, $password);
?>
```

### 5. Access the Web App
- Open your browser and navigate to:
  `http://localhost/backend-homebite/`

---

## 🔑 Admin Access Details

To connect to the Secure Admin Panel and moderate the menu, orders, and reviews:

1. Open your browser and navigate to:
   `http://localhost/backend-homebite/admin/`
2. Enter the following default administrative credentials:
   - **Username**: `admin`
   - **Password**: `admin123`

---

## 📝 License
This project is open-source and available under the MIT License.