<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit();
}

// Show success/error messages
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert">';
    echo '<i class="fas fa-check-circle me-2"></i>' . $_SESSION['success'];
    echo '</div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert">';
    echo '<i class="fas fa-exclamation-triangle me-2"></i>' . $_SESSION['error'];
    echo '</div>';
    unset($_SESSION['error']);
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit();
}

// Load quiz data
require_once 'config_filebased.php';
$data = readDatabase();
$users = isset($data['users']) ? $data['users'] : [];
$currentTaker = getCurrentQuizTaker();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cybersecurity Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
            font-size: 18px;
        }
        .admin-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            font-size: 16px;
        }
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-admin {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .user-row {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        .user-row:hover {
            background-color: #f8f9ff;
            transform: translateX(5px);
            border-left-color: #667eea;
        }
        .grade-badge {
            padding: 5px 15px;
            font-size: 14px;
            font-weight: 600;
        }
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
        }
        h1 { font-size: 2.5rem; }
        h2 { font-size: 2rem; }
        h3 { font-size: 1.75rem; }
        h4 { font-size: 1.5rem; }
        h5 { font-size: 1.25rem; }
        h6 { font-size: 1.1rem; }
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .grade-excellent { background: linear-gradient(45deg, #28a745, #20c997); color: white; }
        .grade-verygood { background: linear-gradient(45deg, #007bff, #6610f2); color: white; }
        .grade-good { background: linear-gradient(45deg, #17a2b8, #138496); color: white; }
        .grade-fair { background: linear-gradient(45deg, #ffc107, #e0a800); color: white; }
        .grade-poor { background: linear-gradient(45deg, #dc3545, #c82333); color: white; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="container">
            <!-- Header -->
            <div class="admin-card">
                <div class="row align-items-center mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon me-3">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <h4 class="mb-0">Admin Dashboard</h4>
                                <small class="text-muted">Quiz Management System</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end">
                            <span class="badge bg-primary me-2">
                                <i class="fas fa-user me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                            </span>
                            <a href="?logout=1" class="btn btn-danger btn-sm">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="admin-card">
                <h4 class="mb-4">
                    <i class="fas fa-chart-line me-2"></i>
                    Quiz Statistics
                </h4>
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="feature-icon mb-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="h5 mb-0"><?php echo count($users); ?></div>
                        <small>Total Users</small>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-icon mb-2">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="h5 mb-0">
                            <?php 
                            $avgScore = count($users) > 0 ? array_sum(array_column($users, 'percentage')) / count($users) : 0;
                            echo round($avgScore, 1); 
                            ?>%
                        </div>
                        <small>Average Score</small>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-icon mb-2">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="h5 mb-0">
                            <?php 
                            $highestScore = count($users) > 0 ? max(array_column($users, 'percentage')) : 0;
                            echo $highestScore; 
                            ?>%
                        </div>
                        <small>Highest Score</small>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-icon mb-2">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="h5 mb-0">
                            <?php 
                            $avgTime = count($users) > 0 ? array_sum(array_column($users, 'time_taken')) / count($users) : 0;
                            echo round($avgTime / 60, 1); 
                            ?>m
                        </div>
                        <small>Average Time</small>
                    </div>
                </div>
            </div>

            <!-- Current Quiz Taker -->
            <?php if ($currentTaker): ?>
                <div class="admin-card">
                    <div class="alert alert-info">
                        <i class="fas fa-user-clock me-2"></i>
                        <strong>Currently Taking Quiz:</strong> <?php echo htmlspecialchars($currentTaker['username']); ?><br>
                        <small>Started at: <?php echo date('g:i A', strtotime($currentTaker['start_time'])); ?></small>
                    </div>
                </div>
            <?php endif; ?>

            <!-- User Management -->
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">
                        <i class="fas fa-users me-2"></i>
                        User Management
                    </h4>
                    <div>
                        <span class="badge bg-success">
                            <?php echo count($users); ?> Users
                        </span>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Time</th>
                                <th>Grade</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No quiz attempts yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <?php 
                                    $gradeClass = '';
                                    switch($user['grade']) {
                                        case 'Excellent!': $gradeClass = 'grade-excellent'; break;
                                        case 'Very Good!': $gradeClass = 'grade-verygood'; break;
                                        case 'Good!': $gradeClass = 'grade-good'; break;
                                        case 'Fair': $gradeClass = 'grade-fair'; break;
                                        default: $gradeClass = 'grade-poor'; break;
                                    }
                                    
                                    $timeMinutes = floor($user['time_taken'] / 60);
                                    $timeSeconds = $user['time_taken'] % 60;
                                    $timeDisplay = $timeMinutes . ':' . str_pad($timeSeconds, 2, '0', STR_PAD_LEFT);
                                    ?>
                                    <tr class="user-row">
                                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                        <td><?php echo $user['score']; ?>/<?php echo $user['total_questions']; ?></td>
                                        <td><strong><?php echo $user['percentage']; ?>%</strong></td>
                                        <td><i class="fas fa-clock me-1"></i><?php echo $timeDisplay; ?></td>
                                        <td><span class="grade-badge <?php echo $gradeClass; ?>"><?php echo $user['grade']; ?></span></td>
                                        <td><small><?php echo date('M j, Y', strtotime($user['quiz_date'])); ?></small></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteUser('<?php echo $user['username']; ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="admin-card">
                <h4 class="mb-4">
                    <i class="fas fa-tools me-2"></i>
                    Quick Actions
                </h4>
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <a href="admin_manage_questions.php" class="btn btn-admin btn-lg w-100">
                            <i class="fas fa-question-circle me-2"></i>Manage Questions
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="admin_create_quiz.php" class="btn btn-admin btn-lg w-100">
                            <i class="fas fa-edit me-2"></i>Create Quiz
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="welcome.php" class="btn btn-admin btn-lg w-100">
                            <i class="fas fa-play me-2"></i>Go to Quiz
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="leaderboard.php" class="btn btn-admin btn-lg w-100">
                            <i class="fas fa-trophy me-2"></i>View Leaderboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteUser(username) {
            if (confirm('Are you sure you want to delete ' + username + '?')) {
                window.location.href = 'admin_delete_user.php?username=' + encodeURIComponent(username);
            }
        }
        
        function clearAllData() {
            if (confirm('Are you sure you want to delete all quiz data? This cannot be undone.')) {
                window.location.href = 'admin_clear_data.php';
            }
        }
        
        // Auto-refresh every 30 seconds to show current quiz taker
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
