<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit();
}

// Handle data clearing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    require_once 'config_filebased.php';
    
    // Clear all data
    $clearData = [
        'users' => [],
        'stats' => [
            'total_attempts' => 0,
            'created_date' => date('Y-m-d H:i:s')
        ]
    ];
    
    if (writeDatabase($clearData)) {
        $_SESSION['success'] = 'All quiz data cleared successfully!';
    } else {
        $_SESSION['error'] = 'Failed to clear data!';
    }
    
    header('Location: admin_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clear Data - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .admin-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 500px;
            width: 100%;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #dc3545, #c82333);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-danger-custom {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-danger-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-card text-center">
            <div class="feature-icon mb-4">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h1 class="display-5 fw-bold text-dark mb-3">Clear All Data</h1>
            <p class="lead text-muted mb-4">
                This will permanently delete all quiz data and user records.
            </p>
            
            <div class="alert alert-warning" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Warning:</strong> This action cannot be undone!
            </div>

            <form method="POST" class="mt-4">
                <div class="mb-4">
                    <label class="form-label">
                        <input type="checkbox" name="confirm" required>
                        I understand that this will delete all data permanently
                    </label>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-danger-custom btn-lg w-100">
                            <i class="fas fa-trash-alt me-2"></i>Clear All Data
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
