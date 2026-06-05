# Hospital Inventory Management System

A professional web-based inventory management system for hospital departments, built with PHP and MySQL.

## Key Features
- **Dashboard Overview**: Real-time statistics and alert banners for low stock and expiring items.
- **Inventory Management**: Comprehensive item tracking with support for categories, units, reorder levels, and expiry dates.
- **Stock Movements**: Record "Stock In" (deliveries) and "Stock Out" (issuing to specific hospital departments).
- **Transaction History**: Complete logs of all stock movements with filtering capabilities.
- **User Management**: 
    - Multi-role support: **Admin**, **Store Manager**, and **Viewer**.
    - Admin capability to create/delete users and **reset forgotten passwords**.
- **Security**: Password hashing and "Show Password" toggle on login and management forms.
- **Reports**: Generate and print/PDF reports for Stock Levels, Low Stock, Expiring Items, Transaction History, and Department Consumption.
- **Search**: Fast searching by item name, category, barcode, or supplier.

## Setup Instructions
1. **Requirements**: XAMPP or WAMP (Apache, MySQL, PHP).
2. **Database Setup**:
   - Open **phpMyAdmin**.
   - Create a new database named `hospital_inventory`.
   - Import the `hospital_inventory.sql` file located in the root folder.
3. **Configuration**:
   - Ensure the database credentials in `config/database.php` match your local setup (default is usually root/no password).
4. **Accessing the System**:
   - Move the project folder to your server directory (e.g., `C:\xampp\htdocs\hospital_inventory`).
   - Open your browser and visit: `http://localhost/hospital_inventory/`
   - **Default Login**:
     - Username: `admin`
     - Password: `password`

## Project Structure
- `index.php`: Secure login page with "Show Password" toggle.
- `dashboard.php`: Main overview with interactive alert banners.
- `config/`: Contains `database.php` for MySQL connection and auto-repair schema logic.
- `css/`: `style.css` containing professional UI styling.
- `pages/`: 
    - `items.php`: Inventory list and search.
    - `stock_in.php` / `stock_out.php`: Stock movement forms.
    - `users.php`: Admin-only user and password management.
    - `reports.php`: Interactive reporting engine.
- `hospital_inventory.sql`: Database export for quick setup.
