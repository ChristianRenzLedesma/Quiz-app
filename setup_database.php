<?php
// Database setup script for Quiz App Leaderboard

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>Database '$dbname' created successfully or already exists</div>";
} else {
    echo "<div class='alert alert-danger'>Error creating database: " . $conn->error . "</div>";
}

// Select database
$conn->select_db($dbname);

// Create leaderboard table
$sql = "CREATE TABLE IF NOT EXISTS leaderboard (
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
)";

if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>Table 'leaderboard' created successfully or already exists</div>";
} else {
    echo "<div class='alert alert-danger'>Error creating table: " . $conn->error . "</div>";
}

// Create questions table
$sql = "CREATE TABLE IF NOT EXISTS questions (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer INT(1) NOT NULL,
    topic VARCHAR(100) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX (topic),
    INDEX (is_active)
)";

if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>Table 'questions' created successfully or already exists</div>";
} else {
    echo "<div class='alert alert-danger'>Error creating questions table: " . $conn->error . "</div>";
}

// Insert sample data (optional - can be removed for production)
$sample_data = [
    ['CyberNinja', 14, 15, 93.33, 180, 'Excellent!'],
    ['SecurityPro', 12, 15, 80.00, 240, 'Very Good!'],
    ['HackDefender', 11, 15, 73.33, 195, 'Good!'],
    ['OWASPMaster', 13, 15, 86.67, 165, 'Excellent!'],
    ['KaliExpert', 10, 15, 66.67, 300, 'Fair']
];

foreach ($sample_data as $data) {
    // Check if username already exists
    $check_sql = "SELECT id FROM leaderboard WHERE username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $data[0]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO leaderboard (username, score, total_questions, percentage, time_taken, grade) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("siidss", $data[0], $data[1], $data[2], $data[3], $data[4], $data[5]);
        $stmt->execute();
    }
}

echo "<div class='alert alert-info'>Sample data inserted successfully</div>";

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Quiz App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .setup-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .setup-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 600px;
            width: 100%;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-continue {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-card text-center">
            <div class="feature-icon mb-4">
                <i class="fas fa-database"></i>
            </div>
            <h1 class="display-5 fw-bold text-dark mb-3">Database Setup Complete!</h1>
            <p class="lead text-muted mb-4">
                Your quiz application database has been configured successfully.
            </p>
            
            <div class="text-start mb-4">
                <h5 class="mb-3"><i class="fas fa-check-circle text-success me-2"></i>What was created:</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-database text-primary me-2"></i>Database: <code>quiz_app</code></li>
                    <li class="mb-2"><i class="fas fa-table text-primary me-2"></i>Table: <code>leaderboard</code></li>
                    <li class="mb-2"><i class="fas fa-columns text-primary me-2"></i>Fields: username, score, percentage, time_taken, grade, quiz_date</li>
                    <li class="mb-2"><i class="fas fa-chart-line text-primary me-2"></i>Sample data: 5 example quiz results</li>
                </ul>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                <a href="welcome.php" class="btn btn-continue">
                    <i class="fas fa-play me-2"></i>Go to Quiz App
                </a>
                <a href="leaderboard.php" class="btn btn-outline-primary">
                    <i class="fas fa-trophy me-2"></i>View Leaderboard
                </a>
            </div>
            
            <div class="mt-4 text-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Database configuration: MySQL/MariaDB with PHP mysqli extension
                </small>
            </div>
        </div>
    </div>
</body>
</html>
