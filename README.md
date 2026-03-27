# KrishiPortal
A multi-role agricultural supply chain web application built with Core PHP and MySQL.

## Overview
This portal connects farmers, suppliers, and delivery personnel through a custom-routed dashboard system. It handles the complete order-management workflow from inventory listing to final delivery pickup, including localized support for Hindi and Gujarati languages.

## Tech Stack
* **Backend:** PHP (Custom routing and authentication)
* **Database:** MySQL (Relational architecture for users, orders, and products)
* **Frontend:** HTML5, CSS3 (Glassmorphism UI)

## Features
* **Multi-Role Authentication:** Dedicated dashboards for Farmers, Suppliers, Delivery Personnel, and Admin.
* **Order Workflow:** Real-time status updates (Pending -> Packed -> Out for Delivery -> Delivered).
* **Dynamic Inventory:** Admin and Supplier controls for product management and stock tracking.
* **Agri-Intelligence:** Centralized knowledge base for seasonal crop advice and government welfare schemes.

## Setup and Installation
1. Create a folder named farm_project in your local server htdocs directory.
2. Place the build_project.php file in the folder and run it via your browser.
3. Import the generated database.sql file into phpMyAdmin to initialize tables and seed data.

## Demo Credentials
| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | admin@farm.in | password |
| Supplier | supplier@farm.in | password |
| Farmer | farmer@farm.in | password |
| Delivery | delivery@farm.in | password |
