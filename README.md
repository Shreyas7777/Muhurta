# MUHURTA — Jaipur Haute Horlogerie

A full-stack luxury watch e-commerce storefront and concierge admin portal inspired by Rajputana architectural geometry (*jharokha* arches and *jaali* dividers) and minimalist mechanical horology.

## Live Demo
- **Interactive Storefront:** [https://shreyas7777.github.io/Muhurta/](https://shreyas7777.github.io/Muhurta/)

> **Note for Reviewers:** The live GitHub Pages link runs the interactive frontend (`index.html`) backed by browser `localStorage` so you can test the watch dial preloader, catalog filters, currency toggle, Bespoke Atelier customizer, checkout, and salon booking immediately. The complete **PHP 8 + MySQL (PDO)** backend (`index.php`, `api.php`, `admin.php`, `database.sql`) is included in this repository for full-stack local deployment via XAMPP.

---

## Key Features

### Storefront
- **Watch Dial Preloader:** Custom SVG mechanical dial with sweeping golden bezel progress arc and animated hands.
- **Live Mechanical Hero Timepiece:** Real-time working analog clock rendered in SVG inside a Rajputana *jharokha* arch frame.
- **Dynamic Archive & Filtering:** Filter timepieces by category (*All, Dress, Complication, Limited*) with instant **INR (₹) / USD ($)** currency conversion.
- **Bespoke Atelier Customizer:** Live dial enamel switcher, case metal selector, and custom dial inscription preview that adds bespoke commissions directly to the bag.
- **Acquisition Bag & Private Salon Concierge:** Slide-out cart drawer, full checkout flow, and Private Salon appointment booking.

### Full-Stack Backend & Admin Console (PHP + MySQL)
- **REST API (`api.php`):** JSON endpoints for loading catalog inventory, creating transactional orders (`orders` + `order_items`), and saving Private Salon appointments using prepared PDO statements.
- **Protected Admin Dashboard (`admin.php`):**
  - Session-based authentication and CSRF token protection
  - Revenue, order, appointment, and catalog KPI overview
  - Order status management (*Pending Concierge → Delivered*)
  - Watch catalog management with live stock updates and image uploads into `assets/`

---

## Tech Stack
- **Frontend:** HTML5, CSS3 (Custom Properties, Grid, Flexbox, SVG Animations), Vanilla JavaScript (Fetch API, LocalStorage)
- **Backend:** PHP 8 (PDO, Sessions, CSRF Protection, File Uploads)
- **Database:** MySQL (`database.sql`)
- **Local Server:** XAMPP (Apache + MySQL)

---

## Project Structure

```text
Muhurta/
├── assets/
│   ├── obsidian-calibre.png
│   ├── emerald-jaipur.png
│   ├── ivory-hawa.png
│   └── surya-moonphase.png
├── index.html          # Static interactive demo for GitHub Pages
├── index.php           # Full-stack storefront connected to MySQL
├── api.php             # PHP REST API (catalog, checkout, appointments)
├── db.php              # PDO MySQL connection
├── admin.php           # Protected Admin Concierge Dashboard
├── database.sql        # MySQL schema and seed data
└── README.md
