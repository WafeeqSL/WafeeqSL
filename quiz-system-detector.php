<?php
// Simple detector to identify which quiz system is running
// Safe for live site - just reads data, doesn't modify anything

session_start();
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$obj_db = DB::getInstance();

echo "<h2>Quiz System Detection</h2>";
echo "<p>Timestamp: " . date('Y-m-d H:i:s') . "</p>";

// Test 1: Check if we can find the actual quiz being accessed
$test_lesson_id = 7;
echo "<h3>Testing Lesson ID: $test_lesson_id</h3>";

// Get questions for this lesson
$res_ = $obj_db->query("SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1", array($test_lesson_id));
echo "<p><strong>Questions found:</strong> " . $res_->count() . "</p>";

if($res_->count() > 0) {
    foreach($res_->results() as $row_) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
        echo "<h4>Question ID: {$row_->id}</h4>";
        echo "<p><strong>Title EN:</strong> {$row_->title_en}</p>";
        echo "<p><strong>Title AR:</strong> {$row_->title_ar}</p>";

        // Get choices
        $res_answer = $obj_db->get('questions_choose', "*", array('question_id', "=", $row_->id));
        echo "<p><strong>Choices:</strong> " . $res_answer->count() . "</p>";

        if($res_answer->count() > 0) {
            foreach($res_answer->results() as $answer_) {
                echo "<div style='margin-left: 20px; padding: 5px; background: #f9f9f9;'>";
                echo "<p><strong>Choice ID:</strong> {$answer_->id}</p>";
                echo "<p><strong>Text EN:</strong> '{$answer_->name_en}'</p>";
                echo "<p><strong>Video:</strong> '" . (isset($answer_->video) ? $answer_->video : 'COLUMN_NOT_FOUND') . "'</p>";
                echo "<p><strong>Image:</strong> '{$answer_->image}'</p>";
                echo "<p><strong>Correct:</strong> {$answer_->is_correct}</p>";
                echo "</div>";
            }
        }
        echo "</div>";
    }
}

// Test 2: Check what URL patterns are being used
echo "<h3>URL Pattern Analysis</h3>";
echo "<p>When you access the quiz, which URL do you use?</p>";
echo "<ul>";
echo "<li>/ar/lesson-quiz/7 - Uses modules/lesson-quiz.php</li>";
echo "<li>/ar/quizzes/11 - Uses modules/quizzes.php (course-based)</li>";
echo "<li>Other pattern? Please check browser address bar</li>";
echo "</ul>";

// Test 3: Check if there are any JavaScript-loaded quizzes
echo "<h3>JavaScript Quiz Detection</h3>";
echo "<p>Check browser console and network tab for:</p>";
echo "<ul>";
echo "<li>API calls to /api/get-lesson-quiz.php</li>";
echo "<li>AJAX requests loading quiz content</li>";
echo "<li>Dynamic content loading after page load</li>";
echo "</ul>";

echo "<h3>Next Steps</h3>";
echo "<div style='background: yellow; padding: 15px; border: 2px solid orange;'>";
echo "<p><strong>To identify the exact issue:</strong></p>";
echo "<ol>";
echo "<li>Access your quiz page in the browser</li>";
echo "<li>Right-click → View Page Source</li>";
echo "<li>Search for 'video-choice' or 'iframe' in the source</li>";
echo "<li>Check if you see our video HTML or just text</li>";
echo "<li>Look for any debug messages we added</li>";
echo "</ol>";
echo "</div>";
?>