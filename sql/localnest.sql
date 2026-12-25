-- ============================================================================
-- Local Nest - MySQL Database Schema & Initial Bangladeshi Seed Data
-- Course: CSC 3215 Web Technologies (AIUB)
-- Import in phpMyAdmin (SQL tab) or let config/database.php auto-initialize it.
-- Default password for all demo accounts: password
-- ============================================================================

CREATE DATABASE IF NOT EXISTS localnest_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE localnest_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL DEFAULT '+880 1711-000000',
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Traveler', 'Host', 'Guide', 'Admin') NOT NULL DEFAULT 'Traveler',
  profile_photo VARCHAR(255) DEFAULT NULL,
  instant_booking TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS homestays (
  id INT AUTO_INCREMENT PRIMARY KEY,
  host_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  base_price DECIMAL(10,2) NOT NULL,
  description TEXT NOT NULL,
  photo_path VARCHAR(255) DEFAULT NULL,
  photo_count INT NOT NULL DEFAULT 1,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS homestay_photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  homestay_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (homestay_id) REFERENCES homestays(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS seasonal_prices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  host_id INT NOT NULL,
  homestay_title VARCHAR(150) NOT NULL,
  season_type ENUM('Weekend', 'Holiday', 'Custom Dates') NOT NULL,
  price_per_night DECIMAL(10,2) NOT NULL,
  start_date VARCHAR(30) NOT NULL,
  end_date VARCHAR(30) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tour_packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  duration_label VARCHAR(80) NOT NULL DEFAULT 'Half day · group price',
  photo_path VARCHAR(255) DEFAULT NULL,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Approved',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(20) NOT NULL,
  host_id INT NOT NULL,
  guest_name VARCHAR(100) NOT NULL,
  guest_count INT NOT NULL DEFAULT 2,
  homestay_title VARCHAR(150) NOT NULL,
  checkin_date VARCHAR(30) NOT NULL,
  checkout_date VARCHAR(30) NOT NULL,
  nights INT NOT NULL DEFAULT 2,
  negotiated_price DECIMAL(10,2) NOT NULL,
  status ENUM('Pending', 'Confirmed', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS itinerary_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT NOT NULL,
  day_number INT NOT NULL DEFAULT 1,
  title VARCHAR(150) NOT NULL,
  item_type ENUM('Homestay', 'Tour') NOT NULL,
  details VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS negotiation_conversations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT NOT NULL,
  partner_id INT NOT NULL,
  partner_name VARCHAR(100) NOT NULL,
  partner_initials VARCHAR(10) NOT NULL,
  partner_role VARCHAR(30) NOT NULL,
  listing_title VARCHAR(150) NOT NULL,
  listing_meta VARCHAR(150) NOT NULL,
  listed_price DECIMAL(10,2) NOT NULL,
  latest_offer DECIMAL(10,2) DEFAULT NULL,
  offered_by ENUM('traveler', 'partner') DEFAULT NULL,
  offer_status ENUM('Open', 'Pending Offer', 'Settled') NOT NULL DEFAULT 'Open',
  settled_price DECIMAL(10,2) DEFAULT NULL,
  last_preview VARCHAR(255) NOT NULL,
  last_time VARCHAR(30) NOT NULL,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (partner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS negotiation_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conversation_id INT NOT NULL,
  sender_type ENUM('traveler', 'partner') NOT NULL,
  sender_label VARCHAR(80) NOT NULL,
  message_text TEXT NOT NULL,
  offer_price DECIMAL(10,2) DEFAULT NULL,
  sent_time VARCHAR(40) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversation_id) REFERENCES negotiation_conversations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tour_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_name VARCHAR(100) NOT NULL,
  destination VARCHAR(150) NOT NULL,
  preferred_date VARCHAR(40) NOT NULL,
  group_label VARCHAR(40) NOT NULL,
  budget DECIMAL(10,2) NOT NULL,
  default_offer_price DECIMAL(10,2) NOT NULL,
  suggested_itinerary TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tour_bids (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL,
  traveler_name VARCHAR(100) NOT NULL,
  destination VARCHAR(150) NOT NULL,
  tour_date VARCHAR(40) NOT NULL,
  proposed_price DECIMAL(10,2) NOT NULL,
  proposed_itinerary TEXT NOT NULL,
  status ENUM('Pending', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tour_progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL,
  tour_title VARCHAR(150) NOT NULL,
  traveler_name VARCHAR(100) NOT NULL,
  tour_date VARCHAR(40) NOT NULL,
  status ENUM('Scheduled', 'In Progress', 'Completed') NOT NULL DEFAULT 'Scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS guide_portfolios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL UNIQUE,
  guiding_experience TEXT NOT NULL,
  photo_count INT NOT NULL DEFAULT 3,
  certificate_name VARCHAR(255) NOT NULL DEFAULT 'tourism-certificate.pdf',
  certificate_path VARCHAR(255) DEFAULT NULL,
  verification_status ENUM('Verified', 'Pending', 'Rejected') NOT NULL DEFAULT 'Verified',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS platform_settings (
  setting_key VARCHAR(50) PRIMARY KEY,
  setting_value VARCHAR(100) NOT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS verifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  submission_type VARCHAR(60) NOT NULL,
  item_title VARCHAR(150) NOT NULL,
  submitted_by VARCHAR(100) NOT NULL,
  submitted_date VARCHAR(40) NOT NULL,
  preview_label VARCHAR(100) NOT NULL,
  file_summary VARCHAR(100) NOT NULL,
  preview_file_path VARCHAR(255) DEFAULT NULL,
  related_homestay_id INT DEFAULT NULL,
  related_guide_id INT DEFAULT NULL,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS disputes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dispute_code VARCHAR(20) NOT NULL UNIQUE,
  booking_code VARCHAR(20) NOT NULL,
  listing_title VARCHAR(150) NOT NULL,
  booking_dates VARCHAR(80) NOT NULL,
  booking_total DECIMAL(10,2) NOT NULL,
  traveler_name VARCHAR(100) NOT NULL,
  partner_name VARCHAR(100) NOT NULL,
  partner_role VARCHAR(30) NOT NULL DEFAULT 'Host',
  complaint_title VARCHAR(150) NOT NULL,
  complaint_desc TEXT NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Under review',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dispute_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dispute_id INT NOT NULL,
  author_label VARCHAR(100) NOT NULL,
  sent_time VARCHAR(40) NOT NULL,
  message_text TEXT NOT NULL,
  FOREIGN KEY (dispute_id) REFERENCES disputes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================================
-- SEED DATA (Password for all users below is: password)
-- ============================================================================

INSERT INTO users (id, full_name, email, phone, password_hash, role, instant_booking) VALUES
  (1, 'MD. Akimul Islam', 'akimul.islam@example.com', '+880 1711-234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Traveler', 0),
  (2, 'Meherunnissa Ponni', 'meherunnissa.ponni@example.com', '+880 1812-345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Host', 0),
  (3, 'Jemam Bin Islam', 'jemam.islam@example.com', '+880 1913-456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guide', 0),
  (4, 'Rafid Tahasin', 'rafid.tahasin@example.com', '+880 1614-567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 0),
  (5, 'Farzana Rahman', 'farzana.rahman@example.com', '+880 1715-678901', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Host', 0),
  (6, 'Mahmudul Hasan', 'mahmudul.hasan@example.com', '+880 1816-789012', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guide', 0);

INSERT INTO homestays (id, host_id, title, location, base_price, description, photo_path, photo_count, status) VALUES
  (1, 2, 'Srimangal Tea Garden Cottage', 'Srimangal, Sylhet', 2200.00, 'Peaceful family cottage surrounded by lush green tea estates in Srimangal.', NULL, 6, 'Approved'),
  (2, 2, 'Srimangal Green Homestay', 'Srimangal, Sylhet', 1500.00, 'Welcoming eco-friendly homestay close to Lawachara National Park and tea gardens.', NULL, 6, 'Approved'),
  (3, 2, 'Cox''s Bazar Sea Breeze Villa', 'Inani Beach, Cox''s Bazar', 2500.00, 'Coastal homestay villa near Inani Coral Beach with sea-view balcony and home-cooked meals.', NULL, 4, 'Pending'),
  (4, 5, 'Sajek Cloud View Eco Stay', 'Sajek Valley, Rangamati', 1800.00, 'Wooden hillside eco cottage overlooking sunrise clouds at Konglak and Ruilui Para.', NULL, 5, 'Approved'),
  (5, 5, 'Kaptai Lakefront Family Homestay', 'Kaptai, Rangamati', 2000.00, 'Quiet lakefront home offering boat rides, local hill cuisine, and spacious family rooms.', NULL, 4, 'Approved');

INSERT INTO seasonal_prices (id, host_id, homestay_title, season_type, price_per_night, start_date, end_date) VALUES
  (1, 2, 'Srimangal Green Homestay', 'Weekend', 1800.00, '10/01/2026', '11/30/2026'),
  (2, 2, 'Srimangal Green Homestay', 'Holiday', 2200.00, '12/24/2026', '12/31/2026');

INSERT INTO tour_packages (id, guide_id, title, location, price, duration_label, status) VALUES
  (1, 3, 'Old Dhaka Heritage & Food Walk', 'Old Dhaka, Dhaka', 800.00, 'Evening · group price', 'Approved'),
  (2, 6, 'Nilgiri & Chimbuk Hill Sunrise Trek', 'Bandarban, Chattogram', 1200.00, 'Morning · group price', 'Approved'),
  (3, 3, 'Ratargul Swamp Forest Boat Tour', 'Gowainghat, Sylhet', 1500.00, 'Half day · group price', 'Approved');

INSERT INTO bookings (id, booking_code, host_id, guest_name, guest_count, homestay_title, checkin_date, checkout_date, nights, negotiated_price, status) VALUES
  (1, 'BK-2091', 2, 'Tanvir Ahmed', 2, 'Srimangal Green Homestay', 'Oct 25, 2026', 'Oct 28, 2026', 2, 2800.00, 'Pending'),
  (2, 'BK-2092', 2, 'Nusrat Jahan', 2, 'Srimangal Green Homestay', 'Oct 29, 2026', 'Nov 1, 2026', 2, 3000.00, 'Pending'),
  (3, 'BK-2093', 2, 'Farhan Sadik', 2, 'Srimangal Green Homestay', 'Nov 4, 2026', 'Nov 6, 2026', 2, 2400.00, 'Pending');

INSERT INTO itinerary_items (id, traveler_id, day_number, title, item_type, details, price) VALUES
  (1, 1, 1, 'Srimangal Green Homestay', 'Homestay', '2 nights · entire stay', 2400.00),
  (2, 1, 2, 'Lawachara Rainforest Trail', 'Tour', 'Half day · group price', 1200.00),
  (3, 1, 3, 'Surma Riverside Guesthouse', 'Homestay', '1 night · entire stay', 1600.00),
  (4, 1, 3, 'Sylheti Seven-Layer Tea & Food Tour', 'Tour', 'Evening · group price', 800.00);

INSERT INTO negotiation_conversations (id, traveler_id, partner_id, partner_name, partner_initials, partner_role, listing_title, listing_meta, listed_price, latest_offer, offered_by, offer_status, settled_price, last_preview, last_time) VALUES
  (1, 1, 2, 'Meherunnissa Ponni', 'MP', 'Host', 'Srimangal Green Homestay', 'Srimangal Green Homestay · 2 nights · 4 guests', 2400.00, NULL, NULL, 'Open', NULL, 'Happy to consider an offer.', '10:24'),
  (2, 1, 3, 'Jemam Bin Islam', 'JI', 'Guide', 'Lawachara Rainforest Trail', 'Lawachara Rainforest Trail · Half day · 4 travelers', 1200.00, NULL, NULL, 'Open', NULL, 'We can start at 8 AM.', '09:45'),
  (3, 1, 5, 'Farzana Rahman', 'FR', 'Host', 'Surma Riverside Guesthouse', 'Surma Riverside Guesthouse · 1 night · 4 guests', 1600.00, NULL, NULL, 'Open', NULL, 'Your group is welcome!', 'Yesterday');

INSERT INTO negotiation_messages (conversation_id, sender_type, sender_label, message_text, offer_price, sent_time) VALUES
  (1, 'traveler', 'MD. Akimul Islam', 'Hi Meherunnissa! We are planning a two-night stay in Srimangal for 4 guests. Is there any flexibility on the price?', NULL, '10:20 AM'),
  (1, 'partner', 'Meherunnissa Ponni', 'Hi Akimul! Yes, the listed total is ৳2,400 for your group. I am happy to consider an offer for the two nights.', NULL, '10:24 AM'),
  (2, 'traveler', 'MD. Akimul Islam', 'Hello Jemam! Can we book the Lawachara Rainforest morning trail for 4 people?', NULL, '09:30 AM'),
  (2, 'partner', 'Jemam Bin Islam', 'Sure! We can start at 8 AM from your homestay gate.', NULL, '09:45 AM'),
  (3, 'traveler', 'MD. Akimul Islam', 'Hi Farzana! Is Surma Riverside Guesthouse available for 1 night next weekend?', NULL, 'Yesterday'),
  (3, 'partner', 'Farzana Rahman', 'Yes, it is available. Your group is welcome!', NULL, 'Yesterday');

INSERT INTO tour_requests (id, traveler_name, destination, preferred_date, group_label, budget, default_offer_price, suggested_itinerary) VALUES
  (1, 'Tasnim Zara', 'Srimangal, Sylhet', 'Oct 28, 2026', '4 travelers', 2000.00, 1800.00, '8:00 AM hotel pickup in Srimangal. Guided Lawachara National Park trail walk, a visit to Madhabpur Lake & Finlay Tea Estate, and traditional lunch at a local restaurant. Return by 3:00 PM. Includes private Chander Gari transport, guiding, and entry fees for 4 travelers.'),
  (2, 'Tanvir Ahmed', 'Inani Beach, Cox''s Bazar', 'Oct 30, 2026', '2 travelers', 1500.00, 1350.00, '2:00 PM hotel pickup in Cox''s Bazar. Scenic Marine Drive tour to Himchari Waterfall and Inani Coral Beach, sunset photography stop, and fresh seafood dinner by the beach. Return by 8:30 PM.'),
  (3, 'Nusrat Jahan', 'Sajek Valley, Rangamati', 'Nov 2, 2026', '6 travelers', 3000.00, 2750.00, '5:00 AM private Chander Gari pickup for 6 travelers from Khagrachari. Konglak Para sunrise viewpoint, Ruilui Para heritage walk, and Hazachora Waterfall visit. Return by 2:30 PM.');

INSERT INTO tour_bids (id, guide_id, traveler_name, destination, tour_date, proposed_price, proposed_itinerary, status) VALUES
  (1, 3, 'Mahmudul Hasan', 'Bandarban, Chattogram', 'Nov 5, 2026', 2400.00, 'Full-day Nilgiri and Boga Lake guided trek with local transport.', 'Pending'),
  (2, 3, 'Rafiqul Islam', 'Ratargul, Sylhet', 'Nov 8, 2026', 1600.00, 'Country boat tour through Ratargul freshwater swamp forest and watchtower.', 'Pending');

INSERT INTO tour_progress (id, guide_id, tour_title, traveler_name, tour_date, status) VALUES
  (1, 3, 'Lawachara Rainforest Trail', 'MD. Akimul Islam', 'Oct 25, 2026', 'Scheduled'),
  (2, 3, 'Ratargul & Bisnakandi Boat Tour', 'Farhan Sadik', 'Oct 23, 2026', 'In Progress'),
  (3, 3, 'Sylheti Seven-Layer Tea & Food Tour', 'Sadia Afrin', 'Oct 21, 2026', 'Completed');

INSERT INTO guide_portfolios (id, guide_id, guiding_experience, photo_count, certificate_name, verification_status) VALUES
  (1, 3, 'Local guide in Sylhet & Chattogram Hill Tracts since 2019. I lead rainforest walks, tea estate tours, and heritage food trails across Bangladesh, guiding in Bangla and English.', 3, 'tourism-certificate.pdf', 'Verified');

INSERT INTO platform_settings (setting_key, setting_value) VALUES
  ('commission_rate', '10');

INSERT INTO verifications (id, submission_type, item_title, submitted_by, submitted_date, preview_label, file_summary, related_homestay_id, related_guide_id, status) VALUES
  (1, 'Host Listing', 'Cox''s Bazar Sea Breeze Villa', 'Meherunnissa Ponni', 'Oct 23, 2026', 'View listing photos', '4 photos · JPG', 3, NULL, 'Pending'),
  (2, 'Guide Certificate', 'Tourism certification', 'Jemam Bin Islam', 'Oct 23, 2026', 'View certificate', 'tourism-certificate.pdf', NULL, 3, 'Pending'),
  (3, 'Tour Package', 'Ratargul & Bisnakandi Boat Tour', 'Mahmudul Hasan', 'Oct 22, 2026', 'View itinerary & photos', '1 PDF · 4 photos', NULL, 6, 'Pending');

INSERT INTO disputes (id, dispute_code, booking_code, listing_title, booking_dates, booking_total, traveler_name, partner_name, partner_role, complaint_title, complaint_desc, status) VALUES
  (1, 'DSP-1042', 'BK-2081', 'Srimangal Green Homestay', 'Oct 20–22, 2026', 2400.00, 'Tanvir Ahmed', 'Meherunnissa Ponni', 'Host', 'Airport pickup not provided', 'Traveler requests ৳500 for a taxi. Host is reviewing the updated arrival time and driver records.', 'Under review'),
  (2, 'DSP-1041', 'BK-2074', 'Lawachara Rainforest Trail', 'Oct 18, 2026', 1200.00, 'Nusrat Jahan', 'Jemam Bin Islam', 'Guide', 'Tour itinerary changed', 'Heavy rain closed one trail section, so traveler requested a partial refund for the shortened route.', 'Under review'),
  (3, 'DSP-1039', 'BK-2068', 'Nilgiri & Chimbuk Hill Sunrise Trek', 'Oct 15, 2026', 1500.00, 'Tasnim Zara', 'Mahmudul Hasan', 'Guide', 'Cancellation fee questioned', 'Traveler rescheduled 24 hours ahead due to transport delay and asked to waive the fee.', 'Under review');

INSERT INTO dispute_messages (dispute_id, author_label, sent_time, message_text) VALUES
  (1, 'Tanvir Ahmed · Traveler', 'Oct 22 · 09:15', 'Our ৳2,400 booking included airport pickup, but no driver arrived. We paid ৳500 for a taxi. Could you reimburse that cost?'),
  (1, 'Meherunnissa Ponni · Host', 'Oct 22 · 10:02', 'I arranged a driver for 14:00. The flight arrived later than the time shared. Please send your arrival time and taxi receipt so we can review.'),
  (1, 'Tanvir Ahmed · Traveler', 'Oct 22 · 10:18', 'Attached flight delay notice and ৳500 airport taxi receipt for review.'),
  (1, 'Meherunnissa Ponni · Host', 'Oct 22 · 10:40', 'Thank you, I have asked Admin support to help mediate the airport transfer fee.'),
  (2, 'Nusrat Jahan · Traveler', 'Oct 18 · 16:10', 'We could not visit the second viewpoint because of trail closure. Can we adjust the tour total?'),
  (2, 'Jemam Bin Islam · Guide', 'Oct 18 · 16:45', 'Forest department closed that trail for safety, so we added the tea garden stop instead. Happy to follow Admin guidance.'),
  (3, 'Tasnim Zara · Traveler', 'Oct 15 · 08:20', 'Our bus was delayed by highway traffic and we notified the guide the evening before.'),
  (3, 'Mahmudul Hasan · Guide', 'Oct 15 · 09:05', 'Chander Gari transport had already been booked in advance, so requesting Admin review on fair split.');
