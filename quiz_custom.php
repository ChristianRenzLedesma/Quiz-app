<?php
session_start();

if (!isset($_POST['username']) || empty(trim($_POST['username']))) {
    $_SESSION['error'] = 'Please enter your name to start quiz.';
    header('Location: welcome.php');
    exit();
}

$username = trim($_POST['username']);

// Check if user has already taken quiz
require_once 'config_filebased.php';
if (hasUserTakenQuiz($username)) {
    $_SESSION['username'] = $username;
    header('Location: user_results.php');
    exit();
}

// Load custom quiz
if (!file_exists('custom_quiz.json')) {
    $_SESSION['error'] = 'No custom quiz available. Please contact admin.';
    header('Location: welcome.php');
    exit();
}

$customQuiz = json_decode(file_get_contents('custom_quiz.json'), true);
$questions = $customQuiz['questions'] ?? [];

$_SESSION['username'] = $username;
$_SESSION['start_time'] = time();
$_SESSION['quiz_title'] = $customQuiz['title'] ?? 'Custom Quiz';
$_SESSION['quiz_description'] = $customQuiz['description'] ?? 'Custom Cybersecurity Quiz';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($_SESSION['quiz_title']); ?> - Cybersecurity Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .quiz-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .quiz-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .progress-bar-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }
        .question-number {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .option-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .option-card:hover {
            border-color: #667eea;
            background-color: #f8f9ff;
            transform: translateY(-2px);
        }
        .option-card.selected {
            border-color: ##667eea;
            background-color: #f8f9ff;
        }
        .option-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .option-card label {
            cursor: pointer;
            display: block;
            padding-left: 25px;
        }
        .option-card label::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            border: 2px solid #e9ecef;
            border-radius: 50%;
            background: white;
        }
        .option-card.selected label::before {
            background: #667eea;
            border-color: #667eea;
        }
        .option-card.selected label::after {
            content: '';
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: white;
        }
        .topic-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .timer {
            font-size: 1.2rem;
            font-weight: bold;
            color: #667eea;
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
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body>
    <div class="quiz-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Header -->
                    <div class="quiz-card text-center">
                        <div class="row align-items-center mb-3">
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
                                <div class="timer">
                                    <i class="fas fa-clock me-2"></i>
                                    <span id="timer">00:00</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-end">
                                    <span class="topic-badge">
                                        <i class="fas fa-shield-alt me-1"></i>
                                        <?php echo htmlspecialchars($_SESSION['quiz_title']); ?>
                                    </span>
                                    <div class="mt-1">
                                        <span class="badge bg-secondary">
                                            <i class="fab fa-linux me-1"></i>
                                            Custom Quiz
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar progress-bar-custom" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Question <span id="current-question">1</span> of <?php echo count($questions); ?>
                        </small>
                    </div>

                    <!-- Quiz Form -->
                    <form action="results_custom.php" method="POST" id="quizForm">
                        <?php foreach ($questions as $index => $question): ?>
                            <div class="quiz-card question-container" id="question-<?php echo $index; ?>" style="<?php echo $index === 0 ? '' : 'display: none;'; ?>">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="question-number me-3"><?php echo $index + 1; ?></div>
                                    <div class="flex-grow-1">
                                        <span class="topic-badge"><?php echo htmlspecialchars($question['topic']); ?></span>
                                    </div>
                                </div>
                                
                                <h4 class="mb-4"><?php echo $question['question']; ?></h4>
                                
                                <div class="options-container">
                                    <?php foreach ($question['options'] as $optionIndex => $option): ?>
                                        <div class="option-card" onclick="selectOption(<?php echo $index; ?>, <?php echo $optionIndex; ?>)">
                                            <div class="d-flex align-items-center">
                                                <input type="radio" 
                                                       name="question_<?php echo $index; ?>" 
                                                       value="<?php echo $optionIndex; ?>" 
                                                       id="q<?php echo $index; ?>_opt<?php echo $optionIndex; ?>"
                                                       class="form-check-input me-3"
                                                       onchange="updateSelection(<?php echo $index; ?>, <?php echo $optionIndex; ?>)">
                                                <label for="q<?php echo $index; ?>_opt<?php echo $optionIndex; ?>" class="form-check-label flex-grow-1 mb-0">
                                                    <?php echo $option; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <input type="hidden" name="correct_<?php echo $index; ?>" value="<?php echo $question['correct']; ?>">
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Navigation Buttons -->
                        <div class="quiz-card">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary" id="prevBtn" onclick="previousQuestion()" disabled>
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextQuestion()">
                                    Next<i class="fas fa-arrow-right ms-2"></i>
                                </button>
                                <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                    <i class="fas fa-check-circle me-2"></i>Submit Quiz
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentQuestion = 0;
        const totalQuestions = <?php echo count($questions); ?>;
        const answers = new Array(totalQuestions).fill(null);
        
        // Timer - 30 seconds per question
        let timeLeft = 30;
        let timerInterval;
        
        function startTimer() {
            timeLeft = 30;
            updateTimerDisplay();
            
            if (timerInterval) clearInterval(timerInterval);
            
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();
                
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    // Auto move to next question when time expires
                    if (currentQuestion < totalQuestions - 1) {
                        currentQuestion++;
                        showQuestion(currentQuestion);
                        startTimer();
                    } else {
                        // Submit quiz when time expires on last question
                        document.getElementById('quizForm').submit();
                    }
                }
            }, 1000);
        }
        
        function updateTimerDisplay() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('timer').textContent = 
                String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            
            // Change color when time is running low
            if (timeLeft <= 10) {
                document.getElementById('timer').style.color = '#dc3545';
            } else if (timeLeft <= 20) {
                document.getElementById('timer').style.color = '#ffc107';
            } else {
                document.getElementById('timer').style.color = '#667eea';
            }
        }
        
        // Start timer when page loads
        startTimer();
        
        function selectOption(questionIndex, optionIndex) {
            answers[questionIndex] = optionIndex;
            const radio = document.getElementById(`q${questionIndex}_opt${optionIndex}`);
            radio.checked = true;
            updateSelection(questionIndex, optionIndex);
        }
        
        function updateSelection(questionIndex, optionIndex) {
            // Remove previous selection
            document.querySelectorAll(`#question-${questionIndex} .option-card`).forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection to clicked option
            document.querySelectorAll(`#question-${questionIndex} .option-card`)[optionIndex].classList.add('selected');
        }
        
        function showQuestion(index) {
            // Hide all questions
            document.querySelectorAll('.question-container').forEach(q => q.style.display = 'none');
            
            // Show current question
            document.getElementById(`question-${index}`).style.display = 'block';
            
            // Update progress
            const progress = ((index + 1) / totalQuestions) * 100;
            document.querySelector('.progress-bar').style.width = progress + '%';
            document.getElementById('current-question').textContent = index + 1;
            
            // Restart timer for new question
            startTimer();
            
            // Update navigation buttons
            document.getElementById('prevBtn').disabled = index === 0;
            document.getElementById('nextBtn').style.display = index === totalQuestions - 1 ? 'none' : 'inline-block';
            document.getElementById('submitBtn').style.display = index === totalQuestions - 1 ? 'inline-block' : 'none';
        }
        
        function nextQuestion() {
            if (currentQuestion < totalQuestions - 1) {
                currentQuestion++;
                showQuestion(currentQuestion);
            }
        }
        
        function previousQuestion() {
            if (currentQuestion > 0) {
                currentQuestion--;
                showQuestion(currentQuestion);
            }
        }
        
        // Handle Enter key submission
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                // If on last question and submit button is visible, submit form
                if (currentQuestion === totalQuestions - 1) {
                    const submitBtn = document.getElementById('submitBtn');
                    if (submitBtn && submitBtn.style.display !== 'none') {
                        event.preventDefault();
                        document.getElementById('quizForm').submit();
                    }
                }
                // If not on last question, go to next question
                else {
                    event.preventDefault();
                    nextQuestion();
                }
            }
        });
        
        // Initialize first question
        showQuestion(0);
    </script>
</body>
</html>
