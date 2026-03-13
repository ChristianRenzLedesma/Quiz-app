# OWASP Top 10 & Kali Linux Quiz Application

A comprehensive web-based quiz application focused on OWASP Top 10 vulnerabilities and Kali Linux security tools, built with PHP and Bootstrap, featuring a complete leaderboard system.

## Features

- **User-Friendly Interface**: Modern, responsive design using Bootstrap 5
- **Hero Section**: Attractive welcome page with username input
- **Interactive Quiz**: 15 questions covering OWASP Top 10 and Kali Linux
- **Real-time Timer**: Track quiz completion time
- **Progress Tracking**: Visual progress bar and question navigation
- **Database Leaderboard**: Persistent score storage with ranking system
- **Detailed Results**: Comprehensive score analysis with performance insights
- **Answer Review**: View correct answers and explanations
- **Topic Categorization**: Questions organized by security topics
- **Search Functionality**: Search users in leaderboard
- **Statistics Dashboard**: Overall quiz performance metrics

## Database Features

- **MySQL/MariaDB Backend**: Persistent storage for quiz results
- **Automatic Score Saving**: Results saved to database after quiz completion
- **Ranking System**: Users ranked by percentage score and completion time
- **Statistics Tracking**: Average scores, highest scores, and attempt counts
- **User Performance**: Track individual user's best scores
- **Sample Data**: Pre-populated with example quiz results

## Quiz Topics Covered

### OWASP Top 10 (2021)
- A01: Broken Access Control
- A02: Cryptographic Failures  
- A03: Injection
- A04: Insecure Design
- A05: Security Misconfiguration
- A06: Vulnerable and Outdated Components
- A07: Identification and Authentication Failures
- A08: Software and Data Integrity Failures
- A09: Security Logging and Monitoring Failures
- A10: Server-Side Request Forgery (SSRF)

### Kali Linux
- Purpose and features
- Common security tools (Burp Suite, Nmap, SQLMap, Wireshark)
- Penetration testing applications

### OWASP Juice Shop
- Training web application concepts
- Vulnerability demonstration purposes

## File Structure

```
Quiz-App/
├── welcome.php          # Welcome page with hero section and username input
├── quiz.php            # Main quiz interface with questions
├── results.php         # Results display and performance analysis
├── leaderboard.php     # Leaderboard display with rankings and statistics
├── setup_database.php  # Database setup and initialization script
├── config.php          # Database configuration and helper functions
├── README.md           # Documentation
├── assets/             # Static assets (CSS, JS, images)
└── public/             # Public files
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL or MariaDB database
- Web server (Apache, Nginx, or PHP built-in server)

### Setup Instructions

1. **Database Setup**:
   - Run the setup script by visiting `http://localhost:8000/setup_database.php`
   - This will create the `quiz_app` database and `leaderboard` table
   - Sample data will be inserted for testing

2. **Start the PHP development server**:
   ```bash
   php -S localhost:8000
   ```

3. **Access the application**:
   - Quiz: `http://localhost:8000/welcome.php`
   - Leaderboard: `http://localhost:8000/leaderboard.php`

4. **Database Configuration**:
   - Edit `config.php` to update database credentials if needed
   - Default: MySQL with root user, no password, database name `quiz_app`

## Usage

1. **Start Quiz**: Enter your name on the welcome page and click "Start Quiz"
2. **Answer Questions**: Navigate through 15 multiple-choice questions
3. **Submit Quiz**: Complete all questions and submit for scoring
4. **View Results**: See your score, performance insights, and detailed answers
5. **Check Leaderboard**: View rankings, search users, and see statistics
6. **Review Answers**: Toggle to view correct answers and explanations

## Database Schema

### Leaderboard Table
```sql
CREATE TABLE leaderboard (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    score INT(3) NOT NULL,
    total_questions INT(3) NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    time_taken INT(11) NOT NULL,
    quiz_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    grade VARCHAR(20) NOT NULL,
    INDEX (score),
    INDEX (quiz_date),
    INDEX (percentage)
);
```

## Features Details

### Welcome Page
- Modern hero section with gradient background
- Username validation (2-50 characters)
- Topic badges showing quiz categories
- Quick access to leaderboard
- Responsive design for all devices

### Quiz Interface
- Question navigation (Previous/Next buttons)
- Real-time timer display
- Progress bar showing completion status
- Visual feedback for selected answers
- Topic categorization for each question

### Results Page
- Circular score display
- Performance grading (Excellent, Very Good, Good, Fair, Needs Improvement)
- Time tracking
- Topic-wise performance analysis
- Detailed answer review with explanations
- Print functionality for results
- Automatic score saving to database
- Quick navigation to leaderboard

### Leaderboard Page
- Top 50 players ranked by score and time
- Trophy icons for top 3 positions
- Search functionality for users
- Statistics dashboard (average scores, highest scores, etc.)
- User's best score display
- Auto-refresh every 30 seconds
- Print functionality
- Responsive design

## Technical Features

- **Session Management**: Secure user session handling
- **Database Integration**: MySQL/MariaDB with prepared statements
- **Form Validation**: Client and server-side validation
- **Responsive Design**: Mobile-first Bootstrap design
- **Modern UI**: Gradient effects, smooth transitions
- **Accessibility**: Semantic HTML5, ARIA labels
- **Performance**: Optimized CSS and JavaScript
- **Security**: Input sanitization and SQL injection prevention

## Security Considerations

- Input sanitization using PHP's `htmlspecialchars()`
- Prepared statements for database queries
- Session-based authentication
- Form validation and CSRF protection
- Error handling without exposing sensitive information

## Customization

### Adding New Questions
Edit the `$questions` array in `quiz.php`:

```php
[
    'question' => 'Your question here?',
    'options' => [
        'A) Option 1',
        'B) Option 2', 
        'C) Option 3',
        'D) Option 4'
    ],
    'correct' => 0, // Index of correct answer (0-based)
    'topic' => 'Topic Name'
]
```

### Database Configuration
Update `config.php` for different database settings:

```php
define('DB_SERVER', 'your_server');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'your_database');
```

### Styling Customization
- Modify CSS variables in each PHP file
- Update Bootstrap theme colors
- Adjust gradient backgrounds and animations

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Troubleshooting

### Database Connection Issues
1. Check MySQL/MariaDB is running
2. Verify database credentials in `config.php`
3. Ensure database exists (run `setup_database.php`)
4. Check PHP mysqli extension is enabled

### Common Issues
- **Blank pages**: Check PHP error logs
- **Database errors**: Verify database setup and permissions
- **Session issues**: Ensure proper file permissions for session storage

## Support

For issues or questions:
1. Check PHP error logs
2. Verify server configuration
3. Ensure proper file permissions
4. Test with PHP built-in server first
5. Run database setup script if needed

---

**Educational Purpose**: This quiz application is designed for cybersecurity education and training on OWASP Top 10 vulnerabilities and Kali Linux security tools with competitive leaderboard features.
