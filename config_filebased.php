<?php
// File-based Database Configuration for Quiz App Leaderboard

$dataFile = 'leaderboard_data.json';

// Check if user has already taken the quiz
function hasUserTakenQuiz($username) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users'])) {
            return false;
        }
        
        foreach ($data['users'] as $user) {
            if ($user['username'] === $username) {
                return true;
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Check if IP address has already taken the quiz
function hasIPTakenQuiz($ipAddress) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users'])) {
            return false;
        }
        
        foreach ($data['users'] as $user) {
            if (isset($user['ip_address']) && $user['ip_address'] === $ipAddress) {
                return true;
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Get user by IP address
function getUserByIP($ipAddress) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users'])) {
            return null;
        }
        
        foreach ($data['users'] as $user) {
            if (isset($user['ip_address']) && $user['ip_address'] === $ipAddress) {
                return $user;
            }
        }
        
        return null;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Get user's quiz attempt
function getUserQuizAttempt($username) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users'])) {
            return null;
        }
        
        foreach ($data['users'] as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }
        
        return null;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Set current quiz taker
function setCurrentQuizTaker($username) {
    global $dataFile;
    $data = readDatabase();
    $data['current_taker'] = [
        'username' => $username,
        'start_time' => date('Y-m-d H:i:s')
    ];
    writeDatabase($data);
}

// Get current quiz taker
function getCurrentQuizTaker() {
    global $dataFile;
    $data = readDatabase();
    return isset($data['current_taker']) ? $data['current_taker'] : null;
}

// Clear current quiz taker
function clearCurrentQuizTaker() {
    global $dataFile;
    $data = readDatabase();
    unset($data['current_taker']);
    writeDatabase($data);
}
function initializeDatabase() {
    global $dataFile;
    if (!file_exists($dataFile)) {
        $initialData = [
            'users' => [],
            'stats' => [
                'total_attempts' => 0,
                'created_date' => date('Y-m-d H:i:s')
            ]
        ];
        file_put_contents($dataFile, json_encode($initialData, JSON_PRETTY_PRINT));
    }
}

// Read database
function readDatabase() {
    global $dataFile;
    initializeDatabase();
    $data = file_get_contents($dataFile);
    return json_decode($data, true);
}

// Write to database
function writeDatabase($data) {
    global $dataFile;
    return file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
}

// Save quiz score to file-based database (different from MySQL version)
function saveQuizScoreFile($username, $score, $totalQuestions, $percentage, $timeTaken, $grade, $answers = []) {
    try {
        $data = readDatabase();
        
        // IP address tracking disabled
        // $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        $newUser = [
            'username' => $username,
            'score' => $score,
            'total_questions' => $totalQuestions,
            'percentage' => round($percentage, 2),
            'time_taken' => $timeTaken,
            'grade' => $grade,
            // 'ip_address' => '', // IP tracking disabled
            'quiz_date' => date('Y-m-d H:i:s'),
            'answers' => $answers // Store detailed answers
        ];
        
        $data['users'][] = $newUser;
        $data['stats']['total_attempts']++;
        
        if (writeDatabase($data)) {
            return true;
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

// Get leaderboard data (file-based version)
function getLeaderboardFile($limit = 50) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users']) || empty($data['users'])) {
            return [];
        }
        
        // Sort by percentage DESC, then time_taken ASC
        usort($data['users'], function($a, $b) {
            if ($a['percentage'] == $b['percentage']) {
                return $a['time_taken'] - $b['time_taken'];
            }
            return $b['percentage'] - $a['percentage'];
        });
        
        return array_slice($data['users'], 0, $limit);
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return [];
    }
}

// Get user's best score (file-based version)
function getUserBestScoreFile($username) {
    try {
        $data = readDatabase();
        
        if (!isset($data['users'])) {
            return null;
        }
        
        $userScores = array_filter($data['users'], function($user) use ($username) {
            return $user['username'] === $username;
        });
        
        if (empty($userScores)) {
            return null;
        }
        
        $bestScore = [
            'best_percentage' => max(array_column($userScores, 'percentage')),
            'best_time' => min(array_column($userScores, 'time_taken'))
        ];
        
        return $bestScore;
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}

// Get leaderboard statistics (file-based version)
function getLeaderboardStatsFile() {
    try {
        $data = readDatabase();
        
        if (!isset($data['users']) || empty($data['users'])) {
            return [
                'total_attempts' => 0,
                'avg_percentage' => 0,
                'highest_percentage' => 0,
                'avg_time' => 0
            ];
        }
        
        $users = $data['users'];
        $totalAttempts = count($users);
        $avgPercentage = array_sum(array_column($users, 'percentage')) / $totalAttempts;
        $highestPercentage = max(array_column($users, 'percentage'));
        $avgTime = array_sum(array_column($users, 'time_taken')) / $totalAttempts;
        
        return [
            'total_attempts' => $totalAttempts,
            'avg_percentage' => round($avgPercentage, 2),
            'highest_percentage' => round($highestPercentage, 2),
            'avg_time' => round($avgTime)
        ];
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
