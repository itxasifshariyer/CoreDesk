COREDESK - INVENTORY MANAGER (PLAIN PHP VERSION)

This project was converted from the supplied Inventory Manager(1).zip.
It uses plain PHP (procedural PHP). It does NOT use MVC, MySQL, JSON files,
or a project data folder.

REQUIREMENTS
- XAMPP
- Apache
- PHP 7.4 or newer

HOW TO RUN
1. Extract this ZIP.
2. Copy the folder "CoreDesk-Inventory-Manager-PHP" into:
   C:\xampp\htdocs\
3. Open XAMPP Control Panel.
4. Start Apache. MySQL is NOT required for this version.
5. Open this URL:
   http://localhost/CoreDesk-Inventory-Manager-PHP/

DEMO LOGIN
User ID: INV101
Password: 123
Role: Inventory Manager

WHAT WORKS
- Login and logout using PHP sessions
- Dashboard values calculated from current session data
- Add, edit, delete and search products
- Update stock quantity and price
- Add and delete suppliers
- Low stock threshold setting and automatic low-stock list
- Update profile details
- Change password

TEMPORARY DATA
This version does not connect to a database and does not create JSON files.
Products, suppliers, account details, and settings are held temporarily in
PHP session memory. They remain available during the current session.

IMPORTANT
- Run through localhost. Do not open PHP files by double-clicking them.
- Changes are temporary and will be lost after logout or when the PHP session expires.
- No MySQL connection is included yet. MySQL can be added later when the group's
  shared database structure is ready.
- This is a local academic project version, not a production-ready deployment.
