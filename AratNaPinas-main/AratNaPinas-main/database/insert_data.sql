-- Insert Tours Data from JSON
USE aratnaph_db;

-- Insert Tours (without ID - auto increment)
INSERT INTO tours (name, destination, description, duration_days, duration_nights, price, rating, inclusions, itinerary) VALUES
('Ultimate El Nido Island Hopping', 'El Nido', 'Experience the stunning lagoons, hidden beaches, and towering limestone cliffs of Palawan.', 4, 3, 12800.00, 4.8,
'["3 Nights Accommodation in El Nido Town", "El Nido Tour A (Lagoons & Beaches)", "El Nido Tour C (Hidden Beaches & Shrines)", "3 Daily Breakfasts, 2 Tour Lunches", "Round-trip van transfers (Puerto Princesa to El Nido)"]',
'["Day 1: Arrival and check-in", "Day 2: Tour A - Big Lagoon, Small Lagoon, Secret Lagoon", "Day 3: Tour C - Hidden Beach, Matinloc Shrine", "Day 4: Departure"]'),

('Boracay Beach & Water Sports Fun', 'Boracay', 'Enjoy the famous white-sand beach and try out exciting water activities.', 3, 2, 9500.00, 4.5,
'["2 Nights Standard Accommodation", "Helmet Diving or Parasailing Activity", "Island Hopping Day Tour", "2 Daily Breakfasts", "Round-trip Caticlan/Kalibo Airport transfers"]',
'["Day 1: Arrival and beach activities", "Day 2: Water sports and island hopping", "Day 3: Departure"]'),

('Bohol Nature & Culture Explorer', 'Bohol', 'See the unique Chocolate Hills, encounter tiny Tarsiers, and cruise the Loboc River.', 4, 3, 14500.00, 4.7,
'["3 Nights Beachfront Accommodation in Panglao", "Bohol Countryside Tour (Chocolate Hills, Tarsier Sanctuary)", "Island Hopping (Balicasag Island, Virgin Island)", "3 Daily Breakfasts, 1 Tour Lunch", "Airport/Seaport transfers"]',
'["Day 1: Arrival and check-in", "Day 2: Chocolate Hills and Tarsier Sanctuary", "Day 3: Island hopping", "Day 4: Departure"]'),

('Cebu City & South Adventure', 'Cebu', 'Explore the historic sites of the city and head south for canyoneering and snorkeling.', 4, 3, 16500.00, 4.9,
'["3 Nights Accommodation (Cebu City & South Cebu)", "Full Kawasan Canyoneering Adventure", "Oslob Whale Shark Watching & Snorkeling", "Cebu City Historical Tour", "All mandatory government fees and permits"]',
'["Day 1: Arrival and city tour", "Day 2: Kawasan Canyoneering", "Day 3: Whale shark watching", "Day 4: Departure"]'),

('Baguio Cool Escapes', 'Baguio', 'Relax in the City of Pines. Perfect for family outings and enjoying the cool mountain climate.', 3, 2, 8900.00, 4.6,
'["2 Nights Central Baguio Accommodation", "Half-Day Baguio City Tour (Burnham, Mines View)", "Round-trip air-conditioned bus ticket from Manila", "Visit to La Trinidad Strawberry Farm", "2 Daily Breakfasts"]',
'["Day 1: Arrival and city tour", "Day 2: Strawberry farm and sightseeing", "Day 3: Departure"]'),

('Manila Heritage Trail', 'Manila', 'A deep dive into the nation''s history, exploring Intramuros and historic churches.', 3, 2, 11200.00, 4.7,
'["2-Night Heritage Hotel Stay", "Guided Intramuros Tour (Bambike)", "National Museum Entrance Fees", "Daily Breakfast"]',
'["Day 1: Arrival and Intramuros tour", "Day 2: National Museum visit", "Day 3: Departure"]');

-- Insert Hotels (without ID - auto increment)
INSERT INTO hotels (name, address, city, description, rating, review_count, price_per_night, amenities) VALUES
('Sea Residences Moa – Pasay City - Dar Condotel', 'SM Mall of Asia Complex, Pasay, Manila', 'Manila', 'A cozy, modern stay just steps from the SM Mall of Asia shopping complex. Comfortable accommodations with views of Manila Bay.', 8.3, 1, 5200.00,
'["Free WiFi", "Breakfast included", "Swimming pool", "Air conditioning", "24-hour front desk", "Laundry service"]'),

('Makati Hotel – Flavors Restaurant', 'Makati Avenue, Makati, Manila', 'Manila', 'Flavors Restaurant brings together the best of modern comfort cuisine in a relaxed hotel setting near the business district.', 8.3, 1, 6800.00,
'["Free WiFi", "On-site restaurant", "Fitness center", "Airport shuttle"]'),

('Somerset Millennium Makati', 'Salcedo Village, Makati City, Metro Manila', 'Manila', 'Elegant serviced apartments offering spacious rooms and a central Makati address.', 8.0, 1, 7400.00,
'["Kitchenette", "Swimming pool", "Gym", "Free parking"]'),

('LeBlanc Hotel', 'Rizal Avenue, Antipolo, Rizal', 'Rizal', 'A boutique stay offering curated experiences and high-end suites in Metro Manila.', 7.9, 1, 6100.00,
'["Restaurant", "Spa", "Free WiFi"]'),

('Anex Hotel near US Embassy', 'Ermita, Manila (Near Roxas Boulevard)', 'Manila', 'Comfortable, budget-friendly rooms close to major attractions and embassy district.', 7.1, 1, 3200.00,
'["Free WiFi", "24-hour front desk"]'),

('LCONDOTEL Hotel Studio – Imperial Plaza near MOA NAIA PITX', 'Near MOA, NAIA, PITX, Parañaque, Manila', 'Manila', 'Studio-style rooms near the Mall of Asia and transport hubs.', 8.1, 1, 4500.00,
'["Kitchenette", "Free parking", "Close to transport"]');

-- Insert Hotel Rooms (using hotel names to find IDs)
INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Deluxe Bay View Room', 2, 5200.00, 'Free cancellation', 'Spacious room with bay view' FROM hotels WHERE name = 'Sea Residences Moa – Pasay City - Dar Condotel' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Superior Room', 2, 4500.00, 'Non-refundable', 'Comfortable standard room' FROM hotels WHERE name = 'Sea Residences Moa – Pasay City - Dar Condotel' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Standard Room', 2, 6800.00, 'Free cancellation', 'Modern room with restaurant access' FROM hotels WHERE name = 'Makati Hotel – Flavors Restaurant' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'One-Bedroom Suite', 2, 7400.00, 'Free cancellation', 'Spacious suite with kitchenette' FROM hotels WHERE name = 'Somerset Millennium Makati' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Premier Suite', 2, 6100.00, 'Free cancellation', 'Luxury suite with spa access' FROM hotels WHERE name = 'LeBlanc Hotel' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Budget Room', 2, 3200.00, 'Non-refundable', 'Simple and comfortable room' FROM hotels WHERE name = 'Anex Hotel near US Embassy' LIMIT 1;

INSERT INTO hotel_rooms (hotel_id, room_type, max_guests, price_per_night, cancellation_policy, description)
SELECT id, 'Studio', 2, 4500.00, 'Free cancellation', 'Studio unit with kitchenette' FROM hotels WHERE name = 'LCONDOTEL Hotel Studio – Imperial Plaza near MOA NAIA PITX' LIMIT 1;

