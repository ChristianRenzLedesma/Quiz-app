<?php
// Database Configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'quiz_app');

// Create database connection
function createConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Save quiz score to database
function saveQuizScore($username, $score, $totalQuestions, $percentage, $timeTaken, $grade) {
    try {
        $conn = createConnection();
        
        $stmt = $conn->prepare("INSERT INTO leaderboard (username, score, total_questions, percentage, time_taken, grade) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siidss", $username, $score, $totalQuestions, $percentage, $timeTaken, $grade);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Get leaderboard data
function getLeaderboard($limit = 50) {
    try {
        $conn = createConnection();
        
        $sql = "SELECT username, score, total_questions, percentage, time_taken, grade, quiz_date 
                FROM leaderboard 
                ORDER BY percentage DESC, time_taken ASC 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $leaderboard = [];
        
        while ($row = $result->fetch_assoc()) {
            $leaderboard[] = $row;
        }
        
        $stmt->close();
        $conn->close();
        
        return $leaderboard;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

// Get user's best score
function getUserBestScore($username) {
    try {
        $conn = createConnection();
        
        $sql = "SELECT MAX(percentage) as best_percentage, MIN(time_taken) as best_time 
                FROM leaderboard WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $bestScore = $result->fetch_assoc();
        
        $stmt->close();
        $conn->close();
        
        return $bestScore;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Get leaderboard statistics
function getLeaderboardStats() {
    try {
        $conn = createConnection();
        
        $sql = "SELECT 
                COUNT(*) as total_attempts,
                AVG(percentage) as avg_percentage,
                MAX(percentage) as highest_percentage,
                AVG(time_taken) as avg_time
              FROM leaderboard";
        $result = $conn->query($sql);
        $stats = $result->fetch_assoc();
        
        $conn->close();
        
        return $stats;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return [
            'total_attempts' => 0,
            'avg_percentage' => 0,
            'highest_percentage' => 0,
            'avg_time' => 0
        ];
    }
}
?>
