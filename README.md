`# Local Nest — Integrated Homestay & Local Experience Booking Platform

**Course:** CSC 3215: Web Technologies (AIUB — Summer 25-26, Group 03, Section S)  
**Architecture:** Pure PHP MVC (No Frameworks — Pure PHP, HTML5, CSS3, and Vanilla JavaScript)

---

## 1. Current MVC Folder Structure

The project is organized into a pure PHP **Model–View–Controller (MVC)** layout.  
Right now, `controllers/` and `models/` are **intentionally empty** (containing only `.gitkeep`), and **no database files** exist yet so your team can build PHP form validation first and plug in MySQL later.

```text
Web Tech Project/
├── index.php                     # Front Controller (routes ?page=... to views / controllers)
├── controllers/                  # EMPTY — Create your PHP controller classes here (Phase 1)
│   └── .gitkeep
├── models/                       # EMPTY — Create your MySQL model classes here (Phase 2)
│   └── .gitkeep
├── views/                        # View layer (all 8 HTML pages converted to PHP views)
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── profile-settings.php
│   ├── traveler-dashboard.php
│   ├── host-dashboard.php
│   ├── guide-dashboard.php
│   └── admin-dashboard.php
├── css/                          # Per-page external CSS files (unchanged)
├── js/                           # Per-page Vanilla JavaScript files
├── photos/                       # Brand logo & static images
└── README.md                     # Team instructions & form validation guide
```

---

## 2. How to Run Locally

Place this project folder inside your local PHP server (`htdocs/` in XAMPP, `www/` in WAMP, or run `php -S localhost:8000` inside the project directory) and open:

| Page | URL | View File |
| :--- | :--- | :--- |
| Public Homepage | `http://localhost:8000/index.php?page=home` | `views/home.php` |
| Login | `http://localhost:8000/index.php?page=login` | `views/login.php` |
| Registration | `http://localhost:8000/index.php?page=register` | `views/register.php` |
| Account & Profile Settings | `http://localhost:8000/index.php?page=profile-settings` | `views/profile-settings.php` |
| Traveler Dashboard | `http://localhost:8000/index.php?page=traveler-dashboard` | `views/traveler-dashboard.php` |
| Homestay Host Dashboard | `http://localhost:8000/index.php?page=host-dashboard` | `views/host-dashboard.php` |
| Local Tour Guide Dashboard | `http://localhost:8000/index.php?page=guide-dashboard` | `views/guide-dashboard.php` |
| Admin Panel | `http://localhost:8000/index.php?page=admin-dashboard` | `views/admin-dashboard.php` |

> **Important:** Always open pages through `index.php?page=...`, not by opening `views/*.php` directly, because `css/...`, `js/...`, and `photos/...` paths are resolved from the root folder where `index.php` lives.

---

## 3. Files to Create Now (Phase 1 — PHP Form Validation)

Create **one controller per page** inside `controllers/` based on your team's assigned pages (this prevents Git merge conflicts):

| Member | Controller Files to Create | Views Handled |
| :--- | :--- | :--- |
| **Md. Akimul Islam** | `controllers/LoginController.php`<br>`controllers/GuideController.php` | `views/login.php`<br>`views/guide-dashboard.php` |
| **Jemam Bin Islam** | `controllers/RegisterController.php`<br>`controllers/HostController.php` | `views/register.php`<br>`views/host-dashboard.php` |
| **Meherunnesa Ponni** | `controllers/ProfileController.php`<br>`controllers/AdminController.php` | `views/profile-settings.php`<br>`views/admin-dashboard.php` |
| **MD. Rafid Tahsin Mridha** | `controllers/HomeController.php`<br>`controllers/TravelerController.php` | `views/home.php`<br>`views/traveler-dashboard.php` |

---

## 4. How to Connect a Controller, Handle Forms, & Display Errors

### Step A: Controller Template
Every controller in `controllers/` should follow this simple pattern:

```php
<?php
// Example: controllers/LoginController.php
class LoginController
{
    public function handle()
    {
        $errors = [];
        $success = '';

        // 1. Only run validation when the form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // 2. Write your validation rules here
            if ($email === '') {
                $errors[] = 'Email address is required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }

            if ($password === '') {
                $errors[] = 'Password is required.';
            }

            // 3. When no errors exist (later, you will call a Model here)
            if (empty($errors)) {
                $success = 'Login form validated successfully!';
            }
        }

        // 4. Load the view (variables $errors and $success are available inside the view)
        require __DIR__ . '/../views/login.php';
    }
}
?>
```

> **Tip for pages with 2 forms (`profile-settings.php`, `traveler-dashboard.php`, `host-dashboard.php`, `guide-dashboard.php`):**  
> Every form on those pages already has `<input type="hidden" name="form_type" value="...">`. Check `$_POST['form_type']` inside your controller to run the right validation block!

### Step B: Connect the Controller in `index.php`
In `index.php`, replace the direct `require __DIR__ . '/views/...';` inside `switch ($page)` with your controller:

```php
    case 'login':
        require_once __DIR__ . '/controllers/LoginController.php';
        $controller = new LoginController();
        $controller->handle();
        break;
```

Also update `case 'logout':` to destroy the PHP session (`session_unset(); session_destroy();`) before redirecting to `index.php?page=login`.

### Step C: Display Validation Messages Safely in `views/*.php`
Use `isset()` / `!empty()` so the page never throws undefined-variable warnings, and always wrap echoed values in `htmlspecialchars()`:

```php
<?php if (!empty($errors)): ?>
  <div class="status-banner status-error" role="alert">
    <?php echo htmlspecialchars(implode(' ', $errors)); ?>
  </div>
<?php elseif (!empty($success)): ?>
  <div class="status-banner status-success" role="status">
    <?php echo htmlspecialchars($success); ?>
  </div>
<?php endif; ?>
```

For sticky form fields (keeping what the user typed after an error):
```php
value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
```

### Step D: Let Forms Submit to PHP (Updating `js/*.js`)
Right now, the JavaScript files call `event.preventDefault()` on forms so they stay in the browser without a backend. When you are ready to test PHP validation on a form:
1. Remove or comment out `event.preventDefault()` in that page's `js/*.js` file (for example, in `js/login.js`, `js/register.js`, `js/profile-settings.js`, `js/host-dashboard.js`, `js/guide-dashboard.js`, `js/admin-dashboard.js`, or `js/index.js`).
2. **Keep these 3 JavaScript features in `js/traveler-dashboard.js`:**
   - **Smart Itinerary Builder** (DOM manipulation to add/remove items)
   - **Split Cost Calculator** (live client-side division by participants)
   - **AJAX Booking Negotiation** (later, replace the local DOM append with `fetch('index.php?page=traveler-dashboard', { method: 'POST', body: formData })` so messages submit without reloading the page).

---

## 5. PHP Form Validation Rules for Every Form

All `<form>` tags and input `name="..."` attributes are already added inside `views/*.php`. Use the exact `name` keys below in `$_GET`, `$_POST`, and `$_FILES`.

---

### Form 1: Homepage Search Bar — `views/home.php` (`#homeSearchForm`)
* **Controller:** `controllers/HomeController.php`
* **Method / Action:** `GET` → `index.php` (includes `<input type="hidden" name="page" value="home" />`)
* **Inputs & Validation Rules:**
  1. `$_GET['destination']` (optional): `trim()`, max `100` chars; allow letters, spaces, commas, hyphens.
  2. `$_GET['date']` (optional): if not empty, validate `YYYY-MM-DD` format using `DateTime::createFromFormat('Y-m-d', $date)` and reject past dates if needed.
  3. `$_GET['category']` (optional): must be in whitelist `['all', 'Homestay', 'Local tour']`. Default to `'all'` if invalid.

---

### Form 2: Login Form — `views/login.php` (`#loginForm`)
* **Controller:** `controllers/LoginController.php`
* **Method / Action:** `POST` → `index.php?page=login`
* **Inputs & Validation Rules:**
  1. `$_POST['email']`: required (`!== ''`), must pass `filter_var($email, FILTER_VALIDATE_EMAIL)`.
  2. `$_POST['password']`: required (`!== ''`). *(Note: do not trim passwords; check `strlen($password) > 0`.)*
  3. `$_POST['remember']`: optional checkbox (`isset($_POST['remember'])`).

---

### Form 3: Registration Form — `views/register.php` (`#registerForm`)
* **Controller:** `controllers/RegisterController.php`
* **Method / Action:** `POST` → `index.php?page=register`
* **Inputs & Validation Rules:**
  1. `$_POST['full_name']`: required, `trim()`, length between `2` and `100` characters, letters/spaces/dots/hyphens only (`preg_match("/^[a-zA-Z\s.\-]+$/", $fullName)`).
  2. `$_POST['email']`: required, must pass `filter_var($email, FILTER_VALIDATE_EMAIL)`. *(Later in Phase 2: check uniqueness in `USER` table.)*
  3. `$_POST['role']`: required, strict whitelist `in_array($role, ['Traveler', 'Host', 'Guide'], true)` — **never** allow `'Admin'` via public registration.
  4. `$_POST['password']`: required, minimum `8` characters (`strlen($password) >= 8`).
  5. `$_POST['confirm_password']`: required, must strictly equal `$_POST['password']` (`$password === $confirmPassword`).

---

### Form 4: Manage Profile Information — `views/profile-settings.php` (`#profileInfoForm`)
* **Controller:** `controllers/ProfileController.php`
* **Method / Action / Enctype:** `POST` → `index.php?page=profile-settings` (`enctype="multipart/form-data"`)
* **Trigger check:** `($_POST['form_type'] ?? '') === 'profile_info'`
* **Inputs & Validation Rules:**
  1. `$_FILES['profile_photo']` (optional — check if `$_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE`):
     - Check upload error === `UPLOAD_ERR_OK`.
     - Check file size `<= 2 * 1024 * 1024` (2 MB max).
     - Validate real MIME type with `finfo_file()` / `mime_content_type()` allowing only `image/jpeg` and `image/png`, and check extension (`jpg`, `jpeg`, `png`).
  2. `$_POST['full_name']`: required, `2–100` characters, valid name characters.
  3. `$_POST['email']`: required, valid `FILTER_VALIDATE_EMAIL`.
  4. `$_POST['phone']`: required, `trim()`, valid phone format (e.g., Bangladeshi format `preg_match('/^\+?[\d\s\-]{10,16}$/', $phone)`).

---

### Form 5: Change / Reset Password — `views/profile-settings.php` (`#changePasswordForm`)
* **Controller:** `controllers/ProfileController.php`
* **Method / Action:** `POST` → `index.php?page=profile-settings`
* **Trigger check:** `($_POST['form_type'] ?? '') === 'change_password'`
* **Inputs & Validation Rules:**
  1. `$_POST['current_password']`: required (`!== ''`). *(Phase 2: verify with `password_verify()`.)*
  2. `$_POST['new_password']`: required, minimum `8` characters, and must be different from `current_password`.
  3. `$_POST['confirm_new_password']`: required, must strictly match `$_POST['new_password']`.

---

### Form 6: Smart Itinerary Builder — `views/traveler-dashboard.php` (`#addItineraryForm`)
* **Controller:** `controllers/TravelerController.php`
* **Method / Action:** `POST` → `index.php?page=traveler-dashboard`
* **Trigger check:** `($_POST['form_type'] ?? '') === 'add_itinerary'`
* **Inputs & Validation Rules:**
  1. `$_POST['saved_listing']`: required (`!== ''`); if splitting by `'|'` (`Title|Type|Meta|Price`), verify it has 4 parts and price is numeric `> 0`.
  2. `$_POST['day_number']`: required, valid integer (`filter_var(..., FILTER_VALIDATE_INT)`) between `1` and `14`.

---

### Form 7: AJAX Booking Negotiation — `views/traveler-dashboard.php` (`#ajaxNegotiationForm`)
* **Controller:** `controllers/TravelerController.php`
* **Method / Action:** `POST` → `index.php?page=traveler-dashboard` (can also return JSON when called via `fetch()`)
* **Trigger check:** `($_POST['form_type'] ?? '') === 'send_negotiation'`
* **Inputs & Validation Rules:**
  1. `$_POST['message']`: required, `trim()`, length between `1` and `500` characters.
  2. `$_POST['offer_price']`: required, numeric (`is_numeric()`), greater than or equal to `500` (and within a reasonable upper bound such as `<= 100000`).

---

### Form 8: Add Homestay Listing & Upload Place Photos — `views/host-dashboard.php` (`#addHomestayListingForm`)
* **Controller:** `controllers/HostController.php`
* **Method / Action / Enctype:** `POST` → `index.php?page=host-dashboard` (`enctype="multipart/form-data"`)
* **Trigger check:** `($_POST['form_type'] ?? '') === 'add_homestay_listing'`
* **Inputs & Validation Rules:**
  1. `$_POST['homestay_title']`: required, `trim()`, length between `3` and `120` characters.
  2. `$_POST['homestay_location']`: required, `trim()`, length between `3` and `120` characters.
  3. `$_POST['base_price']`: required, numeric (`is_numeric()`), between `500` and `50000` (`৳`).
  4. `$_FILES['homestay_photos']` (multiple files via `name="homestay_photos[]"`): required (at least 1 photo uploaded); for every uploaded photo:
     - Check `error === UPLOAD_ERR_OK`.
     - Max `5 * 1024 * 1024` (5 MB per file).
     - Allowed real MIME types (`finfo_file()` / `mime_content_type()`): `image/jpeg`, `image/png`.
  5. `$_POST['homestay_description']`: required, `trim()`, length between `20` and `1500` characters.

---

### Form 9: Dynamic Seasonal Pricing — `views/host-dashboard.php` (`#seasonalPricingForm`)
* **Controller:** `controllers/HostController.php`
* **Method / Action:** `POST` → `index.php?page=host-dashboard`
* **Trigger check:** `($_POST['form_type'] ?? '') === 'seasonal_pricing'`
* **Inputs & Validation Rules:**
  1. `$_POST['homestay_listing']`: required, must match one of the host's valid listings (e.g., `['Srimangal Green Homestay', "Cox's Bazar Sea Breeze Villa"]`).
  2. `$_POST['season_type']`: required, whitelist `['Weekend', 'Holiday', 'Custom Dates']`.
  3. `$_POST['price_per_night']`: required, numeric (`is_numeric()`), between `500` and `50000` (`৳`).
  4. `$_POST['start_date']`: required, valid `MM/DD/YYYY` date via `DateTime::createFromFormat('m/d/Y', $startDate)`.
  5. `$_POST['end_date']`: required, valid `MM/DD/YYYY` date, and must be on or after `start_date` (`$end >= $start`).

---

### Form 10: Custom Tour Bidding — `views/guide-dashboard.php` (`#submitTourBidForm`)
* **Controller:** `controllers/GuideController.php`
* **Method / Action:** `POST` → `index.php?page=guide-dashboard`
* **Trigger check:** `($_POST['form_type'] ?? '') === 'submit_bid'`
* **Inputs & Validation Rules:**
  1. `$_POST['selected_tour_request']`: required (`!== ''`, automatically updated by `js/guide-dashboard.js` when clicking a row).
  2. `$_POST['proposed_price']`: required, numeric, between `500` and `50000` (`৳`).
  3. `$_POST['proposed_itinerary']`: required, `trim()`, length between `20` and `2000` characters.

---

### Form 11: Guide Portfolio & Verification — `views/guide-dashboard.php` (`#guidePortfolioForm`)
* **Controller:** `controllers/GuideController.php`
* **Method / Action / Enctype:** `POST` → `index.php?page=guide-dashboard` (`enctype="multipart/form-data"`)
* **Trigger check:** `($_POST['form_type'] ?? '') === 'guide_portfolio'`
* **Inputs & Validation Rules:**
  1. `$_POST['guiding_experience']`: required, `trim()`, length between `20` and `1500` characters.
  2. `$_FILES['tour_photos']` (multiple files via `name="tour_photos[]"`): optional or required per submission; for every uploaded file:
     - Check `error === UPLOAD_ERR_OK`.
     - Max `5 * 1024 * 1024` (5 MB per file).
     - Allowed real MIME types: `image/jpeg`, `image/png`.
  3. `$_FILES['tourism_certificate']` (single file): if uploaded (or required on first submit):
     - Check `error === UPLOAD_ERR_OK`.
     - Max `5 * 1024 * 1024` (5 MB).
     - Allowed real MIME types: `application/pdf`, `image/jpeg`, `image/png`.

---

### Form 12: Platform Commission Management — `views/admin-dashboard.php` (`#commissionForm`)
* **Controller:** `controllers/AdminController.php`
* **Method / Action:** `POST` → `index.php?page=admin-dashboard`
* **Trigger check:** `($_POST['form_type'] ?? '') === 'update_commission'`
* **Inputs & Validation Rules:**
  1. `$_POST['commission_rate']`: required, numeric (`is_numeric()`), between `0` and `50` (`0 <= $rate <= 50`).

---

### Dashboard Update & Delete Action Buttons (Wrap in Mini `<form method="POST">` When Wiring Backend)
These dashboard update and CRUD delete buttons are currently interactive `<button>` / `<select>` controls handled by JS. When you implement their PHP controllers, wrap each action in a small `<form method="POST">` with a hidden record ID and validate its whitelist values in PHP:
1. **Traveler Itinerary Delete (`views/traveler-dashboard.php`):** validate `itinerary_item_id` (int `> 0`) and `action === 'delete_itinerary_item'`.
2. **Host Listings, Seasonal Rules, Booking Requests & Instant Booking (`views/host-dashboard.php`):**
   - Booking requests & mode: validate `booking_id` (int `> 0`), `action` in `['accept', 'reject']`, and `booking_mode` in `['instant', 'manual']`.
   - CRUD Delete buttons: validate `listing_id` (int `> 0`) for `action === 'delete_listing'`, and `rule_id` (int `> 0`) for `action === 'delete_seasonal_rule'`.
3. **Guide Submitted Bids & Tour Progress Tracker (`views/guide-dashboard.php`):**
   - Tour progress update: validate `progress_id` (int `> 0`) and `status` in `['Scheduled', 'In Progress', 'Completed']`.
   - CRUD Delete buttons: validate `bid_id` (int `> 0`) for `action === 'withdraw_bid'`, and `progress_id` (int `> 0`) for `action === 'delete_tour_progress'`.
4. **Admin Verification & Dispute Management (`views/admin-dashboard.php`):**
   - Verification actions: validate `submission_id` (int `> 0`), `submission_type` in `['host_listing', 'guide_certificate', 'tour_package']`, and `action` in `['approve', 'reject', 'delete']`.
   - Dispute actions: validate `dispute_id` (non-empty) and `resolution` in `['refund_traveler', 'payout_host', 'delete_dispute']`.

---

## 6. Files to Create Later (Phase 2 — Database & Models Roadmap)

Once all PHP form validations are complete and tested, add the database layer:

1. **`config/database.php`** — Create MySQL connection (`mysqli` or `PDO`) pointing to your `localnest_db` database.
2. **Database Schema (`sql/localnest.sql` or phpMyAdmin)** — Create tables matching the ER Diagram: `USER`, `HOMESTAY`, `SEASONAL_PRICE`, `TOUR_PACKAGE`, `GUIDE_PORTFOLIO`, `BOOKING`, `MESSAGE`, `ITINERARY`, `ITINERARY_ITEM`, `TOUR_REQUEST_BID`, `TOUR_PROGRESS`, `COMPLAINT`, `COMMISSION`, and `EARNING_RECORD`.
3. **Model Classes inside `models/`** (only SQL queries, using prepared statements):
   - `models/UserModel.php` — `findByEmail()`, `createUser()`, `updateProfile()`, `updatePassword()`
   - `models/HomestayModel.php` — `getApprovedListings()`, `createListing()`, `deleteListing()`, `addSeasonalPrice()`, `deleteSeasonalPrice()`, `updateBookingMode()`
   - `models/TourModel.php` — `getApprovedTours()`, `submitTourBid()`, `withdrawTourBid()`, `updateTourProgress()`, `deleteTourProgress()`, `saveGuidePortfolio()`
   - `models/BookingModel.php` — `saveItinerary()`, `deleteItineraryItem()`, `saveNegotiationMessage()`, `updateBookingStatus()`, `getHostEarningsSummary()`
   - `models/AdminModel.php` — `updateCommissionRate()`, `updateVerificationStatus()`, `deleteVerification()`, `resolveDispute()`, `deleteDispute()`
4. **`uploads/` Folders** — Create `uploads/profiles/`, `uploads/homestays/`, `uploads/tours/`, and `uploads/certificates/` for `move_uploaded_file()` in `ProfileController`, `HostController`, and `GuideController` (and ignore uploaded user files in `.gitignore` if needed).
5. **Role-Based Access Control (RBAC)** — At the top of `TravelerController`, `HostController`, `GuideController`, `AdminController`, and `ProfileController`, check `$_SESSION['user_id']` and `$_SESSION['role']` before rendering any dashboard.
