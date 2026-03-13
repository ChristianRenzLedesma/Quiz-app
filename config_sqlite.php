<?php
// SQLite Database Configuration for Quiz App Leaderboard

// Create database connection
function createConnection() {
    try {
        $db = new SQLite3('quiz_app.db');
        $db->busyTimeout(5000); // 5 second timeout
        return $db;
    } catch (Exception $e) {
        throw new Exception("SQLite connection failed: " . $e->getMessage());
    }
}

// Save quiz score to database
function saveQuizScore($username, $score, $totalQuestions, $percentage, $timeTaken, $grade) {
    try {
        $db = createConnection();
        
        $stmt = $db->prepare("INSERT INTO leaderboard (username, score, total_questions, percentage, time_taken, grade) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bindValue(1, $username);
        $stmt->bindValue(2, $score);
        $stmt->bindValue(3, $totalQuestions);
        $stmt->bindValue(4, $percentage);
        $stmt->bindValue(5, $timeTaken);
        $stmt->bindValue(6, $grade);
        $stmt->execute();
        
        $db->close();
        return true;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Get leaderboard data
function getLeaderboard($limit = 50) {
    try {
        $db = createConnection();
        
        $sql = "SELECT username, score, total_questions, percentage, time_taken, grade, quiz_date 
                FROM leaderboard 
                ORDER BY percentage DESC, time_taken ASC 
                LIMIT ?";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $limit);
        $result = $stmt->execute();
        
        $leaderboard = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $leaderboard[] = $row;
        }
        
        $db->close();
        return $leaderboard;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

// Get user's best score
function getUserBestScore($username) {
    try {
        $db = createConnection();
        
        $sql = "SELECT MAX(percentage) as best_percentage, MIN(time_taken) as best_time 
                FROM leaderboard WHERE username = ?";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $username);
        $result = $stmt->execute();
        
        $bestScore = $result->fetchArray(SQLITE3_ASSOC);
        
        $db->close();
        return $bestScore;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Get leaderboard statistics
function getLeaderboardStats() {
    try {
        $db = createConnection();
        
        $sql = "SELECT 
                COUNT(*) as total_attempts,
                AVG(percentage) as avg_percentage,
                MAX(percentage) as highest_percentage,
                AVG(time_taken) as avg_time
              FROM leaderboard";
        $result = $db->query($sql);
        $stats = $result->fetchArray(SQLITE3_ASSOC);
        
        $db->close();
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
