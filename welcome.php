<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OWASP Top 10 & Kali Linux Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .quiz-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 4rem 3rem;
            margin: 2rem 0;
            max-width: 500px;
            width: 100%;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-start {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-info {
            background: linear-gradient(45deg, #17a2b8, #138496);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(23, 162, 184, 0.4);
            color: white;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .topic-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin: 2px;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="quiz-card text-center">
                        <div class="feature-icon mb-4">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h1 class="display-5 fw-bold text-dark mb-3">Cybersecurity Quiz</h1>
                        <p class="lead text-muted mb-4">
                            Test your knowledge on OWASP Top 10 vulnerabilities and Kali Linux security tools
                        </p>
                        
                        <!-- <div class="mb-4">
                            <div class="d-flex">
                                <span class="topic-badge"><i class="fas fa-shield-alt me-1"></i>OWASP Top 10</span>
                                <span class="topic-badge ms-2"><i class="fab fa-linux me-1"></i>Kali Linux</span>
                                <span class="topic-badge ms-2"><i class="fas fa-shopping-basket me-1"></i>Juice Shop</span>
                                <span class="topic-badge ms-2"><i class="fas fa-lock me-1"></i>Web Security</span>
                            </div>
                        </div> -->

                        <div class="mb-3">
                            <a href="leaderboard.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-trophy me-2"></i>View Leaderboard
                            </a>
                            <a href="admin.php" class="btn btn-outline-secondary btn-sm ms-2">
                                <i class="fas fa-user-shield me-2"></i>Admin
                            </a>
                        </div>

                        <?php
// Clear session username if coming from a fresh visit (no form submission)
if (!isset($_POST['username']) && isset($_SESSION['username'])) {
    unset($_SESSION['username']);
}
                        
                        // Check if custom quiz exists
                        $customQuizExists = file_exists('custom_quiz.json');

                        // Get existing users for validation
                        require_once 'config_filebased.php';
                        $data = readDatabase();
                        $existingUsers = isset($data['users']) ? $data['users'] : [];
                        $currentTaker = getCurrentQuizTaker();
                        
                        // Get active questions count
                        require_once 'config_database.php';
                        $activeQuestions = getActiveQuestions();
                        $questionCount = count($activeQuestions);

                        // Check if user has already taken quiz
                        if (isset($_SESSION['username']) && !empty(trim($_SESSION['username']))) {
                            if (hasUserTakenQuiz($_SESSION['username'])) {
                                // Redirect to user results page instead of showing message
                                header('Location: user_results.php');
                                exit();
                            }
                        }
                        
                        // IP address checking disabled
                        // $userIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                        // if (hasIPTakenQuiz($userIP)) {
                        //     $existingUserByIP = getUserByIP($userIP);
                        //     echo '<div class="alert alert-danger" role="alert">';
                        //     echo '<i class="fas fa-ban me-2"></i>';
                        //     echo '<strong>Multiple Accounts Not Allowed!</strong><br>';
                        //     echo 'Someone from this IP address has already taken the quiz.<br>';
                        //     echo 'Existing user: <strong>' . htmlspecialchars($existingUserByIP['username']) . '</strong><br>';
                        //     echo 'Quiz taken on: ' . date('M j, Y', strtotime($existingUserByIP['quiz_date'])) . '<br>';
                        //     echo 'Please use a different device or network to take the quiz.';
                        //     echo '</div>';
                        // }
                        
                        if (isset($_SESSION['error'])) {
                            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error'] . '</div>';
                            unset($_SESSION['error']);
                        }
                        ?>
                        
                        <?php
                        // Show current quiz taker
                        if ($currentTaker) {
                            echo '<div class="alert alert-info" role="alert">';
                            echo '<i class="fas fa-user-clock me-2"></i>';
                            echo '<strong>Currently Taking Quiz:</strong> ' . htmlspecialchars($currentTaker['username']) . '<br>';
                            echo '<small>Started at: ' . date('g:i A', strtotime($currentTaker['start_time'])) . '</small><br>';
                            echo '</div>';
                        }
                        
                        if (isset($_SESSION['error'])) {
                            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error'] . '</div>';
                            unset($_SESSION['error']);
                        }
                        ?>

                        <form action="<?php echo $customQuizExists ? 'quiz_custom.php' : 'quiz.php'; ?>" method="POST" class="mt-4" id="quizForm">
                            <div class="mb-4">
                                <label for="username" class="form-label text-dark fw-semibold">
                                    <i class="fas fa-user me-2"></i>Enter Your Name
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="username" 
                                       name="username" 
                                       placeholder="Enter your name to start"
                                       required
                                       minlength="2"
                                       maxlength="50"
                                       onkeyup="checkUsername()">
                                <div class="form-text text-muted">
                                    <?php if ($customQuizExists): ?>
                                        <i class="fas fa-info-circle me-1"></i>
                                        Custom quiz is available! Each user can only take it once.
                                    <?php else: ?>
                                        Please provide your name before starting quiz
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-start btn-lg text-white" id="startBtn">
                                    <i class="fas fa-play me-2"></i>Start Quiz
                                </button>
                            </div>
                        </form>

                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                <?php echo $questionCount; ?> questions • Multiple Choice • Based on OWASP Top 10 2026
                            </small>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-code me-1"></i>
                                <strong>Created by CLT Team</strong>
                            </small>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-users me-1"></i>
                                <strong>Team CLT Members:</strong> Casino, Jefferson F. Ledesma, Christian Renz N. Trinidad, Ronald John C.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let existingUsers = <?php echo json_encode(array_map(function($user) { return $user['username']; }, isset($data['users']) ? $data['users'] : [])); ?>;
        
        function checkUsername() {
            const username = document.getElementById('username').value.trim();
            const startBtn = document.getElementById('startBtn');
            const form = document.getElementById('quizForm');
            
            if (existingUsers.includes(username)) {
                startBtn.disabled = false;
                startBtn.innerHTML = '<i class="fas fa-chart-line me-2"></i>View Results';
                startBtn.classList.remove('btn-start');
                startBtn.classList.add('btn-info');
                // Change form action to user_results for existing users
                form.action = 'user_results.php';
            } else {
                startBtn.disabled = false;
                startBtn.innerHTML = '<i class="fas fa-play me-2"></i>Start Quiz';
                startBtn.classList.remove('btn-info');
                startBtn.classList.add('btn-start');
                // Restore original form action for new users
                <?php if ($customQuizExists): ?>
                    form.action = 'quiz_custom.php';
                <?php else: ?>
                    form.action = 'quiz.php';
                <?php endif; ?>
            }
        }
        
        // Check username on page load if value exists
        document.addEventListener('DOMContentLoaded', function() {
            checkUsername();
        });
    </script>
</body>
</html>
