# Aura Auth - Login & Registration System

A premium, secure, and modern authentication system built with PHP, MySQL, and Bootstrap 5.

## Features
- **Modern UI/UX**: Glassmorphism design, smooth gradients, and responsive layout.
- **Secure**: Password hashing (bcrypt), prepared statements (PDO) to prevent SQL injection.
- **Session Management**: Secure login/logout and protected dashboard.
- **Form Validation**: Server-side validation for all inputs.

## Setup Instructions

1. **Database Setup**:
   - Open your MySQL administration tool (e.g., phpMyAdmin).
   - Create a new database named `login_system`.
   - Import the `database.sql` file included in this project.
   - Alternatively, run the SQL commands inside `database.sql` manually.

2. **Configuration**:
   - Open `db.php`.
   - Update the `$username` and `$password` variables if your MySQL configuration differs from the default (root/empty).

3. **Run the Project**:
   - Place this folder in your local server's root directory (e.g., `htdocs` for XAMPP).
   - Open your browser and navigate to `http://localhost/your-folder-name`.

## Technologies Used
- **Frontend**: HTML5, CSS3, Bootstrap 5, FontAwesome
- **Backend**: PHP 8+
- **Database**: MySQL
