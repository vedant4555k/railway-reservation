# Railway Reservation System

This is a complete Railway Reservation System web application built with PHP, MySQL, HTML, CSS, and JavaScript.

## Modules

- User registration, login, logout, and session management
- Admin login and train schedule management
- Train search by source, destination, and travel date
- Ticket booking, booking history, ticket view, and cancellation
- Secure password hashing and prepared statements to prevent SQL injection

## Included Features

- User module: registration, login, encrypted passwords
- Admin module: train CRUD, schedule updates, booking management
- Train management: number, name, route, schedule, seats, price
- Booking system: search, class selection, passenger details, booking ID
- Ticket module: ticket preview and print option
- Responsive UI with clean styling and validation

## Database Schema

### Tables
- `users` — registered users
- `admins` — admin accounts
- `trains` — train schedules and availability
- `bookings` — ticket bookings
- `passengers` — passenger details per booking

## Setup Instructions

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at: `http://localhost/phpmyadmin`
3. Import `database.sql` into a new database named `railway_reservation`.
4. Confirm database credentials in `config.php`:
   - Host: `localhost`
   - User: `root`
   - Password: ``
   - Database: `railway_reservation`
5. Place the project folder in `htdocs/railway reservation/`.
6. Open the app in browser:
   - `http://localhost/railway%20reservation/`

## Admin Access

- Username: `admin`
- Password: `admin123`

## Key Files

- `config.php` — shared database and session setup
- `index.php` — search trains and browse schedules
- `register.php` — user registration
- `login.php` — user login
- `book.php` — booking page with passenger details
- `profile.php` — booking history and cancel option
- `ticket.php` — printable ticket view
- `admin_login.php` — admin authentication
- `admin_dashboard.php` — admin home page
- `admin_trains.php` — manage train routes and schedules
- `admin_bookings.php` — view and cancel bookings
- `database.sql` — full schema and seeded data
- `assets/css/style.css` — shared styling
- `assets/js/app.js` — client-side validation and UI interactions

## Notes

- The project uses prepared statements for database security.
- The booking process decreases available seats automatically.
- Cancelled bookings restore seats.
- The app is mobile-responsive and includes improved validation.

## Optional Enhancements

You can extend this system further with:
- Online payment integration
- Email confirmation after booking
- Seat selection visualization
- Improved booking analytics
