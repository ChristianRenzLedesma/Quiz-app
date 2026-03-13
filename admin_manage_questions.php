<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit();
}

// Load database configuration
require_once 'config_database.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_question'])) {
        $question = $_POST['question'] ?? '';
        $questionType = $_POST['question_type'] ?? 'multiple_choice';
        $optionA = $_POST['option_a'] ?? '';
        $optionB = $_POST['option_b'] ?? '';
        $optionC = $_POST['option_c'] ?? '';
        $optionD = $_POST['option_d'] ?? '';
        $correctAnswer = (int)($_POST['correct_answer'] ?? 0);
        $topic = $_POST['topic'] ?? '';
        
        // Validate based on question type
        $isValid = true;
        if (empty($question) || empty($topic)) {
            $isValid = false;
        }
        
        if ($questionType === 'multiple_choice') {
            // For multiple choice, all 4 options must be filled
            if (empty($optionA) || empty($optionB) || empty($optionC) || empty($optionD)) {
                $isValid = false;
            }
        }
        
        if ($questionType === 'true_false') {
            // For true/false, only option_a and option_b need to be filled
            // option_c and option_d can be empty (they come from hidden fields)
            if (empty($optionA) || empty($optionB)) {
                $isValid = false;
            }
        }
        
        // Essay questions don't need options or correct answers
        if ($questionType === 'essay') {
            // Clear all options for essay questions
            $optionA = $optionB = $optionC = $optionD = '';
            $correctAnswer = 0;
            
            // Debug: Log what we're trying to save
            error_log("Essay question - Question: $question, Topic: $topic, Type: $questionType");
        }
        
        // Debug: Log all received data
        error_log("Received data - Question: $question, Type: $questionType, Options: [$optionA][$optionB][$optionC][$optionD], Valid: $isValid");
        
        if ($isValid) {
            if (addQuestion($question, $questionType, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $topic)) {
                $_SESSION['success'] = 'Question added successfully!';
            } else {
                $_SESSION['error'] = 'Failed to add question!';
            }
        } else {
            $_SESSION['error'] = 'Please fill all required fields!';
        }
        
        header('Location: admin_manage_questions.php');
        exit();
    }
    
    if (isset($_POST['update_question'])) {
        $id = (int)($_POST['question_id'] ?? 0);
        $question = $_POST['question'] ?? '';
        $questionType = $_POST['question_type'] ?? 'multiple_choice';
        $optionA = $_POST['option_a'] ?? '';
        $optionB = $_POST['option_b'] ?? '';
        $optionC = $_POST['option_c'] ?? '';
        $optionD = $_POST['option_d'] ?? '';
        $correctAnswer = (int)($_POST['correct_answer'] ?? 0);
        $topic = $_POST['topic'] ?? '';
        
        // Validate based on question type
        $isValid = true;
        if ($id <= 0 || empty($question) || empty($topic)) {
            $isValid = false;
        }
        
        if ($questionType === 'multiple_choice') {
            // For multiple choice, all 4 options must be filled
            if (empty($optionA) || empty($optionB) || empty($optionC) || empty($optionD)) {
                $isValid = false;
            }
        }
        
        if ($questionType === 'true_false') {
            // For true/false, only option_a and option_b need to be filled
            // option_c and option_d can be empty (they come from hidden fields)
            if (empty($optionA) || empty($optionB)) {
                $isValid = false;
            }
        }
        
        // Essay questions don't need options or correct answers
        if ($questionType === 'essay') {
            // Clear all options for essay questions
            $optionA = $optionB = $optionC = $optionD = '';
            $correctAnswer = 0;
            
            // Debug: Log what we're trying to update
            error_log("Essay question update - ID: $id, Question: $question, Topic: $topic, Type: $questionType");
        }
        
        // Debug: Log all received data
        error_log("Update received - ID: $id, Question: $question, Type: $questionType, Options: [$optionA][$optionB][$optionC][$optionD], Valid: $isValid");
        
        if ($isValid) {
            if (updateQuestion($id, $question, $questionType, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $topic)) {
                $_SESSION['success'] = 'Question updated successfully!';
            } else {
                $_SESSION['error'] = 'Failed to update question!';
            }
        } else {
            $_SESSION['error'] = 'Please fill all required fields!';
        }
        
        header('Location: admin_manage_questions.php');
        exit();
    }
    
    if (isset($_POST['activate_question'])) {
        $id = (int)($_POST['question_id'] ?? 0);
        
        if ($id > 0) {
            // Reactivate question by setting is_active to true
            $data = readQuestionsDatabase();
            
            if (isset($data['questions'])) {
                foreach ($data['questions'] as &$question) {
                    if ($question['id'] == $id) {
                        $question['is_active'] = true;
                        $question['updated_date'] = date('Y-m-d H:i:s');
                        
                        if (writeQuestionsDatabase($data)) {
                            $_SESSION['success'] = 'Question activated successfully!';
                        } else {
                            $_SESSION['error'] = 'Failed to activate question!';
                        }
                        break;
                    }
                }
            }
        }
        
        header('Location: admin_manage_questions.php');
        exit();
    }
    
    if (isset($_POST['delete_permanently'])) {
        $id = (int)($_POST['question_id'] ?? 0);
        
        if ($id > 0) {
            if (permanentlyDeleteQuestion($id)) {
                $_SESSION['success'] = 'Question permanently deleted!';
            } else {
                $_SESSION['error'] = 'Failed to delete question!';
            }
        }
        
        header('Location: admin_manage_questions.php');
        exit();
    }
}

// Get all questions
$questions = getAllQuestions();
$topicCounts = getQuestionCountByTopic();
$totalQuestions = getTotalActiveQuestionsCount();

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - Admin Dashboard</title>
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
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        .topic-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .inactive-question {
            opacity: 0.6;
            background: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="container">
            <!-- Header -->
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <div class="feature-icon me-3">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">Manage Questions</h4>
                            <small class="text-muted">Add, edit, and delete quiz questions</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="row text-center mb-4">
                    <div class="col-md-3">
                        <div class="feature-icon mb-2">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="h5 mb-0"><?php echo $totalQuestions; ?></div>
                        <small>Total Questions</small>
                    </div>
                    <?php foreach ($topicCounts as $topic => $count): ?>
                        <div class="col-md-3">
                            <div class="feature-icon mb-2">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div class="h5 mb-0"><?php echo $count; ?></div>
                            <small><?php echo htmlspecialchars($topic); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Add Question Form -->
            <div class="admin-card">
                <h5 class="mb-4">
                    <i class="fas fa-plus-circle me-2"></i>Add New Question
                </h5>
                <form method="POST" class="mb-4">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Question Text</label>
                            <textarea class="form-control" name="question" rows="2" placeholder="Enter your question" required></textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question Type</label>
                            <select class="form-control" name="question_type" id="question_type" required onchange="toggleQuestionOptions()">
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="true_false">True or False</option>
                                <option value="essay">Essay</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Topic</label>
                            <select class="form-control" name="topic" required>
                                <option value="">Select Topic</option>
                                <option value="Kali Linux Basics">Kali Linux Basics</option>
                                <option value="OWASP Basics">OWASP Basics</option>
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
                        
                        <!-- Multiple Choice Options -->
                        <div id="multiple_choice_options">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correct Answer</label>
                                <select class="form-control" name="correct_answer">
                                    <option value="0">Option A</option>
                                    <option value="1">Option B</option>
                                    <option value="2">Option C</option>
                                    <option value="3">Option D</option>
                                </select>
                            </div>
                            
                            <?php for ($i = 0; $i < 4; $i++): ?>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Option <?php echo chr(65 + $i); ?></label>
                                    <input type="text" class="form-control" name="option_<?php echo chr(97 + $i); ?>" placeholder="Enter option <?php echo chr(65 + $i); ?>" required>
                                </div>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- True/False Options -->
                        <div id="true_false_options" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correct Answer</label>
                                <select class="form-control" name="correct_answer">
                                    <option value="0">Option A</option>
                                    <option value="1">Option B</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option A</label>
                                <input type="text" class="form-control" name="option_a" placeholder="Enter option A">
                                <small class="text-muted">Enter your custom option A (e.g., "Yes", "Correct", "Safe")</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Option B</label>
                                <input type="text" class="form-control" name="option_b" placeholder="Enter option B">
                                <small class="text-muted">Enter your custom option B (e.g., "No", "Incorrect", "Unsafe")</small>
                            </div>
                        </div>
                        
                        <!-- Essay Options (no options needed) -->
                        <div id="essay_options" style="display: none;">
                            <div class="col-md-12 mb-3">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Essay questions don't require predefined options. Students will provide written answers.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" name="add_question" class="btn btn-admin">
                            <i class="fas fa-plus me-2"></i>Add Question
                        </button>
                    </div>
                </form>
            </div>

            <!-- Existing Questions -->
            <div class="admin-card">
                <h5 class="mb-4">
                    <i class="fas fa-list me-2"></i>Existing Questions
                </h5>
                
                <?php if (empty($questions)): ?>
                    <div class="text-center text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>No questions found. Add your first question above!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($questions as $question): ?>
                        <div class="question-card <?php echo !$question['is_active'] ? 'inactive-question' : ''; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <h6 class="mb-2">
                                        <?php echo htmlspecialchars($question['question']); ?>
                                        <?php if (!$question['is_active']): ?>
                                            <span class="badge bg-danger ms-2">Inactive</span>
                                        <?php endif; ?>
                                    </h6>
                                    <span class="topic-badge"><?php echo htmlspecialchars($question['topic']); ?></span>
                                    <span class="badge bg-secondary ms-2"><?php echo ucfirst(str_replace('_', ' ', $question['question_type'] ?? 'multiple_choice')); ?></span>
                                </div>
                                <div>
                                    <small class="text-muted d-block">ID: #<?php echo $question['id']; ?></small>
                                    <small class="text-muted">Created: <?php echo date('M j, Y', strtotime($question['created_date'])); ?></small>
                                </div>
                            </div>
                            
                            <?php if (($question['question_type'] ?? 'multiple_choice') === 'multiple_choice'): ?>
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>A)</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                                        <?php if ($question['correct_answer'] == 0): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>B)</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                                        <?php if ($question['correct_answer'] == 1): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>C)</strong> <?php echo htmlspecialchars($question['option_c']); ?>
                                        <?php if ($question['correct_answer'] == 2): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>D)</strong> <?php echo htmlspecialchars($question['option_d']); ?>
                                        <?php if ($question['correct_answer'] == 3): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php elseif (($question['question_type'] ?? 'multiple_choice') === 'true_false'): ?>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>A)</strong> <?php echo htmlspecialchars($question['option_a']); ?>
                                        <?php if ($question['correct_answer'] == 0): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>B)</strong> <?php echo htmlspecialchars($question['option_b']); ?>
                                        <?php if ($question['correct_answer'] == 1): ?>
                                            <i class="fas fa-check text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php elseif (($question['question_type'] ?? 'multiple_choice') === 'essay'): ?>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-pen me-2"></i>
                                            Essay question - Students provide written answers
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="d-flex gap-2">
                                <?php if ($question['is_active']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="question_id" value="<?php echo $question['id']; ?>">
                                        <button type="submit" name="delete_question" class="btn btn-sm btn-outline-warning" 
                                                onclick="return confirm('Are you sure you want to deactivate this question?')">
                                            <i class="fas fa-eye-slash"></i> Deactivate
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="question_id" value="<?php echo $question['id']; ?>">
                                        <button type="submit" name="activate_question" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-eye"></i> Activate
                                        </button>
                                    </form>
                                <?php endif; ?>
                                
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="question_id" value="<?php echo $question['id']; ?>">
                                    <button type="submit" name="delete_permanently" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Are you sure you want to permanently delete this question? This cannot be undone!')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleQuestionOptions() {
            const questionType = document.getElementById('question_type').value;
            
            // Hide all option sections
            document.getElementById('multiple_choice_options').style.display = 'none';
            document.getElementById('true_false_options').style.display = 'none';
            document.getElementById('essay_options').style.display = 'none';
            
            // Show the relevant section
            switch(questionType) {
                case 'multiple_choice':
                    document.getElementById('multiple_choice_options').style.display = 'block';
                    break;
                case 'true_false':
                    document.getElementById('true_false_options').style.display = 'block';
                    break;
                case 'essay':
                    document.getElementById('essay_options').style.display = 'block';
                    break;
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleQuestionOptions();
        });
    </script>
