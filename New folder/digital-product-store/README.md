# Digital Product Store

## Overview
The Digital Product Store is a web application designed for selling digital products. It features both user and admin functionalities, allowing users to browse, purchase, and manage their digital products, while providing admins with tools to manage products, orders, and users.

## Features
- **User Features:**
  - User registration and login
  - Browse and search products
  - View product details
  - Add products to cart
  - Checkout process
  - Order history

- **Admin Features:**
  - Admin login
  - Dashboard with key metrics
  - Manage products (add, edit, delete)
  - Manage orders (view, process)
  - Manage users (view, edit)

## Technologies Used
- PHP
- MySQL
- HTML/CSS
- JavaScript
- Responsive Design

## Project Structure
```
digital-product-store
├── public
│   ├── index.php
│   └── assets
│       ├── css
│       │   ├── style.css
│       │   └── responsive.css
│       └── js
│           └── main.js
├── src
│   ├── controllers
│   │   ├── UserController.php
│   │   ├── AdminController.php
│   │   ├── ProductController.php
│   │   └── CartController.php
│   ├── models
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── Cart.php
│   ├── views
│   │   ├── user
│   │   │   ├── home.php
│   │   │   ├── products.php
│   │   │   ├── product-detail.php
│   │   │   ├── cart.php
│   │   │   └── checkout.php
│   │   └── admin
│   │       ├── dashboard.php
│   │       ├── manage-products.php
│   │       ├── manage-orders.php
│   │       └── manage-users.php
│   ├── config
│   │   ├── database.php
│   │   └── config.php
│   └── helpers
│       ├── Auth.php
│       └── Validation.php
├── composer.json
└── README.md
```

## Installation
1. Clone the repository to your local machine.
2. Navigate to the project directory.
3. Run `composer install` to install dependencies.
4. Configure your database settings in `src/config/database.php`.
5. Start a local server and access the application via `http://localhost/digital-product-store/public`.

## Usage
- For users, navigate to the home page to start browsing products.
- Admins can access the admin dashboard after logging in to manage the store effectively.

## License
This project is open-source and available under the MIT License.