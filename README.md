# Sri Lanka Paradise Travel (slparadis)

A PHP + MySQL web application for a Sri Lankan tour company. Visitors can browse and search tours, register/log in, book a tour, and manage their bookings, while admins manage tours, bookings, users, and contact messages through a dedicated admin panel.

## Features

**Customer**
- Registration and login with session-based authentication (`register.php`, `login.php`)
- Browse tours with search, duration filter, and pagination (`tours.php`)
- Tour detail page with image gallery and booking form (`tour-details.php`)
- Book a tour with number of people, automatic total price calculation, and special requests
- User dashboard showing booking history (`dashboard.php`)
- Contact form that stores messages in the database (`contact.php`)
- Newsletter subscription form (footer)

**Admin**
- Separate admin login and session guard (`admin/login.php`, `admin/auth.php`, session expires after 1 hour of inactivity)
- Dashboard with stats: total tours, bookings, users, and messages, plus recent bookings (`admin/dashboard.php`)
- Tour management: add, edit, view, list tours with image gallery support (`admin/add-tour.php`, `admin/edit-tour.php`, `admin/view-tour.php`, `admin/tours.php`)
- Booking management (`admin/bookings.php`)
- User management (`admin/users.php`)
- Contact message inbox (`admin/messages.php`)
- Newsletter subscriber list (`admin/newsletter.php`)
- Admin profile page (`admin/profile.php`)

## Tech Stack

- **PHP** (procedural, `mysqli`)
- **MySQL / MariaDB**
- **Bootstrap 5** for layout and styling
- **Font Awesome** for icons
- **AOS (Animate On Scroll)** for scroll animations
- Google Fonts (Poppins)

## Project Structure

```
slparadis/
├── config.php              # Site-facing DB connection + auth helpers
├── header.php / footer.php # Shared layout for public pages
├── index.php                # Home page (featured tours)
├── tours.php                # Tour listing with search/filter/pagination
├── tour-details.php         # Tour details + booking form
├── register.php / login.php / logout.php
├── dashboard.php            # Customer booking dashboard
├── about.php / contact.php
├── admin-auth.php
├── photos/                  # Static images
└── admin/
    ├── config.php            # Admin-facing DB connection
    ├── auth.php               # Admin session guard
    ├── header.php / footer.php
    ├── login.php / logout.php
    ├── dashboard.php
    ├── tours.php / add-tour.php / edit-tour.php / view-tour.php
    ├── bookings.php
    ├── users.php
    ├── messages.php
    ├── newsletter.php
    └── profile.php
```

## Getting Started

### Prerequisites

- PHP 7.4+ with the `mysqli` extension
- MySQL/MariaDB server
- A local server stack such as XAMPP, WAMP, or the built-in PHP server

### 1. Clone and place the project

Place the project in your server's document root, e.g. `htdocs/slparadis` for XAMPP.

### 2. Create the database

Create a database named `srilanka_travel` and add the tables used by the app:

- `users` — id, username, email, password, full_name, country, phone, role
- `tours` — id, title, slug, description, duration, price, max_people, location, image_url, featured, created_at
- `tour_images` — id, tour_id, image_url, caption
- `bookings` — id, user_id, tour_id, booking_date, num_people, total_price, special_requests, created_at
- `contact_messages` — id, name, email, phone, country, message, created_at

> No SQL schema file is included yet — create the tables above (with appropriate keys/types) before running the app, or export your own `srilanka_travel.sql` for future setup.

### 3. Configure the database connection

Update the credentials in both:
- `config.php`
- `admin/config.php`

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'srilanka_travel');
```

### 4. Run the app

Start your server stack and visit:

```
http://localhost/slparadis/
```

Admin panel:

```
http://localhost/slparadis/admin/login.php
```

## Notes

- Database queries currently build SQL with string interpolation after `sanitize()` (escaping + `htmlspecialchars`). Prefer parameterized queries when extending this further.
- The admin session expires automatically after 1 hour of inactivity.
