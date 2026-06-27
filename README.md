# ✈️ Flight Tracker — Saudi Arabia

A web-based flight tracking and booking system built with PHP, MySQL, and vanilla CSS/JS. Users can browse live flight schedules, book seats, manage their bookings, and receive notifications. Admins get a full dashboard to manage flights, airlines, and users.

---

## 📸 Features

### Public
- Browse live flight schedules with departure/arrival times, gate info, and status
- Search flights by flight number, origin, or destination
- Filter by airline and status (On Time, Delayed, Departed, Arrived, Cancelled)
- Paginated results (10 flights per page)

### Registered Users
- Register with full name, email, passport number, and password
- Log in / log out securely with session management
- View flight details and book a seat
- Cancel an existing booking
- Download a ticket for a confirmed booking
- Personal dashboard showing all booked flights
- Notifications center for booking confirmations and flight updates
- Profile management

### Admin
- Admin dashboard with overview stats (total flights, active airlines, registered users)
- Bar chart showing flights per airline (Chart.js)
- Manage flights — add, edit, delete
- Manage airlines — add, edit, delete (with logo upload)
- Manage users — view all registered users

---

## 🛠️ Tech Stack

| Layer      | Technology                        |
|------------|-----------------------------------|
| Backend    | PHP 8.2 (PDO, Sessions)           |
| Database   | MySQL / MariaDB 10.4              |
| Frontend   | HTML5, CSS3, Vanilla JavaScript   |
| Icons      | [Lucide Icons](https://lucide.dev/) |
| Charts     | [Chart.js](https://www.chartjs.org/) |
| Fonts      | Google Fonts — Inter              |
| Server     | Apache via XAMPP                  |

---

## 📁 Project Structure

```
Flight_tracker/
├── css/
│   ├── style.css           # Global styles
│   ├── flights.css         # Flights page styles
│   ├── flight_details.css  # Flight details page styles
│   ├── login.css           # Login/Register styles
│   ├── register.css        # Register-specific styles
│   ├── dashboard.css       # User/Admin dashboard styles
│   └── admin.css           # Admin-specific styles
├── img/
│   ├── airlines/           # Airline logo images
│   ├── logo.png            # Site logo
│   └── bg.jpg              # Background image
├── includes/
│   ├── db.php              # PDO database connection
│   └── functions.php       # Shared utility functions
├── js/
│   └── script.js           # Frontend scripts
├── public/
│   ├── index.php           # Home / landing page
│   ├── flights.php         # Flight schedule listing
│   ├── flight_details.php  # Single flight details + booking
│   ├── book_flight.php     # Booking handler (POST)
│   ├── cancel_booking.php  # Booking cancellation handler
│   ├── download_ticket.php # Ticket PDF/download handler
│   ├── login.php           # Login page
│   ├── logout.php          # Logout handler
│   ├── register.php        # Registration page
│   ├── flight_tracker.sql  # Database schema + seed data
│   ├── admin/
│   │   ├── dashboard.php       # Admin overview + chart
│   │   ├── manage_flights.php  # CRUD for flights
│   │   ├── manage_airlines.php # CRUD for airlines
│   │   ├── edit_flight.php     # Edit flight form
│   │   ├── edit_airline.php    # Edit airline form
│   │   └── manage_users.php    # View/manage users
│   └── user/
│       ├── dashboard.php       # User bookings overview
│       ├── profile.php         # User profile
│       └── notifications.php   # User notifications
└── README.md
```

---

## ⚙️ Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP 8+ + MySQL stack)
- A web browser

### Steps

1. **Clone or copy** the project into your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\Flight_tracker\
   ```

2. **Start XAMPP** — make sure both **Apache** and **MySQL** are running.

3. **Create the database:**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database named `flight_tracker`
   - Import the SQL file:
     `public/flight_tracker.sql`

4. **Configure the database connection** (if needed) in `includes/db.php`:
   ```php
   $host = 'localhost';
   $db   = 'flight_tracker';
   $user = 'root';
   $pass = '';        // Change this if your MySQL has a password
   ```

5. **Open the app** in your browser:
   ```
   http://localhost/Flight_tracker/public/index.php
   ```

---

## 🔐 Default Accounts

These accounts are included in the seed data (`flight_tracker.sql`):

| Role  | Email                   | Password   |
|-------|-------------------------|------------|
| Admin | admin@example.com       | password123 |
| User  | ahmed@example.com       | password123 |
| User  | sara@example.com        | password123 |
| User  | mohammed@example.com    | password123 |

> **Note:** The hashed passwords in the SQL file correspond to `password123`. Change them after first login for any real deployment.

---

## 🗄️ Database Schema

| Table           | Description                                      |
|-----------------|--------------------------------------------------|
| `users`         | Registered users with roles (`user` / `admin`)   |
| `airlines`      | Airline records with name and logo filename       |
| `flights`       | Flight records including status, gate, times      |
| `bookings`      | Links users to flights with seat numbers          |
| `notifications` | Per-user messages for booking and flight updates  |

---

## 🔒 Security Notes

- Passwords are hashed using PHP's `password_hash()` (bcrypt)
- All database queries use PDO prepared statements to prevent SQL injection
- User input is escaped with `htmlspecialchars()` before rendering
- Role-based access control protects admin pages (`isAdmin()` check)
- Sessions are used for authentication state management

---

## 📋 Supported Flight Statuses

- **On Time** — Flight is running on schedule
- **Delayed** — Flight is running behind schedule
- **Departed** — Flight has left the origin airport
- **Arrived** — Flight has landed at the destination
- **Cancelled** — Flight has been cancelled

---

## 📄 License

This project was built for educational purposes. Feel free to use and modify it.
