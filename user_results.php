<?php
session_start();

// Check if user is coming from welcome page with username
if (!isset($_SESSION['username']) || empty(trim($_SESSION['username']))) {
    header('Location: welcome.php');
    exit();
}

// Load quiz data
require_once 'config_filebased.php';
$username = $_SESSION['username'];
$userAttempts = [];

// Get all user attempts
$data = readDatabase();
if (isset($data['users'])) {
    foreach ($data['users'] as $user) {
        if ($user['username'] === $username) {
            $userAttempts[] = $user;
        }
    }
}

// If no attempts found, redirect to welcome page
if (empty($userAttempts)) {
    unset($_SESSION['username']);
    header('Location: welcome.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Quiz Results - Cybersecurity Quiz</title>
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
        .results-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            max-width: 800px;
            width: 100%;
        }
        .attempt-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            border: 2px solid #e3e8ff;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }
        .attempt-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
        }
        .attempt-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #495057;
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .attempt-date {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        .grade-badge {
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 1.3rem;
            display: inline-block;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
            letter-spacing: 0.5px;
        }
        .grade-excellent { background: linear-gradient(45deg, #28a745, #20c997); color: white; }
        .grade-verygood { background: linear-gradient(45deg, #007bff, #6610f2); color: white; }
        .grade-good { background: linear-gradient(45deg, #17a2b8, #138496); color: white; }
        .grade-fair { background: linear-gradient(45deg, #ffc107, #e0a800); color: white; }
        .grade-poor { background: linear-gradient(45deg, #dc3545, #c82333); color: white; }
        .score-display {
            font-size: 2.5rem;
            font-weight: 800;
            color: #495057;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .answer-card {
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid;
        }
        .answer-correct {
            background-color: #d4edda;
            border-left-color: #28a745;
        }
        .answer-incorrect {
            background-color: #f8d7da;
            border-left-color: #dc3545;
        }
        .best-attempt {
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #f0fff4 0%, #ffffff 100%);
        }
        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 15px 30px;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .attempt-card .fw-bold.fs-4 {
            font-size: 2rem;
            font-weight: 800;
            color: #495057;
        }
        .attempt-card .text-muted.fs-5 {
            font-size: 1.4rem;
            font-weight: 600;
            color: #6c757d;
        }
        .attempt-card .badge.bg-secondary.fs-6 {
            font-size: 1rem;
            font-weight: 600;
            padding: 8px 16px;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="results-card text-center">
                        <div class="feature-icon mb-4">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h1 class="display-5 fw-bold text-dark mb-3">Your Quiz Results</h1>
                        <p class="lead text-muted mb-4">
                            Welcome back, <strong><?php echo htmlspecialchars($username); ?></strong>!
                        </p>
                        
                        <div class="mb-4">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                You have already completed this quiz. Here are your previous results.
                            </div>
                        </div>

                        <?php if (count($userAttempts) > 0): ?>
                            <!-- Best Attempt Summary -->
                            <?php
                            $bestAttempt = $userAttempts[0];
                            $bestPercentage = 0;
                            foreach ($userAttempts as $attempt) {
                                if ($attempt['percentage'] > $bestPercentage) {
                                    $bestPercentage = $attempt['percentage'];
                                    $bestAttempt = $attempt;
                                }
                            }
                            ?>
                            
                            <div class="attempt-card best-attempt mb-4">
                                <h5 class="mb-3">
                                    <i class="fas fa-trophy text-warning me-2"></i>
                                    Your Best Attempt
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="score-display">
                                            <?php echo $bestAttempt['score']; ?>/<?php echo $bestAttempt['total_questions']; ?>
                                        </div>
                                        <div class="text-muted">Score</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="score-display">
                                            <?php echo $bestAttempt['percentage']; ?>%
                                        </div>
                                        <div class="text-muted">Percentage</div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="grade-badge <?php echo 'grade-' . strtolower(str_replace(' ', '', $bestAttempt['grade'])); ?>">
                                        <?php echo htmlspecialchars($bestAttempt['grade']); ?>
                                    </span>
                                    <span class="badge bg-secondary ms-2">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo $bestAttempt['time_taken']; ?>s
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('M j, Y g:i A', strtotime($bestAttempt['quiz_date'])); ?>
                                    </small>
                                </div>
                            </div>

                            <!-- All Attempts -->
                            <h5 class="mb-3">
                                <i class="fas fa-history me-2"></i>
                                All Your Attempts (<?php echo count($userAttempts); ?>)
                            </h5>
                            
                            <?php foreach ($userAttempts as $index => $attempt): ?>
                                <div class="attempt-card">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="attempt-number">Attempt #<?php echo $index + 1; ?></div>
                                            <div class="attempt-date">
                                                <?php echo date('M j, Y g:i A', strtotime($attempt['quiz_date'])); ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold fs-4"><?php echo $attempt['score']; ?>/<?php echo $attempt['total_questions']; ?></div>
                                            <div class="text-muted fs-5"><?php echo $attempt['percentage']; ?>%</div>
                                        </div>
                                    </div>
                                    <div class="mt-3 d-flex justify-content-between align-items-center">
                                        <span class="grade-badge <?php echo 'grade-' . strtolower(str_replace(' ', '', $attempt['grade'])); ?>">
                                            <?php echo htmlspecialchars($attempt['grade']); ?>
                                        </span>
                                        <span class="badge bg-secondary fs-6">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo $attempt['time_taken']; ?>s
                                        </span>
                                    </div>
                                    
                                    <!-- Show detailed answers if available -->
                                    <?php if (isset($attempt['answers']) && !empty($attempt['answers'])): ?>
                                        <div class="mt-4">
                                            <button class="btn btn-sm btn-outline-primary" onclick="toggleUserAnswers(<?php echo $index; ?>)">
                                                <i class="fas fa-eye me-1"></i>View Detailed Answers
                                            </button>
                                        </div>
                                        <div id="user-answers-<?php echo $index; ?>" style="display: none;" class="mt-3">
                                            <h6 class="mb-3">
                                                <i class="fas fa-list-check me-2"></i>
                                                Question Breakdown
                                            </h6>
                                            <?php foreach ($attempt['answers'] as $qIndex => $answer): ?>
                                                <div class="answer-card mb-3 p-3 rounded <?php echo $answer['is_correct'] ? 'answer-correct' : 'answer-incorrect'; ?>">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <div>
                                                            <span class="badge bg-secondary me-2"><?php echo $qIndex + 1; ?></span>
                                                            <span class="topic-badge"><?php echo $answer['topic'] ?? 'General'; ?></span>
                                                        </div>
                                                        <div class="ms-auto">
                                                            <?php if ($answer['is_correct']): ?>
                                                                <i class="fas fa-check-circle text-success"></i> Correct
                                                            <?php else: ?>
                                                                <i class="fas fa-times-circle text-danger"></i> Incorrect
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <h6 class="mb-2"><?php echo htmlspecialchars($answer['question']); ?></h6>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <small class="text-muted">Your Answer:</small>
                                                            <div class="fw-bold <?php echo $answer['is_correct'] ? 'text-success' : 'text-danger'; ?>">
                                                                <?php 
                                                                if ($answer['user_answer'] >= 0 && isset($answer['options'][$answer['user_answer']])) {
                                                                    $optionLetter = chr(65 + $answer['user_answer']);
                                                                    echo $optionLetter . ') ' . htmlspecialchars($answer['options'][$answer['user_answer']]);
                                                                } else {
                                                                    echo '<span class="text-danger">Not answered</span>';
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <small class="text-muted">Correct Answer:</small>
                                                            <div class="fw-bold text-success">
                                                                <?php 
                                                                $optionLetter = chr(65 + $answer['correct_answer']);
                                                                echo $optionLetter . ') ' . htmlspecialchars($answer['options'][$answer['correct_answer']]);
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <div class="mt-4">
                            <a href="leaderboard.php" class="btn btn-custom me-2">
                                <i class="fas fa-trophy me-2"></i>View Leaderboard
                            </a>
                            <a href="welcome.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleUserAnswers(index) {
            const answersDiv = document.getElementById('user-answers-' + index);
            const button = event.target;
            
            if (answersDiv.style.display === 'none') {
                answersDiv.style.display = 'block';
                button.innerHTML = '<i class="fas fa-eye-slash me-1"></i>Hide Detailed Answers';
                // Scroll to answers
                answersDiv.scrollIntoView({ behavior: 'smooth' });
            } else {
                answersDiv.style.display = 'none';
                button.innerHTML = '<i class="fas fa-eye me-1"></i>View Detailed Answers';
            }
        }
        
        function toggleAnswers(index) {
            const answersDiv = document.getElementById('answers-' + index);
            const button = event.target;
            
            if (answersDiv.style.display === 'none') {
                answersDiv.style.display = 'block';
                button.innerHTML = '<i class="fas fa-eye-slash me-1"></i>Hide Detailed Answers';
            } else {
                answersDiv.style.display = 'none';
                button.innerHTML = '<i class="fas fa-eye me-1"></i>View Detailed Answers';
            }
        }
    </script>
