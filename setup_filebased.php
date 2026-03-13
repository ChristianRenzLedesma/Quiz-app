<?php
// File-based database setup for Quiz App Leaderboard

$dataFile = 'leaderboard_data.json';

// Initialize data structure
$initialData = [
    'users' => [
        ['username' => 'CyberNinja', 'score' => 14, 'total_questions' => 15, 'percentage' => 93.33, 'time_taken' => 180, 'grade' => 'Excellent!', 'quiz_date' => date('Y-m-d H:i:s')],
        ['username' => 'SecurityPro', 'score' => 12, 'total_questions' => 15, 'percentage' => 80.00, 'time_taken' => 240, 'grade' => 'Very Good!', 'quiz_date' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['username' => 'HackDefender', 'score' => 11, 'total_questions' => 15, 'percentage' => 73.33, 'time_taken' => 195, 'grade' => 'Good!', 'quiz_date' => date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['username' => 'OWASPMaster', 'score' => 13, 'total_questions' => 15, 'percentage' => 86.67, 'time_taken' => 165, 'grade' => 'Excellent!', 'quiz_date' => date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['username' => 'KaliExpert', 'score' => 10, 'total_questions' => 15, 'percentage' => 66.67, 'time_taken' => 300, 'grade' => 'Fair', 'quiz_date' => date('Y-m-d H:i:s', strtotime('-4 days'))]
    ],
    'stats' => [
        'total_attempts' => 5,
        'created_date' => date('Y-m-d H:i:s')
    ]
];

// Save initial data
if (file_put_contents($dataFile, json_encode($initialData, JSON_PRETTY_PRINT))) {
    echo "<div class='alert alert-success'>File-based database created successfully!</div>";
    echo "<div class='alert alert-info'>Data file: <code>{$dataFile}</code></div>";
    echo "<div class='alert alert-success'>Sample data: 5 quiz results inserted</div>";
} else {
    echo "<div class='alert alert-danger'>Failed to create database file</div>";
}

// Test reading data
$testData = json_decode(file_get_contents($dataFile), true);
if ($testData && isset($testData['users'])) {
    echo "<div class='alert alert-success'>Database test passed! Records: " . count($testData['users']) . "</div>";
} else {
    echo "<div class='alert alert-danger'>Database test failed</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File-based Database Setup - Quiz App</title>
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
            <h1 class="display-5 fw-bold text-dark mb-3">File-based Database Ready!</h1>
            <p class="lead text-muted mb-4">
                Your quiz application database has been configured using a simple file-based system.
            </p>
            
            <div class="text-start mb-4">
                <h5 class="mb-3"><i class="fas fa-check-circle text-success me-2"></i>What was created:</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-file-code text-primary me-2"></i>Database: <code>leaderboard_data.json</code></li>
                    <li class="mb-2"><i class="fas fa-users text-primary me-2"></i>Users: Sample quiz results</li>
                    <li class="mb-2"><i class="fas fa-chart-line text-primary me-2"></i>Sample data: 5 example results</li>
                    <li class="mb-2"><i class="fas fa-bolt text-primary me-2"></i>No database server required</li>
                    <li class="mb-2"><i class="fas fa-shield-alt text-primary me-2"></i>Simple and reliable</li>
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
                    Database configuration: JSON file-based storage with PHP
                </small>
            </div>
        </div>
    </div>
</body>
</html>
