# Authentication System

A complete, well-structured authentication system built with HTML, CSS, JavaScript, and PHP. This system includes sign-in and sign-up functionality with proper validation, security features, and a responsive design.

## 📁 Project Structure

```
auth_with_php/
├── index.html                 # Login/Registration page
├── dashboard.html             # User dashboard (after login)
├── style.css                  # Main styles (deprecated - see assets)
│
├── assets/
│   ├── css/
│   │   ├── style.css         # Main authentication styles
│   │   ├── responsive.css    # Responsive design
│   │   └── dashboard.css     # Dashboard styles
│   │
│   └── js/
│       ├── validators.js     # Validation functions
│       ├── auth.js           # Authentication logic
│       └── dashboard.js      # Dashboard functionality
│
└── backend/
    ├── config/
    │   └── database.php      # Database configuration and connection
    │
    ├── controllers/
    │   ├── User.php          # User model and operations
    │   └── auth.php          # Authentication API endpoint
    │
    ├── utils/
    │   └── helpers.php       # Utility helper functions
    │
    └── setup.php             # Database setup script
```

## 🚀 Features

### Frontend
- **Responsive Design**: Works on all devices (mobile, tablet, desktop)
- **Form Validation**: Real-time client-side validation
- **Password Strength Checker**: Visual password strength indicator
- **Toggle Password Visibility**: Show/hide password functionality
- **Error Messages**: Clear, user-friendly error messages
- **Loading States**: Loading spinner during requests
- **Accessible Forms**: Proper labels, ARIA attributes, keyboard navigation
- **Dark Mode Support**: Automatic dark mode support
- **Modern UI**: Clean, modern design with smooth animations

### Backend
- **Secure Authentication**: Password hashing with bcrypt
- **User Registration**: Complete sign-up with validation
- **User Login**: Secure login with session management
- **CORS Support**: Proper CORS headers handling
- **Rate Limiting**: Protection against brute force attacks
- **Input Validation**: Server-side validation for all inputs
- **SQL Injection Prevention**: Prepared statements
- **Session Security**: Secure session configuration
- **Error Logging**: Activity and error logging
- **Database Abstraction**: Clean database layer with PDO

## 🛠️ Installation

### Prerequisites
- PHP 7.4+ with PDO extension
- MySQL 5.7+ or MariaDB
- Web server (Apache, Nginx, etc.)
- Modern web browser

### Setup Steps

1. **Clone/Download the project**
   ```bash
   git clone <repository-url>
   cd auth_with_php
   ```

2. **Configure Database**
   - Edit `backend/config/database.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', 'your-password');
     define('DB_NAME', 'auth_system');
     ```

3. **Create Database**
   ```sql
   CREATE DATABASE auth_system;
   ```

4. **Run Setup Script**
   - Navigate to `http://localhost/auth_with_php/backend/setup.php` in your browser
   - Or run via CLI:
     ```bash
     php backend/setup.php
     ```

5. **Update CORS Settings** (Optional)
   - Edit `backend/config/database.php`
   - Update `ALLOWED_ORIGINS` with your domain:
     ```php
     define('ALLOWED_ORIGINS', ['http://localhost', 'https://yourdomain.com']);
     ```

6. **Access the Application**
   - Open `http://localhost/auth_with_php/` in your browser
   - Or `http://127.0.0.1/auth_with_php/`

## 📝 API Endpoints

### Sign Up
**POST** `/backend/controllers/auth.php`

```json
{
  "action": "signup",
  "fullName": "John Doe",
  "email": "john@example.com",
  "password": "SecurePass123!"
}
```

### Sign In
**POST** `/backend/controllers/auth.php`

```json
{
  "action": "signin",
  "email": "john@example.com",
  "password": "SecurePass123!",
  "rememberMe": true
}
```

### Sign Out
**POST** `/backend/controllers/auth.php`

```json
{
  "action": "signout"
}
```

### Get Current User
**POST** `/backend/controllers/auth.php`

```json
{
  "action": "current-user"
}
```

## 🔒 Security Features

- **Password Hashing**: bcrypt with cost factor of 10
- **CSRF Protection**: CSRF token generation and validation
- **Rate Limiting**: Brute force protection (5 attempts in 15 minutes for login)
- **Input Validation**: Both client and server-side validation
- **SQL Injection Prevention**: Prepared statements with parameterized queries
- **XSS Protection**: HTML entity encoding
- **Session Security**: HttpOnly cookies, secure session configuration
- **CORS Headers**: Origin validation
- **Audit Logging**: Track all authentication events

## 🎨 Customization

### Change Primary Color
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #6c63ff;  /* Change this */
    --primary-dark: #5a52d5;   /* And this */
    --primary-light: #8b84ff;  /* And this */
}
```

### Update Application Name
Edit `backend/config/database.php`:
```php
define('APP_NAME', 'Your App Name');
```

### Modify Password Requirements
Edit `backend/utils/helpers.php` in the `isValidPassword()` function.

## 📱 Responsive Breakpoints

- **Desktop**: > 768px
- **Tablet**: 481px - 768px
- **Mobile**: < 480px
- **Very Small**: < 320px

## 🧪 Testing

### Test Sign Up
1. Navigate to `http://localhost/auth_with_php/`
2. Click "Sign up here"
3. Fill in the form:
   - Name: Test User
   - Email: test@example.com
   - Password: TestPass123!
   - Confirm Password: TestPass123!
4. Click "Create Account"

### Test Sign In
1. Use the credentials created above
2. Click "Sign In"
3. You should be redirected to the dashboard

### Test Error Cases
- Invalid email format
- Password too short
- Passwords don't match
- Email already registered
- Invalid credentials

## 📧 Email Features (To Implement)

The system is prepared for email functionality:
- Verification emails on sign up
- Password reset emails
- Email settings in `backend/config/database.php`

To enable email, implement the `sendEmail()` function in `backend/utils/helpers.php`

## 🚨 Error Handling

- Server returns JSON responses with success/error status
- Client-side validation prevents invalid submissions
- Rate limiting prevents brute force attacks
- Error logging for debugging
- User-friendly error messages

## 📊 Database Schema

### Users Table
```sql
- id: INT (Primary Key)
- full_name: VARCHAR(255)
- email: VARCHAR(255) (Unique)
- password: VARCHAR(255) (Hashed)
- status: ENUM (active, inactive, suspended)
- email_verified: TINYINT
- created_at: TIMESTAMP
- updated_at: TIMESTAMP
- deleted_at: TIMESTAMP (Soft delete)
```

### Password Resets Table
```sql
- id: INT (Primary Key)
- user_id: INT (Foreign Key)
- token: VARCHAR(255) (Unique)
- expires_at: TIMESTAMP
- created_at: TIMESTAMP
```

### Sessions Table
```sql
- id: VARCHAR(255) (Primary Key)
- user_id: INT (Foreign Key)
- ip_address: VARCHAR(45)
- user_agent: TEXT
- payload: LONGTEXT
- last_activity: INT
- created_at: TIMESTAMP
```

### Audit Logs Table
```sql
- id: INT (Primary Key)
- user_id: INT (Foreign Key)
- action: VARCHAR(255)
- description: TEXT
- ip_address: VARCHAR(45)
- user_agent: TEXT
- created_at: TIMESTAMP
```

## 🔑 Key Technologies

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS variables
- **JavaScript (ES6+)**: Modern JavaScript with classes
- **Fetch API**: AJAX requests

### Backend
- **PHP 7.4+**: Server-side logic
- **PDO**: Database abstraction
- **bcrypt**: Password hashing
- **Sessions**: Server-side session management
- **JSON**: API responses

### Database
- **MySQL/MariaDB**: Relational database

## 📄 Configuration Files

### backend/config/database.php
- Database connection settings
- Application configuration
- Security settings
- CORS configuration

### backend/utils/helpers.php
- Validation functions
- Security utilities
- Session management
- Logging functions

## 🐛 Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `database.php`
- Ensure database `auth_system` exists

### Session Not Working
- Check `php.ini` session settings
- Ensure `session.save_path` is writable
- Verify cookies are enabled in browser

### CORS Errors
- Check `ALLOWED_ORIGINS` in `database.php`
- Ensure your domain is in the allowed list
- Verify `Access-Control-Allow-Origin` header

### Validation Errors
- Check browser console for JavaScript errors
- Verify input meets requirements
- Check server logs for PHP errors

## 📞 Support & Maintenance

### Logs Location
- Error logs: `logs/error.log`
- Activity logs: `logs/activity.log`

### Regular Maintenance
1. Clear old password reset tokens
2. Review audit logs
3. Update dependencies (if using package manager)
4. Monitor failed login attempts
5. Regular security audits

## 🔄 Future Enhancements

- [ ] Email verification on signup
- [ ] Password reset functionality
- [ ] Two-factor authentication (2FA)
- [ ] OAuth integration (Google, GitHub)
- [ ] Remember me functionality
- [ ] User profile management
- [ ] Role-based access control
- [ ] API key authentication
- [ ] Refresh tokens
- [ ] Admin dashboard

## 📄 License

This project is open source and available under the MIT License.

## 👨‍💻 Developer Notes

### Code Style
- Uses camelCase for JavaScript variables
- Uses snake_case for PHP variables
- CSS uses kebab-case for class names
- Follows PSR-12 PHP coding standards
- ES6+ JavaScript standards

### Best Practices
- Separation of concerns
- DRY (Don't Repeat Yourself)
- Security first approach
- Error handling and logging
- Responsive design
- Accessibility compliance

### File Organization
- Keep assets in `assets/` folder
- Keep backend logic in `backend/` folder
- Keep database operations in separate classes
- Use proper naming conventions

## 🤝 Contributing

To contribute to this project:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Commit with clear messages
5. Push to your branch
6. Create a pull request

## 📝 Changelog

### Version 1.0.0
- Initial release
- Basic authentication system
- Sign up and sign in functionality
- Responsive design
- Dashboard
- User management
- Activity logging

---

**Created**: 2026
**Last Updated**: March 15, 2026
**Status**: Production Ready
