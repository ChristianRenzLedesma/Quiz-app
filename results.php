<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: welcome.php');
    exit();
}

$username = $_SESSION['username'];
$questions = $_SESSION['questions'];
$totalQuestions = $_SESSION['total_questions'];
$startTime = $_SESSION['start_time'];

// Calculate score
$score = 0;
$correctAnswers = [];
$userAnswers = [];

for ($i = 0; $i < $totalQuestions; $i++) {
    $correct = $questions[$i]['correct'];
    $userAnswer = isset($_POST["question_$i"]) ? (int)$_POST["question_$i"] : -1;
    
    $correctAnswers[] = $correct;
    $userAnswers[] = $userAnswer;
    
    if ($userAnswer === $correct) {
        $score++;
    }
}

$percentage = round(($score / $totalQuestions) * 100, 2);
$timeTaken = time() - $startTime;
$minutes = floor($timeTaken / 60);
$seconds = $timeTaken % 60;

// Determine grade
$grade = '';
$gradeColor = '';
if ($percentage >= 90) {
    $grade = 'Excellent!';
    $gradeColor = 'success';
} elseif ($percentage >= 80) {
    $grade = 'Very Good!';
    $gradeColor = 'primary';
} elseif ($percentage >= 70) {
    $grade = 'Good!';
    $gradeColor = 'info';
} elseif ($percentage >= 60) {
    $grade = 'Fair';
    $gradeColor = 'warning';
} else {
    $grade = 'Needs Improvement';
    $gradeColor = 'danger';
}

// Prepare detailed answers data
$answersData = [];
for ($i = 0; $i < $totalQuestions; $i++) {
    $answersData[] = [
        'question' => $questions[$i]['question'],
        'user_answer' => $userAnswers[$i],
        'correct_answer' => $correctAnswers[$i],
        'is_correct' => $userAnswers[$i] === $correctAnswers[$i],
        'options' => $questions[$i]['options'] ?? []
    ];
}

// Save score to database
require_once 'config_filebased.php';
saveQuizScoreFile($username, $score, $totalQuestions, $percentage, $timeTaken, $grade, $answersData);

// Clear current quiz taker
clearCurrentQuizTaker();

// Clear session for new quiz
unset($_SESSION['questions']);
unset($_SESSION['start_time']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results - Cybersecurity Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .results-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .result-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .score-circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            margin: 0 auto;
            background: linear-gradient(45deg, #667eea, #764ba2);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        .grade-badge {
            font-size: 1.5rem;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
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
        .topic-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .btn-restart {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-restart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="results-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Header -->
                    <div class="result-card text-center">
                        <div class="row align-items-center mb-4">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x text-primary me-2"></i>
                                    <div class="text-start">
                                        <small class="text-muted">Student</small>
                                        <div class="fw-bold"><?php echo htmlspecialchars($username); ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <span class="topic-badge">
                                        <i class="fas fa-shield-alt me-1"></i>
                                        Quiz Completed
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-end">
                                    <div class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Time: <?php echo $minutes; ?>:<?php echo str_pad($seconds, 2, '0', STR_PAD_LEFT); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Score Display -->
                        <div class="mb-4">
                            <div class="score-circle">
                                <?php echo $score; ?>/<?php echo $totalQuestions; ?>
                            </div>
                        </div>
                        
                        <h2 class="mb-3">Quiz Results</h2>
                        <div class="mb-4">
                            <span class="badge grade-badge bg-<?php echo $gradeColor; ?>">
                                <?php echo $grade; ?>
                            </span>
                        </div>
                        
                        <div class="row text-center mb-4">
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <div class="h4 mb-0"><?php echo $score; ?></div>
                                    <small>Correct</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <i class="fas fa-percentage fa-2x mb-2"></i>
                                    <div class="h4 mb-0"><?php echo round($percentage, 1); ?>%</div>
                                    <small>Score</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                                    <div class="h4 mb-0"><?php echo $totalQuestions - $score; ?></div>
                                    <small>Wrong</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-3">
                            <a href="welcome.php" class="btn btn-restart">
                                <i class="fas fa-redo me-2"></i>Start New Quiz
                            </a>
                            <a href="leaderboard.php" class="btn btn-primary">
                                <i class="fas fa-trophy me-2"></i>View Leaderboard
                            </a>
                            <button class="btn btn-outline-secondary" onclick="toggleAnswers()">
                                <i class="fas fa-list me-2"></i>View Answers
                            </button>
                        </div>
                    </div>

                    <!-- Detailed Answers -->
                    <div class="result-card" id="answersSection" style="display: none;">
                        <h4 class="mb-4">
                            <i class="fas fa-clipboard-list me-2"></i>
                            <span class="topic-badge"><i class="fas fa-shield-alt me-1"></i>OWASP Top 10</span>
                            <span class="topic-badge"><i class="fab fa-linux me-1"></i>Kali Linux</span>
                            Detailed Answers
                        </h4>
                        
                        <?php foreach ($questions as $index => $question): ?>
                            <?php 
                            $isCorrect = $userAnswers[$index] === $correctAnswers[$index];
                            $answerClass = $isCorrect ? 'answer-correct' : 'answer-incorrect';
                            ?>
                            
                            <div class="answer-card <?php echo $answerClass; ?>">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-secondary me-2"><?php echo $index + 1; ?></span>
                                    <span class="topic-badge"><?php echo $question['topic']; ?></span>
                                    <span class="ms-auto">
                                        <?php if ($isCorrect): ?>
                                            <i class="fas fa-check-circle text-success"></i> Correct
                                        <?php else: ?>
                                            <i class="fas fa-times-circle text-danger"></i> Incorrect
                                        <?php endif; ?>
                                    </span>
                                </div>
                                
                                <h6 class="mb-2"><?php echo $question['question']; ?></h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">Your Answer:</small>
                                        <div class="fw-bold">
                                            <?php 
                                            if ($userAnswers[$index] >= 0) {
                                                echo $question['options'][$userAnswers[$index]];
                                            } else {
                                                echo '<span class="text-danger">Not answered</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Correct Answer:</small>
                                        <div class="fw-bold text-success">
                                            <?php echo $question['options'][$correctAnswers[$index]]; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="text-center mt-4">
                            <button class="btn btn-outline-primary" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print Results
                            </button>
                        </div>
                    </div>

                    <!-- Performance Insights -->
                    <div class="result-card">
                        <h4 class="mb-3">
                            <i class="fas fa-chart-line me-2"></i>
                            Performance Insights
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Strengths:</h6>
                                <ul class="list-unstyled">
                                    <?php
                                    $topicScores = [];
                                    foreach ($questions as $index => $question) {
                                        $topic = $question['topic'];
                                        if (!isset($topicScores[$topic])) {
                                            $topicScores[$topic] = ['correct' => 0, 'total' => 0];
                                        }
                                        $topicScores[$topic]['total']++;
                                        if ($userAnswers[$index] === $correctAnswers[$index]) {
                                            $topicScores[$topic]['correct']++;
                                        }
                                    }
                                    
                                    foreach ($topicScores as $topic => $scores) {
                                        $topicPercentage = ($scores['correct'] / $scores['total']) * 100;
                                        if ($topicPercentage >= 70) {
                                            echo "<li><i class='fas fa-check text-success me-2'></i>{$topic}: {$scores['correct']}/{$scores['total']} correct</li>";
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Areas for Improvement:</h6>
                                <ul class="list-unstyled">
                                    <?php
                                    foreach ($topicScores as $topic => $scores) {
                                        $topicPercentage = ($scores['correct'] / $scores['total']) * 100;
                                        if ($topicPercentage < 70) {
                                            echo "<li><i class='fas fa-exclamation-triangle text-warning me-2'></i>{$topic}: {$scores['correct']}/{$scores['total']} correct</li>";
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Recommendation:</strong> 
                            <?php
                            if ($percentage >= 80) {
                                echo "Excellent work! You have a strong understanding of OWASP Top 10 and Kali Linux. Consider exploring advanced security topics.";
                            } elseif ($percentage >= 60) {
                                echo "Good job! Review the areas where you missed questions and try the quiz again to improve your score.";
                            } else {
                                echo "Keep studying! Focus on the OWASP Top 10 vulnerabilities and Kali Linux tools. Review the presentation materials and try again.";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleAnswers() {
            const answersSection = document.getElementById('answersSection');
            answersSection.style.display = answersSection.style.display === 'none' ? 'block' : 'none';
            
            // Scroll to answers if showing
            if (answersSection.style.display === 'block') {
                answersSection.scrollIntoView({ behavior: 'smooth' });
            }
        }
        
        // Auto-hide success message after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-success');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
