# Local Nest — Integrated Homestay & Local Experience Booking Platform

**Course:** CSC 3215: Web Technologies (AIUB — Group 03, Section S)  
**Architecture:** Pure PHP MVC + PDO MySQL + AJAX/JSON REST APIs (No Frameworks — HTML5, CSS3, Vanilla JS, Plain PHP)

---

## 1. How to Run in XAMPP (Zero Manual Setup Required)

1. Ensure this folder is inside `/Applications/XAMPP/xamppfiles/htdocs/Web Tech Project` (macOS) or `C:\xampp\htdocs\Web Tech Project` (Windows).
2. Open **XAMPP Control Panel / Manager** and click **Start** on both:
   - **Apache Web Server**
   - **MySQL Database**
3. Open your browser and visit:
   - **Homepage:** `http://localhost/Web%20Tech%20Project/index.php?page=home`
   - **Login:** `http://localhost/Web%20Tech%20Project/index.php?page=login`

> **Automatic Database Setup:** The very first time you open any page, `config/database.php` connects to XAMPP MySQL (`root` / empty password `""`), automatically creates the `localnest_db` database, builds all tables, and seeds realistic Bangladeshi listings and demo accounts from `sql/localnest.sql`.  
> *(You can also view or manually import `sql/localnest.sql` anytime in `http://localhost/phpmyadmin`.)*

---

## 2. Demo Login Accounts (All 4 User Roles)

All seeded accounts use the password: **`password`**

| User Role | Full Name | Email Address | Password | Dashboard Route |
| :--- | :--- | :--- | :--- | :--- |
| **Traveler** | MD. Akimul Islam | `akimul.islam@example.com` | `password` | `index.php?page=traveler-dashboard` |
| **Homestay Host** | Meherunnissa Ponni | `meherunnissa.ponni@example.com` | `password` | `index.php?page=host-dashboard` |
| **Local Tour Guide** | Jemam Bin Islam | `jemam.islam@example.com` | `password` | `index.php?page=guide-dashboard` |
| **Admin** | Rafid Tahasin | `rafid.tahasin@example.com` | `password` | `index.php?page=admin-dashboard` |

*(You can also register brand-new Traveler, Host, or Guide accounts on `index.php?page=register`.)*

---

## 3. Project MVC Folder Structure

```text
Web Tech Project/
├── index.php                     # Front Controller / Single Entry Point (Lecture 07)
├── config/
│   ├── database.php              # PDO MySQL connection + first-run auto-initializer (Lecture 10)
│   └── helpers.php               # test_input(), CSRF tokens, RBAC session guards, file logging
├── sql/
│   └── localnest.sql             # Full MySQL CREATE TABLE schema + Bangladeshi seed data
├── api/
│   ├── negotiations.php          # Protected REST JSON API for AJAX Booking Negotiation (GET & POST)
│   └── listings.php              # Public JSON API for Live AJAX Homepage Search (GET)
├── models/                       # Data & SQL Layer (PDO prepared statements only, zero HTML)
│   ├── UserModel.php
│   ├── HomestayModel.php
│   ├── TourModel.php
│   ├── BookingModel.php
│   └── AdminModel.php
├── controllers/                  # Request Handling & Server-Side Validation Layer
│   ├── HomeController.php
│   ├── LoginController.php
│   ├── RegisterController.php
│   ├── ProfileController.php
│   ├── TravelerController.php
│   ├── HostController.php
│   ├── GuideController.php
│   └── AdminController.php
├── views/                        # Presentation Layer (HTML5 + escaped PHP output, zero SQL)
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── profile-settings.php
│   ├── traveler-dashboard.php
│   ├── host-dashboard.php
│   ├── guide-dashboard.php
│   └── admin-dashboard.php
├── css/                          # Per-page external CSS3 stylesheets (zero inline styles)
├── js/                           # Per-page Vanilla JavaScript (AJAX fetch/XHR & UI helpers)
├── uploads/                      # Server storage for uploaded profile, homestay, tour & cert files
├── logs/                         # Server text audit log (logs/activity.txt via fopen/fwrite/fgets)
└── photos/                       # Brand logo & static assets
```

---

## 4. Complete CRUD Operations Across All 4 Users

| Role | Create (`INSERT`) | Read (`SELECT`) | Update (`UPDATE`) | Delete (`DELETE`) |
| :--- | :--- | :--- | :--- | :--- |
| **Traveler** | Add experience to Smart Itinerary (`itinerary_items`) & send AJAX negotiation offer (`negotiation_messages`) | View itinerary timeline, split cost totals, and active chat threads | Update assigned **Day #** of any itinerary item & update latest offer on conversation | **Remove** button deletes item from `itinerary_items` |
| **Homestay Host** | Submit new Homestay Listing + upload multiple Place Photos (`homestays` + `homestay_photos` + queues Admin verification) & add Seasonal Pricing Rule (`seasonal_prices`) | View live monthly earnings analytics, submitted homestay listings, seasonal rules, and guest booking requests | Update homestay nightly **Base Rate**, toggle **Instant Booking**, and **Accept / Reject** guest booking requests | **Delete** homestay listing & **Delete** seasonal pricing rule |
| **Local Tour Guide** | Send personalized Custom Tour Bid (`tour_bids`) & upload tour photos / certificate (`guide_portfolios` + queues Admin verification) | View open traveler requests, **My Submitted Bids**, active tours, and verification status | Update **Tour Progress** status (`Scheduled`, `In Progress`, `Completed`) & update portfolio details/files | **Withdraw Bid** deletes from `tour_bids` & **Delete** removes tour entry from `tour_progress` |
| **Admin** | **Log New Dispute Case** (`disputes` + `dispute_messages`) | View platform commission rate, verification submissions (with direct uploaded photo/PDF preview links), disputes + saved chats, and `logs/activity.txt` | Update **Commission Rate (%)**, **Approve & Publish / Reject** verifications (auto-publishes Host listings to Homepage!), and **Resolve** disputes | **Delete** verification submission & **Delete** dispute record |

---

## 5. Course Lecture Techniques Implemented (Lectures 07–12 + Supplement 10)

* **Lecture 07 (MVC in Plain PHP):** Strict separation between `models/` (PDO SQL only), `views/` (`htmlspecialchars()` presentation only), `controllers/` (request handling), and `index.php` (router).
* **Lecture 08 (PHP Form Validation & PRG):** `test_input()` (`trim` + `stripslashes` on input, `htmlspecialchars` on output), `filter_var()`, `preg_match()`, `$_FILES` MIME/size validation with `finfo` + `move_uploaded_file()`, sticky form inputs, and **Post / Redirect / Get (`header('Location: ...'); exit;`)**.
* **Lecture 09 (Sessions & Cookies):** `HttpOnly` + `SameSite=Lax` cookies, `session_regenerate_id(true)` on login, `require_role()` guards at the top of every protected controller, real logout (`session_unset()` + `session_destroy()`), and 30-day **"Remember Me"** email cookie via `setcookie()`.
* **Lecture 10 & Supplement 10 (PDO MySQL & File Handling):** Single `config/database.php` PDO connection with `ERRMODE_EXCEPTION` and `ATTR_EMULATE_PREPARES => false`, 100% prepared statements, plus server audit logging to `logs/activity.txt` using `fopen()`, `fwrite()`, `fgets()`, `feof()`, and `fclose()`.
* **Lecture 11 & Lecture 12 (AJAX/JSON REST APIs & Web Security):**
  * **Two-Way AJAX Negotiation & Price Settlement (`api/negotiations.php` + `js/traveler-dashboard.js`, `js/host-dashboard.js`, `js/guide-dashboard.js`):**
    * Travelers, Homestay Hosts, and Local Tour Guides share real-time conversation threads linked by `traveler_id` and `partner_id` (plus clicking **View / Book** on any Homepage card opens a thread with that listing's Host or Guide).
    * Either side can send chat messages, offers, and counter-offers asynchronously via `fetch()` (`POST` JSON, `201 Created`), and active threads poll every 5 seconds for live updates.
    * **Accept & Settle Price (`action: "settle"`, `200 OK`):** The receiving party can accept an incoming offer or counter-offer to lock in `settled_price`, which automatically updates the **Traveler's Smart Itinerary & Split Cost Calculator**, adds/updates the **Host's Booking Requests (`Negotiated Price`)**, or schedules the tour in the **Guide's Tour Progress Tracker**.
  * **Homepage Live AJAX Search (`api/listings.php` + `js/index.js`):** Classic `XMLHttpRequest` (`GET`) live destination/category filtering returning pure JSON from MySQL.
  * **CSRF, Password Hashing & SQLi/XSS Defence:** `password_hash(..., PASSWORD_DEFAULT)` & `password_verify()`, `$_SESSION['csrf']` tokens checked with `hash_equals()`, PDO prepared statements, and `htmlspecialchars()` escaping everywhere.
