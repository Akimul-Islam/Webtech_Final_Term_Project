-- Local Nest database schema (import once in phpMyAdmin)
-- Demo login password for the 4 accounts below: password

DROP DATABASE IF EXISTS localnest_db;
CREATE DATABASE localnest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE localnest_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL DEFAULT '+880 1700-000000',
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Traveler', 'Host', 'Guide', 'Admin') NOT NULL DEFAULT 'Traveler',
  instant_booking TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE homestays (
  id INT AUTO_INCREMENT PRIMARY KEY,
  host_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  base_price DECIMAL(10,2) NOT NULL,
  description TEXT NOT NULL,
  photo_path VARCHAR(255) DEFAULT NULL,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE seasonal_prices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  homestay_id INT NOT NULL,
  host_id INT NOT NULL,
  season_type ENUM('Weekend', 'Holiday', 'Custom Dates') NOT NULL,
  price_per_night DECIMAL(10,2) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (homestay_id) REFERENCES homestays(id) ON DELETE CASCADE,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tour_packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  duration_label VARCHAR(80) NOT NULL DEFAULT 'Full day',
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tour_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT NOT NULL,
  destination VARCHAR(150) NOT NULL,
  preferred_date DATE NOT NULL,
  group_size INT NOT NULL DEFAULT 2,
  budget DECIMAL(10,2) NOT NULL,
  notes TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tour_bids (
  id INT AUTO_INCREMENT PRIMARY KEY,
  request_id INT NOT NULL,
  guide_id INT NOT NULL,
  proposed_price DECIMAL(10,2) NOT NULL,
  proposed_itinerary TEXT NOT NULL,
  status ENUM('Pending', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (request_id) REFERENCES tour_requests(id) ON DELETE CASCADE,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tour_progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL,
  traveler_name VARCHAR(100) NOT NULL,
  tour_title VARCHAR(150) NOT NULL,
  tour_date DATE NOT NULL,
  status ENUM('Scheduled', 'In Progress', 'Completed') NOT NULL DEFAULT 'Scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE guide_portfolios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  guide_id INT NOT NULL UNIQUE,
  guiding_experience TEXT NOT NULL,
  certificate_path VARCHAR(255) DEFAULT NULL,
  verification_status ENUM('Pending', 'Verified', 'Rejected') NOT NULL DEFAULT 'Pending',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE itinerary_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT NOT NULL,
  day_number INT NOT NULL DEFAULT 1,
  listing_type ENUM('Homestay', 'Tour') NOT NULL,
  listing_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE negotiation_conversations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT NOT NULL,
  partner_id INT NOT NULL,
  partner_role ENUM('Host', 'Guide') NOT NULL,
  listing_type ENUM('Homestay', 'Tour') NOT NULL,
  listing_id INT NOT NULL,
  listing_title VARCHAR(150) NOT NULL,
  listed_price DECIMAL(10,2) NOT NULL,
  latest_offer DECIMAL(10,2) DEFAULT NULL,
  offer_status ENUM('Open', 'Settled') NOT NULL DEFAULT 'Open',
  settled_price DECIMAL(10,2) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (partner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE negotiation_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conversation_id INT NOT NULL,
  sender_id INT NOT NULL,
  message_text TEXT NOT NULL,
  offer_price DECIMAL(10,2) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversation_id) REFERENCES negotiation_conversations(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  host_id INT NOT NULL,
  traveler_id INT NOT NULL,
  homestay_title VARCHAR(150) NOT NULL,
  checkin_date DATE NOT NULL,
  checkout_date DATE NOT NULL,
  negotiated_price DECIMAL(10,2) NOT NULL,
  status ENUM('Pending', 'Confirmed', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE verifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  submission_type VARCHAR(60) NOT NULL,
  item_title VARCHAR(150) NOT NULL,
  submitted_by VARCHAR(100) NOT NULL,
  file_path VARCHAR(255) DEFAULT NULL,
  related_type ENUM('homestay', 'tour', 'guide') NOT NULL,
  related_id INT NOT NULL,
  status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE disputes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_ref VARCHAR(30) NOT NULL,
  traveler_name VARCHAR(100) NOT NULL,
  partner_name VARCHAR(100) NOT NULL,
  complaint_title VARCHAR(150) NOT NULL,
  complaint_desc TEXT NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'Under review',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE platform_settings (
  setting_key VARCHAR(50) PRIMARY KEY,
  setting_value VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO platform_settings (setting_key, setting_value) VALUES ('commission_rate', '10');

-- 4 clean accounts (one per role, password: password)
INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
  ('MD. Akimul Islam', 'akimul.islam@example.com', '+880 1711-234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Traveler'),
  ('Meherunnissa Ponni', 'meherunnissa.ponni@example.com', '+880 1812-345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Host'),
  ('Jemam Bin Islam', 'jemam.islam@example.com', '+880 1913-456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guide'),
  ('Rafid Tahasin', 'rafid.tahasin@example.com', '+880 1614-567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');
