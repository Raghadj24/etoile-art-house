# Étoile Art House — PHP + MySQL starter shop

A responsive art storefront with a PHP/MySQL backend, session cart, order-request checkout, and password-protected studio admin.

## Requirements
- XAMPP (Apache + PHP 8.1+ + MySQL/MariaDB) or equivalent local PHP/MySQL server.
- A modern browser and internet connection for Google Fonts and the sample remote artwork photos.

## Install with XAMPP
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the `etoile-gallery` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database.sql` from this project, and click **Import**. It creates the `etoile_gallery` database and sample paintings.
5. Open `includes/db.php`. The defaults are for standard XAMPP (`root`, empty password). If your MySQL user/password differs, update those values.
6. Visit `http://localhost/etoile-gallery/create-admin.php` and create your studio admin. Use a unique password of at least 12 characters.
7. **Immediately delete `create-admin.php`** from the project folder after the admin is created.
8. Visit `http://localhost/etoile-gallery/` to see the shop.
9. Visit `http://localhost/etoile-gallery/admin/login.php` to manage the shop.

## How to use the studio
- Open **Artworks → Add artwork** to add a painting, upload an image, set price, stock, category, dimensions, and whether it appears on the homepage.
- Open **Orders** to see customer requests and update their status.
- The checkout is an order-request flow: it records customer details and reserves/decrements stock. It does **not** collect card details or process online payments. Confirm shipping and payment with the customer separately.

## Database structure
- `admins`: studio login accounts (passwords stored as hashes).
- `paintings`: product catalogue, artwork image, price, stock and visibility.
- `orders`: customer and delivery information, total and status.
- `order_items`: snapshot of each painting, quantity and unit price in an order.

## Before going live
- Change database credentials and use HTTPS.
- Remove `create-admin.php` (required after setup).
- Replace sample artwork images with artwork you own or have permission to sell. Do not assume images of famous paintings or photos found online are free to use.
- Configure real shipping costs, delivery areas, returns/refund terms, privacy notice and contact details.
- Add a trusted payment provider if you need online card payments. Never store raw card numbers or CVVs in this app.
- Use a production PHP host with backups, secure database credentials, and upload limits. Test checkout, stock and admin access before accepting real orders.
- Consider adding email notifications, customer accounts, order cancellation/refund workflows and audit logs for a production store.

## Notes
This is a learning-ready starter project, not a fully audited production commerce platform. The sample images are remote Unsplash URLs and require internet access; replace them with your own licensed artwork images from the admin dashboard.
