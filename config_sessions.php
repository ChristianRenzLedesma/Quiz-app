<?php
// Session management functions for preventing duplicate logins

require_once 'config.php';

// Create active_sessions table if it doesn't exist
function createSessionsTable() {
    try {
        $conn = createConnection();
        
        $sql = "CREATE TABLE IF NOT EXISTS active_sessions (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            session_id VARCHAR(255) NOT NULL,
            ip_address VARCHAR(45) NOT NULL,
            user_agent TEXT,
            last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_username (username),
            INDEX (session_id),
            INDEX (last_activity)
        )";
        
        $conn->query($sql);
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error creating sessions table: " . $e->getMessage());
        return false;
    }
}

// Check if user is already logged in on another device
function isUserAlreadyLoggedIn($username) {
    try {
        $conn = createConnection();
        
        $sql = "SELECT session_id, ip_address, user_agent, last_activity 
                FROM active_sessions 
                WHERE username = ? 
                AND last_activity > DATE_SUB(NOW(), INTERVAL 2 HOUR)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $session = $result->fetch_assoc();
            $stmt->close();
            $conn->close();
            return $session;
        }
        
        $stmt->close();
        $conn->close();
        return false;
        
    } catch (Exception $e) {
        error_log("Error checking user session: " . $e->getMessage());
        return false;
    }
}

// Register new user session
function registerUserSession($username, $sessionId, $ipAddress = '', $userAgent = '') {
    try {
        $conn = createConnection();
        
        // Remove any existing sessions for this username
        $deleteSql = "DELETE FROM active_sessions WHERE username = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("s", $username);
        $deleteStmt->execute();
        $deleteStmt->close();
        
        // Insert new session
        $sql = "INSERT INTO active_sessions (username, session_id, ip_address, user_agent) 
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                session_id = VALUES(session_id),
                ip_address = VALUES(ip_address),
                user_agent = VALUES(user_agent),
                last_activity = CURRENT_TIMESTAMP";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $sessionId, $ipAddress, $userAgent);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error registering user session: " . $e->getMessage());
        return false;
    }
}

// Remove user session (logout)
function removeUserSession($username) {
    try {
        $conn = createConnection();
        
        $sql = "DELETE FROM active_sessions WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error removing user session: " . $e->getMessage());
        return false;
    }
}

// Clean up expired sessions (older than 2 hours)
function cleanupExpiredSessions() {
    try {
        $conn = createConnection();
        
        $sql = "DELETE FROM active_sessions 
                WHERE last_activity < DATE_SUB(NOW(), INTERVAL 2 HOUR)";
        
        $conn->query($sql);
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error cleaning up expired sessions: " . $e->getMessage());
        return false;
    }
}

// Update session activity
function updateSessionActivity($username) {
    try {
        $conn = createConnection();
        
        $sql = "UPDATE active_sessions 
                SET last_activity = CURRENT_TIMESTAMP 
                WHERE username = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error updating session activity: " . $e->getMessage());
        return false;
    }
}

// Get current session info
function getCurrentSessionInfo($username) {
    try {
        $conn = createConnection();
        
        $sql = "SELECT ip_address, user_agent, last_activity, created_at 
                FROM active_sessions 
                WHERE username = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $session = $result->fetch_assoc();
            $stmt->close();
            $conn->close();
            return $session;
        }
        
        $stmt->close();
        $conn->close();
        return false;
        
    } catch (Exception $e) {
        error_log("Error getting session info: " . $e->getMessage());
        return false;
    }
}
?>
