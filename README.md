# PHP Inventory & Authentication System

A full-stack web application featuring secure user authentication and a CRUD (Create, Read, Update, Delete) dashboard. Users can register, log in, and manage inventory items stored in a MySQL database.

## 🛠 Tech Stack
* **Frontend:** HTML5, CSS3
* **Backend:** PHP
* **Database:** MySQL

## Features
* **User Authentication:** Secure Registration (`register.php`) and Login (`login.php`) forms.
* **Session Management:** Protected routes that require login to access.
* **CRUD Operations:**
    * **Add Items:** Users can post new inventory items.
    * **View Items:** Dashboard displays data fetched from MySQL.
    * **Update/Delete:** Modify or remove records dynamically.
* **Database Security:** Prevents basic SQL injection (ensure you use prepared statements!).

## Setup Instructions
To run this project locally:

1.  **Clone the repo:**
    ```bash
    git clone [https://github.com/Simiyuu/php-inventory-auth.git](https://github.com/Simiyuu/php-inventory-auth.git)
    ```
2.  **Import the Database:**
    * Create a database named `inventory_db` (or check `db_connect.php` for the name).
    * Import the provided `.sql` file (if available) or create tables for `users` and `items`.
3.  **Configure Connection:**
    * Open `db_connect.php` and update the `$username` and `$password` variables.
4.  **Run:**
    * Host the files on a local server like **XAMPP** or **WAMP**.
    * Navigate to `http://localhost/php-inventory-auth/login.php`.

## Project Structure
* `db_connect.php`: Centralized database connection.
* `dashboard.php`: Main protected area for logged-in users.
* `post_item.php` / `delete_item.php`: Backend logic for inventory management.

---
*Created by [Simiyuu](https://github.com/Simiyuu)*