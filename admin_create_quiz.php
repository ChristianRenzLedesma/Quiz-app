<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit();
}

// Handle quiz creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_quiz'])) {
    $quizTitle = $_POST['quiz_title'] ?? '';
    $quizDescription = $_POST['quiz_description'] ?? '';
    $questions = [];
    
    // Collect questions from form
    for ($i = 0; $i < 50; $i++) {
        $questionKey = 'question_' . $i;
        $topicKey = 'topic_' . $i;
        $optionsKey = 'options_' . $i;
        $correctKey = 'correct_' . $i;
        
        if (!empty($_POST[$questionKey])) {
            $options = array_filter([
                $_POST[$optionsKey . '_0'] ?? '',
                $_POST[$optionsKey . '_1'] ?? '',
                $_POST[$optionsKey . '_2'] ?? '',
                $_POST[$optionsKey . '_3'] ?? ''
            ]);
            
            $questions[] = [
                'question' => $_POST[$questionKey],
                'topic' => $_POST[$topicKey],
                'options' => array_values($options),
                'correct' => (int)($_POST[$correctKey] ?? 0)
            ];
        }
    }
    
    if (!empty($questions)) {
        // Save to file
        $quizData = [
            'title' => $quizTitle,
            'description' => $quizDescription,
            'questions' => $questions,
            'created_date' => date('Y-m-d H:i:s')
        ];
        
        $jsonFile = 'custom_quiz.json';
        if (file_put_contents($jsonFile, json_encode($quizData, JSON_PRETTY_PRINT))) {
            $_SESSION['success'] = 'Quiz created successfully!';
        } else {
            $_SESSION['error'] = 'Failed to create quiz!';
        }
        
        header('Location: admin_dashboard.php');
        exit();
    }
}

// Load existing custom quiz
$customQuiz = null;
if (file_exists('custom_quiz.json')) {
    $customQuiz = json_decode(file_get_contents('custom_quiz.json'), true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quiz - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .admin-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-admin {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            color: white;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .question-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
            border: 2px solid #e3e8ff;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .question-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        .question-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }
        .question-card h6 {
            color: #667eea;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        .option-input {
            margin-bottom: 0.5rem;
        }
        .btn-outline-primary {
            border-color: #667eea;
            color: #667eea;
            font-weight: 600;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-color: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-outline-danger:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
            transform: scale(1.1);
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e3e8ff;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .form-label {
            color: #495057;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: none;
            animation: slideIn 0.3s ease;
        }
        .alert-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border-left: 4px solid #1e7e34;
        }
        .alert-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            border-left: 4px solid #bd2130;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .alert-icon {
            font-size: 1.5rem;
            margin-right: 0.75rem;
        }
        .alert-content {
            display: flex;
            align-items: center;
        }
        .alert-message {
            flex: 1;
            font-weight: 600;
        }
        .alert-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s ease;
        }
        .alert-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <!-- Custom Alert Container -->
    <div id="customAlert" class="custom-alert">
        <div class="alert-content">
            <div class="alert-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="alert-message" id="alertMessage">
                Message here
            </div>
            <button class="alert-close" onclick="hideAlert()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div class="admin-container">
        <div class="container">
            <!-- Header -->
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <div class="feature-icon me-3">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">Create Quiz</h4>
                            <small class="text-muted">Create custom quiz questions</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quiz Form -->
            <div class="admin-card">
                <form method="POST" class="mb-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-heading me-2"></i>Quiz Title
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   name="quiz_title" 
                                   placeholder="Enter quiz title"
                                   value="<?php echo $customQuiz['title'] ?? ''; ?>"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-align-left me-2"></i>Description
                            </label>
                            <textarea class="form-control" 
                                      name="quiz_description" 
                                      rows="2"
                                      placeholder="Enter quiz description"><?php echo $customQuiz['description'] ?? ''; ?></textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>
                            <i class="fas fa-question-circle me-2"></i>
                            Quiz Questions
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addQuestion()">
                            <i class="fas fa-plus me-1"></i>Add Question
                        </button>
                    </div>

                    <div id="questions-container">
                        <?php 
                        $questionCount = isset($customQuiz['questions']) ? count($customQuiz['questions']) : 1;
                        for ($i = 0; $i < $questionCount; $i++): 
                        ?>
                            <div class="question-card" data-question-id="<?php echo $i; ?>">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6>Question <?php echo $i + 1; ?></h6>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(<?php echo $i; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Question Text</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="question_<?php echo $i; ?>" 
                                           placeholder="Enter question"
                                           value="<?php echo $customQuiz['questions'][$i]['question'] ?? ''; ?>"
                                           required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Topic</label>
                                    <select class="form-control" name="topic_<?php echo $i; ?>">
                                        <option value="OWASP Top 10" <?php echo ($customQuiz['questions'][$i]['topic'] ?? '') === 'OWASP Top 10' ? 'selected' : ''; ?>>OWASP Top 10</option>
                                        <option value="Kali Linux" <?php echo ($customQuiz['questions'][$i]['topic'] ?? '') === 'Kali Linux' ? 'selected' : ''; ?>>Kali Linux</option>
                                        <option value="OWASP Juice Shop" <?php echo ($customQuiz['questions'][$i]['topic'] ?? '') === 'OWASP Juice Shop' ? 'selected' : ''; ?>>OWASP Juice Shop</option>
                                        <option value="Web Security" <?php echo ($customQuiz['questions'][$i]['topic'] ?? '') === 'Web Security' ? 'selected' : ''; ?>>Web Security</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Correct Answer</label>
                                    <select class="form-control" name="correct_<?php echo $i; ?>">
                                        <option value="0" <?php echo ($customQuiz['questions'][$i]['correct'] ?? 0) === 0 ? 'selected' : ''; ?>>Option A</option>
                                        <option value="1" <?php echo ($customQuiz['questions'][$i]['correct'] ?? 0) === 1 ? 'selected' : ''; ?>>Option B</option>
                                        <option value="2" <?php echo ($customQuiz['questions'][$i]['correct'] ?? 0) === 2 ? 'selected' : ''; ?>>Option C</option>
                                        <option value="3" <?php echo ($customQuiz['questions'][$i]['correct'] ?? 0) === 3 ? 'selected' : ''; ?>>Option D</option>
                                    </select>
                                </div>
                                
                                <?php for ($j = 0; $j < 4; $j++): ?>
                                    <div class="col-md-6 option-input">
                                        <label class="form-label">Option <?php echo chr(65 + $j); ?></label>
                                        <input type="text" 
                                               class="form-control" 
                                               name="options_<?php echo $i; ?>_<?php echo $j; ?>" 
                                               placeholder="Enter option <?php echo chr(65 + $j); ?>"
                                               value="<?php echo $customQuiz['questions'][$i]['options'][$j] ?? ''; ?>"
                                               required>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endfor; ?>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" name="create_quiz" class="btn btn-admin btn-lg">
                            <i class="fas fa-save me-2"></i>Create Quiz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let questionCount = <?php echo $questionCount; ?>;
        const maxQuestions = 50;

        function showAlert(message, type = 'success') {
            const alertDiv = document.getElementById('customAlert');
            const messageDiv = document.getElementById('alertMessage');
            const iconDiv = alertDiv.querySelector('.alert-icon i');
            
            // Set message
            messageDiv.textContent = message;
            
            // Set type and icon
            alertDiv.className = 'custom-alert alert-' + type;
            if (type === 'success') {
                iconDiv.className = 'fas fa-check-circle';
            } else if (type === 'danger') {
                iconDiv.className = 'fas fa-exclamation-triangle';
            }
            
            // Show alert
            alertDiv.style.display = 'block';
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                hideAlert();
            }, 3000);
        }

        function hideAlert() {
            const alertDiv = document.getElementById('customAlert');
            alertDiv.style.display = 'none';
        }

        function addQuestion() {
            if (questionCount >= maxQuestions) {
                showAlert('Maximum of 50 questions allowed!', 'danger');
                return;
            }

            const container = document.getElementById('questions-container');
            const questionDiv = document.createElement('div');
            questionDiv.className = 'question-card';
            questionDiv.setAttribute('data-question-id', questionCount);
            
            questionDiv.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Question ${questionCount + 1}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(${questionCount})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Question Text</label>
                        <input type="text" class="form-control" name="question_${questionCount}" placeholder="Enter question" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Topic</label>
                        <select class="form-control" name="topic_${questionCount}">
                            <option value="OWASP Top 10">OWASP Top 10</option>
                            <option value="Kali Linux">Kali Linux</option>
                            <option value="OWASP Juice Shop">OWASP Juice Shop</option>
                            <option value="A01: Broken Access Control">A01: Broken Access Control</option>
                            <option value="A02: Cryptographic Failures">A02: Cryptographic Failures</option>
                            <option value="A03: Injection">A03: Injection</option>
                            <option value="A04: Insecure Design">A04: Insecure Design</option>
                            <option value="A05: Security Misconfiguration">A05: Security Misconfiguration</option>
                            <option value="A06: Vulnerable Components">A06: Vulnerable Components</option>
                            <option value="A07: Authentication Failures">A07: Authentication Failures</option>
                            <option value="A10: SSRF">A10: SSRF</option>
                            <option value="Kali Linux Tools">Kali Linux Tools</option>
                            <option value="Web Security">Web Security</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Correct Answer</label>
                        <select class="form-control" name="correct_${questionCount}">
                            <option value="0">Option A</option>
                            <option value="1">Option B</option>
                            <option value="2">Option C</option>
                            <option value="3">Option D</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option A</label>
                        <input type="text" class="form-control" name="options_${questionCount}_0" placeholder="Enter option A" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option B</label>
                        <input type="text" class="form-control" name="options_${questionCount}_1" placeholder="Enter option B" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option C</label>
                        <input type="text" class="form-control" name="options_${questionCount}_2" placeholder="Enter option C" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Option D</label>
                        <input type="text" class="form-control" name="options_${questionCount}_3" placeholder="Enter option D" required>
                    </div>
                </div>
            `;
            
            container.appendChild(questionDiv);
            questionCount++;
            
            // Show custom success alert
            showAlert(`Question ${questionCount} added successfully! You now have ${questionCount} question(s).`, 'success');
        }

        function removeQuestion(id) {
            const questionDiv = document.querySelector(`[data-question-id="${id}"]`);
            if (questionDiv) {
                questionDiv.remove();
                updateQuestionNumbers();
            }
        }

        function updateQuestionNumbers() {
            const questions = document.querySelectorAll('.question-card');
            questions.forEach((div, index) => {
                const header = div.querySelector('h6');
                if (header) {
                    header.textContent = `Question ${index + 1}`;
                }
            });
        }
    </script>
</body>
</html>
