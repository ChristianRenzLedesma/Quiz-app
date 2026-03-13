<?php
require_once 'config_sessions.php';

echo "<h2>Session Cleanup Tool</h2>";

// Clean up all expired sessions
if (cleanupExpiredSessions()) {
    echo "<div class='alert alert-success'>✅ Expired sessions cleaned up.</div>";
}

// Remove all active sessions (force clear)
try {
    $conn = createConnection();
    
    $sql = "DELETE FROM active_sessions";
    $conn->query($sql);
    
    echo "<div class='alert alert-warning'>⚠️ All active sessions have been cleared.</div>";
    echo "<div class='alert alert-info'>🔄 You can now login again with any username.</div>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>❌ Error clearing sessions: " . $e->getMessage() . "</div>";
}

echo "<div class='mt-3'>";
echo "<a href='welcome.php' class='btn btn-primary me-2'>🏠 Return to Quiz</a>";
echo "<a href='setup_sessions.php' class='btn btn-secondary'>🔧 Session Setup</a>";
echo "</div>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Cleanup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-white p-4 rounded shadow">
                    <!-- PHP output will appear here -->
                </div>
            </div>
        </div>
    </div>
</body>
</html>
