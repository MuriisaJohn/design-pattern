# Secure Login System

This project implements a secure login system using PHP and MySQL, demonstrating the use of various design patterns and secure coding practices.

## Design Patterns Used

1. **Singleton Pattern**
   - Implemented in `Database.php` for database connection management
   - Ensures only one database connection instance exists throughout the application
   - Prevents unnecessary multiple connections

2. **Factory Pattern**
   - Implemented in `UserFactory.php`
   - Provides a consistent way to create User objects
   - Allows for future extensibility of user types

## Security Features

- Password hashing using PHP's built-in `password_hash()` function
- Input sanitization and validation
- Protection against SQL injection using prepared statements
- Session management for authenticated users
- Protection against XSS attacks

## Project Structure

```
secure-login-system/
├── config/
│   └── Database.php         # Database singleton class
├── models/
│   ├── User.php            # User class implementation
│   └── UserFactory.php     # Factory pattern implementation
├── interfaces/
│   └── IUser.php          # User interface definition
├── utils/
│   └── Security.php       # Security utilities
├── index.php              # Dashboard page
├── login.php             # Login page
├── register.php          # Registration page
└── logout.php           # Logout handler
```

## Setup Instructions

1. Create a MySQL database named `secure_login`
2. Run the following SQL to create the users table:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

3. Update database credentials in `config/Database.php`
4. Start your PHP server
5. Access the application through your web browser

## Anti-Pattern Avoidance

- No hardcoded credentials
- Proper separation of concerns
- Use of interfaces for better abstraction
- Consistent error handling
- Clean code practices with proper naming conventions
- No code duplication

## Testing

Test the system by:
1. Creating a new user account
2. Attempting to login with correct credentials
3. Attempting to login with incorrect credentials
4. Trying to access protected pages without authentication
5. Testing password security requirements
6. Testing username uniqueness

## Notes

- Minimum password requirements: 8 characters, at least one letter and one number
- Usernames must be unique and contain only letters, numbers, and underscores
- All form inputs are sanitized and validated before processing