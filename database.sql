-- Railway Reservation System Database
-- Create database
CREATE DATABASE IF NOT EXISTS railway_reservation;
USE railway_reservation;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Trains table
CREATE TABLE IF NOT EXISTS trains (
    id INT AUTO_INCREMENT PRIMARY KEY,
    train_number VARCHAR(20) NOT NULL,
    train_name VARCHAR(120) NOT NULL,
    source_station VARCHAR(100) NOT NULL,
    destination_station VARCHAR(100) NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    total_seats INT NOT NULL,
    available_seats INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    travel_date DATE NOT NULL,
    status ENUM('available', 'delayed', 'cancelled') DEFAULT 'available'
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(30) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    train_id INT NOT NULL,
    travel_date DATE NOT NULL,
    seat_class ENUM('Sleeper', 'AC', 'General') NOT NULL,
    seats_booked INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('confirmed', 'cancelled') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (train_id) REFERENCES trains(id) ON DELETE CASCADE
);

-- Passengers table
CREATE TABLE IF NOT EXISTS passengers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    passenger_name VARCHAR(120) NOT NULL,
    passenger_age TINYINT NOT NULL,
    passenger_gender ENUM('Male', 'Female', 'Other') NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Seed admin account
INSERT IGNORE INTO admins (username, password, name) VALUES
('admin', '$2y$10$uprhdmJ2L2DGy/XVDg86ouZ9ai/jXboGYPU6jPEhIwYR7ZXN5HSIm', 'Railway Admin');

-- Seed sample trains
INSERT INTO trains (train_name, train_number, source_station, destination_station, departure_time, arrival_time, total_seats, available_seats, price, travel_date, status) VALUES
('Express 101', 'EXP101', 'Delhi', 'Mumbai', '08:00:00', '20:00:00', 200, 150, 1500.00, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'available'),
('Superfast 202', 'SF202', 'Mumbai', 'Delhi', '09:00:00', '21:00:00', 180, 120, 1600.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'available'),
('Rajdhani 303', 'RJ303', 'Kolkata', 'Delhi', '06:00:00', '18:00:00', 150, 100, 1200.00, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'available'),
('Shatabdi Express 12001', 'ST12001', 'New Delhi', 'Chandigarh', '06:00:00', '10:00:00', 300, 250, 800.00, DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'available'),
('Duronto Express 12213', 'DT12213', 'Delhi', 'Kolkata', '15:30:00', '08:45:00', 400, 180, 2200.00, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'available'),
('Garib Rath 12511', 'GR12511', 'Gorakhpur', 'Anand Vihar', '20:00:00', '06:00:00', 500, 350, 1200.00, DATE_ADD(CURDATE(), INTERVAL 6 DAY), 'delayed'),
('Tejas Express 22119', 'TJ22119', 'Mumbai', 'Goa', '07:00:00', '14:00:00', 250, 200, 1800.00, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'available'),
('Vande Bharat 22439', 'VB22439', 'Delhi', 'Varanasi', '06:00:00', '12:00:00', 350, 280, 1500.00, DATE_ADD(CURDATE(), INTERVAL 8 DAY), 'available'),
('Humsafar Express 12595', 'HS12595', 'Gorakhpur', 'Ahmedabad', '18:00:00', '14:00:00', 450, 200, 1900.00, DATE_ADD(CURDATE(), INTERVAL 9 DAY), 'cancelled'),
('Karnataka Express 12627', 'KE12627', 'Bangalore', 'New Delhi', '20:00:00', '04:00:00', 600, 450, 2500.00, DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'available'),
('Ganga Kaveri Express 12669', 'GK12669', 'Chennai', 'Mysore', '08:00:00', '16:00:00', 400, 300, 1000.00, DATE_ADD(CURDATE(), INTERVAL 11 DAY), 'available'),
('Konkan Kanya Express 10111', 'KK10111', 'Mumbai', 'Mangalore', '16:00:00', '08:00:00', 350, 150, 1600.00, DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'delayed'),
('Dakshin Express 12721', 'DX12721', 'Hyderabad', 'New Delhi', '14:00:00', '08:00:00', 500, 400, 2000.00, DATE_ADD(CURDATE(), INTERVAL 13 DAY), 'available');
