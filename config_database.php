<?php
// File-based Questions Configuration for Quiz App (similar to leaderboard system)

$questionsFile = 'questions_data.json';

// Initialize questions file if it doesn't exist
function initializeQuestionsFile() {
    global $questionsFile;
    
    if (!file_exists($questionsFile)) {
        $initialData = [
            'questions' => [],
            'stats' => [
                'total_questions' => 0,
                'created_date' => date('Y-m-d H:i:s')
            ]
        ];
        file_put_contents($questionsFile, json_encode($initialData, JSON_PRETTY_PRINT));
    }
}

// Read questions database
function readQuestionsDatabase() {
    global $questionsFile;
    initializeQuestionsFile();
    $data = file_get_contents($questionsFile);
    return json_decode($data, true);
}

// Write to questions database
function writeQuestionsDatabase($data) {
    global $questionsFile;
    return file_put_contents($questionsFile, json_encode($data, JSON_PRETTY_PRINT));
}

// Add a new question to database
function addQuestion($question, $questionType, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $topic) {
    try {
        error_log("addQuestion called - Question: $question, Type: $questionType, Topic: $topic");
        
        $data = readQuestionsDatabase();
        
        $newQuestion = [
            'id' => count($data['questions']) + 1,
            'question' => $question,
            'question_type' => $questionType, // 'multiple_choice', 'true_false', 'essay'
            'option_a' => $optionA,
            'option_b' => $optionB,
            'option_c' => $optionC,
            'option_d' => $optionD,
            'correct_answer' => $correctAnswer,
            'topic' => $topic,
            'is_active' => true,
            'created_date' => date('Y-m-d H:i:s'),
            'updated_date' => date('Y-m-d H:i:s')
        ];
        
        error_log("New question data: " . json_encode($newQuestion));
        
        $data['questions'][] = $newQuestion;
        $data['stats']['total_questions']++;
        
        if (writeQuestionsDatabase($data)) {
            error_log("Question saved successfully");
            return true;
        } else {
            error_log("Failed to write questions database");
            return false;
        }
        
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return false;
    }
}

// Get all active questions from database
function getActiveQuestions() {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return [];
        }
        
        $activeQuestions = array_filter($data['questions'], function($question) {
            return isset($question['is_active']) && $question['is_active'] === true;
        });
        
        $questions = [];
        foreach ($activeQuestions as $question) {
            $questionData = [
                'question' => $question['question'],
                'question_type' => $question['question_type'] ?? 'multiple_choice', // Fallback for existing questions
                'topic' => $question['topic']
            ];
            
            // Add options based on question type
            switch ($question['question_type'] ?? 'multiple_choice') {
                case 'multiple_choice':
                    $questionData['options'] = [
                        $question['option_a'],
                        $question['option_b'],
                        $question['option_c'],
                        $question['option_d']
                    ];
                    $questionData['correct'] = $question['correct_answer'];
                    break;
                    
                case 'true_false':
                    $questionData['options'] = ['True', 'False'];
                    $questionData['correct'] = $question['correct_answer'];
                    break;
                    
                case 'essay':
                    // Essay questions don't have predefined options or correct answers
                    break;
            }
            
            $questions[] = $questionData;
        }
        
        return $questions;
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return [];
    }
}

// Get all questions (including inactive) for admin
function getAllQuestions() {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return [];
        }
        
        // Sort by ID descending (newest first)
        usort($data['questions'], function($a, $b) {
            return $b['id'] - $a['id'];
        });
        
        return $data['questions'];
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return [];
    }
}

// Update a question
function updateQuestion($id, $question, $questionType, $optionA, $optionB, $optionC, $optionD, $correctAnswer, $topic) {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return false;
        }
        
        foreach ($data['questions'] as &$q) {
            if ($q['id'] == $id) {
                $q['question'] = $question;
                $q['option_a'] = $optionA;
                $q['option_b'] = $optionB;
                $q['option_c'] = $optionC;
                $q['option_d'] = $optionD;
                $q['correct_answer'] = $correctAnswer;
                $q['topic'] = $topic;
                $q['updated_date'] = date('Y-m-d H:i:s');
                
                return writeQuestionsDatabase($data);
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return false;
    }
}

// Delete a question (soft delete - set is_active to false)
function deleteQuestion($id) {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return false;
        }
        
        foreach ($data['questions'] as &$question) {
            if ($question['id'] == $id) {
                $question['is_active'] = false;
                $question['updated_date'] = date('Y-m-d H:i:s');
                
                return writeQuestionsDatabase($data);
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return false;
    }
}

// Permanently delete a question
function permanentlyDeleteQuestion($id) {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return false;
        }
        
        $data['questions'] = array_filter($data['questions'], function($question) use ($id) {
            return $question['id'] != $id;
        });
        
        // Re-index array
        $data['questions'] = array_values($data['questions']);
        $data['stats']['total_questions'] = count($data['questions']);
        
        return writeQuestionsDatabase($data);
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return false;
    }
}

// Get question count by topic
function getQuestionCountByTopic() {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return [];
        }
        
        $activeQuestions = array_filter($data['questions'], function($question) {
            return isset($question['is_active']) && $question['is_active'] === true;
        });
        
        $topicCounts = [];
        foreach ($activeQuestions as $question) {
            $topic = $question['topic'];
            if (!isset($topicCounts[$topic])) {
                $topicCounts[$topic] = 0;
            }
            $topicCounts[$topic]++;
        }
        
        return $topicCounts;
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return [];
    }
}

// Get total active questions count
function getTotalActiveQuestionsCount() {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions'])) {
            return 0;
        }
        
        $activeQuestions = array_filter($data['questions'], function($question) {
            return isset($question['is_active']) && $question['is_active'] === true;
        });
        
        return count($activeQuestions);
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return 0;
    }
}

// Get next question ID
function getNextQuestionId() {
    try {
        $data = readQuestionsDatabase();
        
        if (!isset($data['questions']) || empty($data['questions'])) {
            return 1;
        }
        
        $maxId = max(array_column($data['questions'], 'id'));
        return $maxId + 1;
    } catch (Exception $e) {
        error_log("Questions database error: " . $e->getMessage());
        return 1;
    }
}
?>
