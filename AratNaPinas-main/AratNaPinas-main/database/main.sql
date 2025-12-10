-- =============================================
-- AratNaPH Database Schema (Final Revised)
-- Destination only refers to destination.php
-- =============================================

-- Fix: Combined CREATE DATABASE with character set and collation
CREATE DATABASE IF NOT EXISTS aratnaph_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE aratnaph_db;

-- ============================
-- USERS TABLE
-- ============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- DESTINATIONS TABLE (NEW)
-- Only for homepage display
-- No linking per destination
-- ============================
CREATE TABLE destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,      -- path to image file
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- HOTELS TABLE
-- ============================
CREATE TABLE hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),               -- main hotel image
    rating DECIMAL(3,1) DEFAULT 0.0,
    review_count INT DEFAULT 0,
    price_per_night DECIMAL(10,2) NOT NULL,
    amenities TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

--
-- Dumping data for table `hotels` (Retained from original SQL dump)
--
INSERT INTO `hotels` (`id`, `name`, `address`, `city`, `description`, `image`, `rating`, `review_count`, `price_per_night`, `amenities`, `created_at`) VALUES
(1, 'Sea Residences Moa – Pasay City - Dar Condotel', 'SM Mall of Asia Complex, Pasay, Manila', 'Manila', 'A cozy, modern stay just steps from the SM Mall of Asia shopping complex. Comfortable accommodations with views of Manila Bay.', 'Hotel1.jpg', 8.3, 1, 5200.00, '["Free WiFi", "Breakfast included", "Swimming pool", "Air conditioning", "24-hour front desk", "Laundry service"]', '2025-12-08 15:20:20'),
(2, 'Makati Hotel – Flavors Restaurant', 'Makati Avenue, Makati, Manila', 'Manila', 'Flavors Restaurant brings together the best of modern comfort cuisine in a relaxed hotel setting near the business district.', 'Makati Hotel.jpg', 8.3, 1, 6800.00, '["Free WiFi", "On-site restaurant", "Fitness center", "Airport shuttle"]', '2025-12-08 15:20:20'),
(3, 'Somerset Millennium Makati', 'Salcedo Village, Makati City, Metro Manila', 'Manila', 'Elegant serviced apartments offering spacious rooms and a central Makati address.', 'Hotel2.jpg', 8.0, 1, 7400.00, '["Kitchenette", "Swimming pool", "Gym", "Free parking"]', '2025-12-08 15:20:20'),
(4, 'LeBlanc Hotel', 'Rizal Avenue, Antipolo, Rizal', 'Rizal', 'A boutique stay offering curated experiences and high-end suites in Metro Manila.', 'Hotel4.jpg', 7.9, 1, 6100.00, '["Restaurant", "Spa", "Free WiFi"]', '2025-12-08 15:20:20'),
(5, 'Anex Hotel near US Embassy', 'Ermita, Manila (Near Roxas Boulevard)', 'Manila', 'Comfortable, budget-friendly rooms close to major attractions and embassy district.', 'Anex.jpg', 7.1, 1, 3200.00, '["Free WiFi", "24-hour front desk"]', '2025-12-08 15:20:20'),
(6, 'LCONDOTEL Hotel Studio – Imperial Plaza near MOA NAIA PITX', 'Near MOA, NAIA, PITX, Parañaque, Manila', 'Manila', 'Studio-style rooms near the Mall of Asia and transport hubs.', 'Imperial.jpg', 8.1, 1, 4500.00, '["Kitchenette", "Free parking", "Close to transport"]', '2025-12-08 15:20:20');


-- ============================
-- HOTEL ROOMS TABLE
-- ============================
CREATE TABLE hotel_rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    room_type VARCHAR(100) NOT NULL,
    max_guests INT NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    cancellation_policy VARCHAR(100),
    description TEXT,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

--
-- Dumping data for table `hotel_rooms` (Retained from original SQL dump)
--
INSERT INTO `hotel_rooms` (`id`, `hotel_id`, `room_type`, `max_guests`, `price_per_night`, `cancellation_policy`, `description`) VALUES
(1, 1, 'Deluxe Bay View Room', 2, 5200.00, 'Free cancellation', 'Spacious room with bay view'),
(2, 1, 'Superior Room', 2, 4500.00, 'Non-refundable', 'Comfortable standard room'),
(3, 2, 'Standard Room', 2, 6800.00, 'Free cancellation', 'Modern room with restaurant access'),
(4, 3, 'One-Bedroom Suite', 2, 7400.00, 'Free cancellation', 'Spacious suite with kitchenette'),
(5, 4, 'Premier Suite', 2, 6100.00, 'Free cancellation', 'Luxury suite with spa access'),
(6, 5, 'Budget Room', 2, 3200.00, 'Non-refundable', 'Simple and comfortable room'),
(7, 6, 'Studio', 2, 4500.00, 'Free cancellation', 'Studio unit with kitchenette');

-- ============================
-- TOURS / PACKAGES TABLE
-- ============================
CREATE TABLE tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    description TEXT,
    duration_days INT NOT NULL,
    duration_nights INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    rating DECIMAL(3,1) DEFAULT 0.0,
    inclusions TEXT,
    itinerary TEXT,
    image VARCHAR(255),               -- cover image
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

--
-- Dumping data for table `tours` (Retained from original SQL dump)
--
INSERT INTO `tours` (`id`, `name`, `destination`, `description`, `duration_days`, `duration_nights`, `price`, `rating`, `inclusions`, `itinerary`, `image`, `created_at`) VALUES
(1, 'Ultimate El Nido Island Hopping', 'El Nido', 'Experience the stunning lagoons, hidden beaches, and towering limestone cliffs of Palawan.', 4, 3, 12800.00, 4.8, '["3 Nights Accommodation in El Nido Town", "El Nido Tour A (Lagoons & Beaches)", "El Nido Tour C (Hidden Beaches & Shrines)", "3 Daily Breakfasts, 2 Tour Lunches", "Round-trip van transfers (Puerto Princesa to El Nido)"]', '["Day 1: Arrival and check-in", "Day 2: Tour A - Big Lagoon, Small Lagoon, Secret Lagoon", "Day 3: Tour C - Hidden Beach, Matinloc Shrine", "Day 4: Departure"]', 'elnido-tour.jpg', '2025-12-08 15:20:20'),
(2, 'Boracay Beach & Water Sports Fun', 'Boracay', 'Enjoy the famous white-sand beach and try out exciting water activities.', 3, 2, 9500.00, 4.5, '["2 Nights Standard Accommodation", "Helmet Diving or Parasailing Activity", "Island Hopping Day Tour", "2 Daily Breakfasts", "Round-trip Caticlan/Kalibo Airport transfers"]', '["Day 1: Arrival and beach activities", "Day 2: Water sports and island hopping", "Day 3: Departure"]', 'boracay-tour.jpg', '2025-12-08 15:20:20'),
(3, 'Bohol Nature & Culture Explorer', 'Bohol', 'See the unique Chocolate Hills, encounter tiny Tarsiers, and cruise the Loboc River.', 4, 3, 14500.00, 4.7, '["3 Nights Beachfront Accommodation in Panglao", "Bohol Countryside Tour (Chocolate Hills, Tarsier Sanctuary)", "Island Hopping (Balicasag Island, Virgin Island)", "3 Daily Breakfasts, 1 Tour Lunch", "Airport/Seaport transfers"]', '["Day 1: Arrival and check-in", "Day 2: Chocolate Hills and Tarsier Sanctuary", "Day 3: Island hopping", "Day 4: Departure"]', 'bohol-tour.jpg', '2025-12-08 15:20:20'),
(4, 'Cebu City & South Adventure', 'Cebu', 'Explore the historic sites of the city and head south for canyoneering and snorkeling.', 4, 3, 16500.00, 4.9, '["3 Nights Accommodation (Cebu City & South Cebu)", "Full Kawasan Canyoneering Adventure", "Oslob Whale Shark Watching & Snorkeling", "Cebu City Historical Tour", "All mandatory government fees and permits"]', '["Day 1: Arrival and city tour", "Day 2: Kawasan Canyoneering", "Day 3: Whale shark watching", "Day 4: Departure"]', 'cebu-tour.jpg', '2025-12-08 15:20:20'),
(5, 'Baguio Cool Escapes', 'Baguio', 'Relax in the City of Pines. Perfect for family outings and enjoying the cool mountain climate.', 3, 2, 8900.00, 4.6, '["2 Nights Central Baguio Accommodation", "Half-Day Baguio City Tour (Burnham, Mines View)", "Round-trip air-conditioned bus ticket from Manila", "Visit to La Trinidad Strawberry Farm", "2 Daily Breakfasts"]', '["Day 1: Arrival and city tour", "Day 2: Strawberry farm and sightseeing", "Day 3: Departure"]', 'baguio-tour.jpg', '2025-12-08 15:20:20'),
(6, 'Manila Heritage Trail', 'Manila', 'A deep dive into the nation\'s history, exploring Intramuros and historic churches.', 3, 2, 11200.00, 4.7, '["2-Night Heritage Hotel Stay", "Guided Intramuros Tour (Bambike)", "National Museum Entrance Fees", "Daily Breakfast"]', '["Day 1: Arrival and Intramuros tour", "Day 2: National Museum visit", "Day 3: Departure"]', 'manila-tour.jpg', '2025-12-08 15:20:20');


-- ============================
-- BOOKINGS TABLE
-- ============================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    booking_type ENUM('hotel','tour') NOT NULL,
    hotel_id INT,
    tour_id INT,
    room_id INT,
    check_in_date DATE,
    check_out_date DATE,
    travel_date DATE,
    guests INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    payment_status ENUM('pending','paid','refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE SET NULL,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE SET NULL,
    FOREIGN KEY (room_id) REFERENCES hotel_rooms(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================
-- CONTACT MESSAGES TABLE
-- ============================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new','read','replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================
-- INDEXES FOR PERFORMANCE
-- ============================
CREATE INDEX idx_hotel_city ON hotels(city);
CREATE INDEX idx_tour_destination ON tours(destination);
CREATE INDEX idx_booking_user ON bookings(user_id);
CREATE INDEX idx_booking_status ON bookings(status);
CREATE INDEX idx_booking_dates ON bookings(check_in_date, check_out_date);
