# ÉTOILE Art House

**An online art gallery and painting store inspired by Vincent van Gogh's artistic world.**

ÉTOILE Art House is a web-based art storefront where visitors can explore paintings, view artwork details, add pieces to a shopping cart, and submit order requests. It also includes an administrative area for managing the artwork catalogue and customer orders.

## ✨ Features

### Customer experience
- Responsive online art storefront
- Artwork gallery and individual artwork details
- Shopping cart with session-based functionality
- Checkout and order-request submission
- Order confirmation page

### Administration
- Password-protected admin area
- Add and manage paintings
- Upload artwork images
- Set artwork prices, stock, categories, and dimensions
- Manage customer orders and update their status

### Database
- MySQL database integration
- Artwork catalogue management
- Customer order records
- Order item records

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Website structure |
| CSS3 | Styling and responsive layout |
| JavaScript | Frontend interactions |
| Apache | Local web server |
| Git & GitHub | Version control and project hosting |

## 📁 Project Structure

```text
etoile-gallery/
│
├── admin/              # Admin dashboard
├── assets/             # CSS, JavaScript and images
├── includes/           # Shared PHP files and database connection
├── uploads/            # Artwork image uploads
│
├── artwork.php         # Artwork details
├── cart.php            # Shopping cart
├── checkout.php        # Checkout and order requests
├── database.sql        # Database schema and sample data
├── gallery.php         # Artwork gallery
├── index.php           # Homepage
├── order-success.php   # Order confirmation
├── README.md
└── .gitignore
```

## ⚙️ Getting Started

### Requirements

- XAMPP or an equivalent local PHP/MySQL environment
- PHP 8.1 or later
- MySQL or MariaDB
- A modern web browser

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/Raghadj24/etoile-art-house.git
```

**2. Move the project**

Place the project folder inside your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\etoile-gallery
```

**3. Start the services**

Open XAMPP Control Panel and start:

- Apache
- MySQL

**4. Import the database**

1. Open `http://localhost/phpmyadmin`
2. Select the Import tab.
3. Choose the `database.sql` file.
4. Import the database.

The SQL file creates the `etoile_gallery` database and includes sample paintings.

**5. Configure the database connection**

Open:

```text
includes/db.php
```

Check the database host, name, username, and password. The default configuration is intended for a standard local XAMPP installation.

**6. Set up the administrator**

Follow the administrator account setup procedure included in the project. Use a strong, unique password and never publish real credentials.

**7. Run the website**

Open:

```text
http://localhost/etoile-gallery/
```

The administration area is available at:

```text
http://localhost/etoile-gallery/admin/login.php
```

## 🖼️ How It Works

### Artwork Management

Administrators can add paintings, upload images, set prices and stock quantities, choose categories, and manage artwork visibility.

### Order Management

Customers can submit order requests through the checkout process. Administrators can view orders and update their status.

### Checkout Information

The current checkout is an **order-request system**, not an online card-payment system. It records customer and delivery information and handles stock updates. Payment and shipping arrangements must be confirmed separately with the customer.

## 🔒 Before Production Deployment

This project is intended as a learning-ready web application and is not yet a fully audited production e-commerce platform.

Before deploying it publicly:

- Configure secure production database credentials.
- Enable HTTPS.
- Review administrator authentication and access controls.
- Validate and secure uploaded files.
- Configure shipping, privacy, returns, and contact information.
- Integrate a trusted payment provider if online payments are required.
- Test checkout, stock updates, and administrative functions.
- Use licensed artwork images that you own or have permission to use.

Never store raw payment card numbers or CVVs in the application.

## 🎨 Project Inspiration

ÉTOILE Art House draws inspiration from the expressive colors, atmosphere, and artistic spirit associated with Vincent van Gogh.

The goal is to create a welcoming digital space where art and technology come together.

## 👩‍💻 Author

**Raghad Taher**

GitHub: [@Raghadj24](https://github.com/Raghadj24)

---

*Built with creativity, curiosity, and code.* ✨
