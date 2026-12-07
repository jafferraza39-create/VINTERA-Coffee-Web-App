# VINTERA — Specialty Coffee & E-Commerce Web Application

A full-stack dynamic web application for browsing specialty coffee products, managing a live shopping cart via AJAX, placing orders, and managing products through an admin panel.

## Live Demo
- **URL:** https://vintera1.rf.gd/ (hosted on InfinityFree with a free subdomain)
- Users can open the link directly in any browser to browse coffees, manage the cart, place orders, and view order status without local setup.

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript, jQuery (AJAX)
- **Backend:** PHP (Session management, authentication, CRUD & order workflows)
- **Database:** MySQL (`vintera_db.sql`)
- **Hosting / Environment:** Local XAMPP & InfinityFree

## Local Setup (XAMPP)
1. Move the project folder into `htdocs/VINTERA`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create database `vintera_db`, and import `vintera_db.sql` (plus `add_coffee_products.sql` if needed).
4. Check `includes/db.php` settings (`localhost`, `root`, empty password, `vintera_db`).
5. Open `http://localhost/VINTERA` in your browser.
