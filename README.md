# MUHURTA — Jaipur Haute Horlogerie

A luxury watch e-commerce storefront and concierge management system inspired by Rajputana architecture and mechanical horology. Built with a dual-mode architecture that runs as a static storefront on GitHub Pages and a full-stack PHP/MySQL application on XAMPP.

**Live Storefront:** [shreyas7777.github.io/Muhurta](https://shreyas7777.github.io/Muhurta/)  
**Admin Console (Local XAMPP):** `http://localhost/Muhurta/admin/admin.php`

---

## Features

### Storefront
- **Live Mechanical Preview:** Real-time SVG analog watch in the hero section with a custom watch-dial preloader.
- **Collection & Quick-View:** Filterable timepiece archive (`All`, `Dress`, `Complication`, `Limited`) with a Quick-View modal displaying full horological specifications.
- **Bespoke Atelier:** Interactive dial customizer for enamel color, case metal, and custom dial inscriptions with live SVG updates.
- **Acquisition Bag:** Slide-out cart drawer with quantity controls (`−` / `+`), live subtotals, currency conversion (`INR ₹` / `USD $`), and checkout.
- **Private Salon Concierge:** Appointment booking modal for Jaipur, Mumbai, and New Delhi salons.

### Admin Page (`admin/admin.php`)
- **Concierge Login:** Session-based authentication protecting all administrative actions.
- **Dashboard Metrics:** Real-time overview of total acquisition value, order count, salon appointments, and catalog size.
- **Order Management:** View client details and itemized acquisitions, and update fulfillment statuses (`Pending Concierge` → `Confirmed` → `In Craftsmanship` → `Dispatched` → `Delivered` / `Cancelled`).
- **Appointment Tracking:** Review and manage Private Salon viewing requests.
- **Catalog CRUD:** Add new timepieces with image uploads (`PNG`, `JPG`, `WEBP`), update stock levels inline, and remove listings.
- **Security:** CSRF token validation on all forms, prepared PDO statements, and transactional order inserts.

---

## Tech Stack

- **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6+), Inline SVG
- **Backend:** PHP (PDO), REST-style JSON API (`api.php`)
- **Database:** MySQL / MariaDB (`database.sql`)
- **Dual-Mode Architecture:** `index.html` runs on `localStorage` for static hosting, while `index.php` sets `data-mode="api"` to switch `script.js` to live PHP/MySQL endpoints.

---

## Project Structure

```text
Muhurta/
├── index.html          # Static storefront (GitHub Pages / localStorage)
├── index.php           # Dynamic storefront (XAMPP / MySQL API)
├── style.css           # Shared storefront stylesheet
├── script.js           # Shared dual-mode storefront logic
├── api.php             # JSON API for catalog, checkout, and appointments
├── db.php              # PDO database connection
├── database.sql        # MySQL schema and seed data
├── README.md
├── assets/             # Product photography
│   ├── obsidian-calibre.png
│   ├── emerald-jaipur.png
│   ├── ivory-hawa.png
│   └── surya-moonphase.png
└── admin/              # Concierge Admin Page
    ├── admin.php       # Admin dashboard & backend handlers
    ├── admin.css       # Admin portal stylesheet
    └── admin.js        # Tab switching & confirmation handlers
