<?php
// SQLite Database setup script for Quiz App Leaderboard

try {
    // Create SQLite database file
    $db = new SQLite3('quiz_app.db');
    
    echo "<div class='alert alert-success'>SQLite database 'quiz_app.db' created successfully</div>";
    
    // Create leaderboard table
    $sql = "CREATE TABLE IF NOT EXISTS leaderboard (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        score INTEGER NOT NULL,
        total_questions INTEGER NOT NULL,
        percentage REAL NOT NULL,
        time_taken INTEGER NOT NULL,
        quiz_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        grade TEXT NOT NULL
    )";
    
    if ($db->exec($sql)) {
        echo "<div class='alert alert-success'>Table 'leaderboard' created successfully</div>";
    } else {
        echo "<div class='alert alert-danger'>Error creating table: " . $db->lastErrorMsg() . "</div>";
    }
    
    // Create indexes for better performance
    $db->exec("CREATE INDEX IF NOT EXISTS idx_score ON leaderboard(score)");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_percentage ON leaderboard(percentage)");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_quiz_date ON leaderboard(quiz_date)");
    
    echo "<div class='alert alert-info'>Database indexes created successfully</div>";
    
    // Insert sample data
    $sample_data = [
        ['CyberNinja', 14, 15, 93.33, 180, 'Excellent!'],
        ['SecurityPro', 12, 15, 80.00, 240, 'Very Good!'],
        ['HackDefender', 11, 15, 73.33, 195, 'Good!'],
        ['OWASPMaster', 13, 15, 86.67, 165, 'Excellent!'],
        ['KaliExpert', 10, 15, 66.67, 300, 'Fair']
    ];
    
    foreach ($sample_data as $data) {
        // Check if username already exists
        $stmt = $db->prepare("SELECT id FROM leaderboard WHERE username = ?");
        $stmt->bindValue(1, $data[0]);
        $result = $stmt->execute();
        
        $existing = $result->fetchArray(SQLITE3_ASSOC);
        
        if (!$existing) {
            $insert_sql = "INSERT INTO leaderboard (username, score, total_questions, percentage, time_taken, grade) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($insert_sql);
            $stmt->bindValue(1, $data[0]);
            $stmt->bindValue(2, $data[1]);
            $stmt->bindValue(3, $data[2]);
            $stmt->bindValue(4, $data[3]);
            $stmt->bindValue(5, $data[4]);
            $stmt->bindValue(6, $data[5]);
            $stmt->execute();
        }
    }
    
    echo "<div class='alert alert-info'>Sample data inserted successfully</div>";
    
    // Test query to verify setup
    $result = $db->query("SELECT COUNT(*) as count FROM leaderboard");
    $count = $result->fetchArray(SQLITE3_ASSOC)['count'];
    echo "<div class='alert alert-success'>Database setup complete! Total records: {$count}</div>";
    
    $db->close();
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Database setup failed: " . $e->getMessage() . "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQLite Database Setup - Quiz App</title>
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
            <h1 class="display-5 fw-bold text-dark mb-3">SQLite Database Setup Complete!</h1>
            <p class="lead text-muted mb-4">
                Your quiz application database has been configured successfully using SQLite.
            </p>
            
            <div class="text-start mb-4">
                <h5 class="mb-3"><i class="fas fa-check-circle text-success me-2"></i>What was created:</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-database text-primary me-2"></i>Database: <code>quiz_app.db</code> (SQLite)</li>
                    <li class="mb-2"><i class="fas fa-table text-primary me-2"></i>Table: <code>leaderboard</code></li>
                    <li class="mb-2"><i class="fas fa-columns text-primary me-2"></i>Fields: username, score, percentage, time_taken, grade, quiz_date</li>
                    <li class="mb-2"><i class="fas fa-chart-line text-primary me-2"></i>Sample data: 5 example quiz results</li>
                    <li class="mb-2"><i class="fas fa-bolt text-primary me-2"></i>No MySQL required - uses SQLite</li>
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
                    Database configuration: SQLite with PHP SQLite3 extension
                </small>
            </div>
        </div>
    </div>
</body>
</html>
