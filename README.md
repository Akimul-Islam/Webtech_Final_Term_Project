# Localnest — Integrated Homestay & Local Experience Booking Platform

Course project for **CSC 3215: Web Technologies** (Group 03), built with **pure HTML5, CSS3, Vanilla JavaScript, PHP MVC, and PDO MySQL** (no frameworks).

## 1. Setup in XAMPP

1. Place this folder inside XAMPP's `htdocs` directory:
   `/Applications/XAMPP/xamppfiles/htdocs/Web Tech Project`
2. Start **Apache** and **MySQL** in XAMPP.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), go to the **Import** tab, and import `sql/localnest.sql`.
   - This creates a clean `localnest_db` database with normalized tables, default `10%` platform commission, and 4 starter accounts (one per role, zero fake listings or messages).
4. Open the application in your browser:
   `http://localhost/Web%20Tech%20Project/index.php?page=home`

## 2. Starter Accounts (All Passwords: `password`)

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| **Traveler** | MD. Akimul Islam | `akimul.islam@example.com` | `password` |
| **Host** | Meherunnissa Ponni | `meherunnissa.ponni@example.com` | `password` |
| **Guide** | Jemam Bin Islam | `jemam.islam@example.com` | `password` |
| **Admin** | Rafid Tahasin | `rafid.tahasin@example.com` | `password` |

## 3. Project Structure (MVC)

- `index.php` — Front controller routing `?page=` requests.
- `config/database.php` — PDO MySQL connection (`ERRMODE_EXCEPTION`, prepared statements).
- `config/helpers.php` — Input sanitization, CSRF helpers, session flash messages, role guard, and file-based activity logging (`logs/activity.txt`).
- `models/` — `UserModel.php`, `HomestayModel.php`, `TourModel.php`, `BookingModel.php`, `AdminModel.php`.
- `controllers/` — `HomeController.php`, `LoginController.php`, `RegisterController.php`, `ProfileController.php`, `TravelerController.php`, `HostController.php`, `GuideController.php`, `AdminController.php`.
- `views/` — 8 clean PHP/HTML5 views styled via shared `css/common.css` and page stylesheets.
- `api/negotiations.php` + `js/negotiation.js` — JSON Fetch AJAX endpoint for live booking price negotiation chat.

## 4. CRUD & AJAX Coverage by Role

- **Traveler:**
  - **Create:** Add approved homestay/tour to itinerary; post custom tour request; send AJAX chat messages and Taka price offers.
  - **Read:** Browse/search verified catalog, view itinerary & split-cost breakdown, read negotiation messages.
  - **Update:** Update latest offered price on an active negotiation thread via AJAX.
  - **Delete:** Remove items from the itinerary.
- **Homestay Host:**
  - **Create:** Add homestay listing with photo upload; add seasonal/holiday pricing rules; send AJAX chat replies.
  - **Read:** View real confirmed booking earnings, listings, seasonal rules, booking requests, and traveler threads.
  - **Update:** Toggle instant booking, Accept/Reject booking requests, and Accept & Settle traveler price offers.
  - **Delete:** Delete homestay listings.
- **Local Tour Guide:**
  - **Create:** Create guided tour packages; submit bids on traveler custom tour requests; upload tourism certificate; send AJAX chat replies.
  - **Read:** View tour packages, open traveler requests, submitted bids, scheduled tours, and traveler threads.
  - **Update:** Update tour progress (`Scheduled` / `In Progress` / `Completed`), update guide portfolio, and Accept & Settle traveler tour offers.
  - **Delete:** Withdraw submitted tour bids.
- **Admin:**
  - **Create:** Log new booking dispute cases.
  - **Read:** View platform commission, verification queue (with uploaded photos/certificates), disputes, and recent activity logs.
  - **Update:** Update commission percentage, Approve/Reject Host & Guide verifications, and resolve disputes (Refund or Payout).
  - **Delete:** Delete closed dispute cases.
