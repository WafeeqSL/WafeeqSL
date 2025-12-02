<?php
// Debug specific quiz count mismatch issue
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$obj_db = DB::getInstance();

echo "<h1>Quiz Count Mismatch Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Check course 11 lessons specifically
$course_id = 11;
echo "<h2>Course $course_id Lessons Analysis:</h2>";

$res_lessons = $obj_db->get('lessons', "*", array('course_id', "=", $course_id));

if($res_lessons->count() > 0) {
    foreach($res_lessons->results() as $lesson) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 15px;'>";
        echo "<h3>Lesson {$lesson->id}: {$lesson->name_ar} ({$lesson->name_en})</h3>";

        // Course dashboard count (line 141 logic)
        $lesson_quiz = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson->id));
        $dashboard_count = 0;
        if($lesson_quiz && $lesson_quiz->count() > 0){
            $dashboard_count = $lesson_quiz->first()->total;
        }
        echo "<p><strong>Dashboard Count:</strong> $dashboard_count اختبار</p>";

        // lesson-quiz.php count (line 37 logic)
        $res_quiz = $obj_db->query("SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson->id));
        $quiz_page_count = $res_quiz->count();
        echo "<p><strong>Quiz Page Count:</strong> $quiz_page_count questions</p>";

        // Show all questions for this lesson
        $all_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id));
        echo "<p><strong>Total Questions (all):</strong> " . $all_questions->count() . "</p>";

        if($all_questions->count() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 10px;'>";
            echo "<tr><th>ID</th><th>Title AR</th><th>is_active</th><th>Status</th></tr>";
            foreach($all_questions->results() as $q) {
                $status = ($q->is_active == "1") ? "ACTIVE" : "INACTIVE";
                $style = ($q->is_active == "1") ? "background: #d4edda;" : "background: #f8d7da;";
                echo "<tr style='$style'>";
                echo "<td>{$q->id}</td>";
                echo "<td>{$q->title_ar}</td>";
                echo "<td>{$q->is_active}</td>";
                echo "<td><strong>$status</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // Mismatch detection
        if($dashboard_count != $quiz_page_count) {
            echo "<div style='background: #f8d7da; padding: 10px; margin-top: 10px; border: 1px solid red;'>";
            echo "<strong>⚠️ MISMATCH DETECTED!</strong><br>";
            echo "Dashboard shows: $dashboard_count<br>";
            echo "Quiz page shows: $quiz_page_count<br>";
            echo "This indicates a potential caching or database inconsistency issue.";
            echo "</div>";
        } else {
            echo "<div style='background: #d4edda; padding: 10px; margin-top: 10px; border: 1px solid green;'>";
            echo "✅ Counts match correctly";
            echo "</div>";
        }

        echo "<p><strong>Lesson URL:</strong> /ar/lesson-quiz/{$lesson->id}</p>";
        echo "</div>";
    }
} else {
    echo "<p>No lessons found for course $course_id</p>";
}

echo "<h2>Browser Cache Testing:</h2>";
echo "<ul>";
echo "<li>Try opening quiz in incognito/private mode</li>";
echo "<li>Hard refresh (Ctrl+F5) on the quiz page</li>";
echo "<li>Clear browser cache completely</li>";
echo "</ul>";

echo "<h2>Database Consistency Check:</h2>";
echo "<p>All questions with inconsistent is_active values:</p>";
$inconsistent = $obj_db->query("SELECT * FROM questions WHERE is_active NOT IN ('0', '1')");
if($inconsistent && $inconsistent->count() > 0) {
    echo "<p style='color: red;'>Found " . $inconsistent->count() . " questions with invalid is_active values!</p>";
} else {
    echo "<p style='color: green;'>All questions have valid is_active values (0 or 1)</p>";
}

echo "<script>";
echo "console.log('Quiz Mismatch Debug - Check console for any additional errors');";
echo "console.log('Course ID: $course_id');";
echo "</script>";
?>