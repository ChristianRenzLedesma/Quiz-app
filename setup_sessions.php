<?php
// Setup script for session management
require_once 'config_sessions.php';

echo "<h2>Session Management Setup</h2>";

// Create the sessions table
if (createSessionsTable()) {
    echo "<div class='alert alert-success'>✅ Active sessions table created successfully!</div>";
} else {
    echo "<div class='alert alert-danger'>❌ Error creating sessions table. Check database connection.</div>";
}

// Clean up any expired sessions
if (cleanupExpiredSessions()) {
    echo "<div class='alert alert-info'>🧹 Expired sessions cleaned up.</div>";
}

echo "<div class='alert alert-info'>";
echo "<strong>Features implemented:</strong><br>";
echo "• Prevents duplicate logins with same username<br>";
echo "• Tracks active sessions with IP and user agent<br>";
echo "• Automatic session cleanup after 2 hours<br>";
echo "• Session validation on quiz pages<br>";
echo "• Automatic logout when quiz is completed<br>";
echo "</div>";

echo "<div class='mt-3'>";
echo "<a href='welcome.php' class='btn btn-primary'>Go to Quiz App</a>";
echo "</div>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Management Setup</title>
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
