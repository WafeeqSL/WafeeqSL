<?php
// Debug file to test quiz counting for course ID 11
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$obj_db = DB::getInstance();
$course_id = 11; // The course from your screenshot

echo "<h1>Quiz Debug Test for Course ID: $course_id</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Get all lessons for this course
$res_lessons = $obj_db->get('lessons', "*", array('course_id', "=", $course_id));
echo "<h2>Lessons in Course $course_id:</h2>";

if($res_lessons->count() > 0) {
    foreach($res_lessons->results() as $lesson) {
        echo "<h3>Lesson ID: {$lesson->id} - {$lesson->name_ar} ({$lesson->name_en})</h3>";

        // Test 1: Count ALL questions for this lesson (including inactive)
        $all_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id));
        echo "<p><strong>ALL questions (including inactive):</strong> " . $all_questions->count() . "</p>";

        // Test 2: Count only ACTIVE questions
        $active_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id, 'is_active', "=", "1"));
        echo "<p><strong>ACTIVE questions only:</strong> " . $active_questions->count() . "</p>";

        // Test 3: Show details of each question
        if($all_questions->count() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
            echo "<tr><th>Question ID</th><th>Title (AR)</th><th>Title (EN)</th><th>is_active</th><th>Status</th></tr>";

            foreach($all_questions->results() as $question) {
                $status = ($question->is_active == "1") ? "ACTIVE" : "INACTIVE";
                $style = ($question->is_active == "1") ? "background: #d4edda;" : "background: #f8d7da;";

                echo "<tr style='$style'>";
                echo "<td>{$question->id}</td>";
                echo "<td>{$question->title_ar}</td>";
                echo "<td>{$question->title_en}</td>";
                echo "<td>{$question->is_active}</td>";
                echo "<td><strong>$status</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // Test 4: Test the exact query from course-dashboard.php
        $lesson_quiz = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson->id));
        if($lesson_quiz && $lesson_quiz->count() > 0) {
            $quiz_count_dashboard = $lesson_quiz->first()->total;
            echo "<p><strong>Course-dashboard query result:</strong> $quiz_count_dashboard</p>";
        }

        // Test 5: Test the exact query from lesson-quiz.php
        $res_lesson_quiz = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id, 'is_active', "=", "1"));
        echo "<p><strong>Lesson-quiz query result:</strong> " . $res_lesson_quiz->count() . "</p>";

        echo "<hr>";
    }
} else {
    echo "<p>No lessons found for course $course_id</p>";
}

// Test 6: Check course-level questions
echo "<h2>Course-level Questions (not tied to specific lessons):</h2>";
$course_questions_all = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE course_id = ? AND (lesson_id IS NULL OR lesson_id = 0)", array($course_id));
if($course_questions_all && $course_questions_all->count() > 0) {
    echo "<p><strong>ALL course-level questions:</strong> " . $course_questions_all->first()->total . "</p>";
}

$course_questions_active = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE course_id = ? AND (lesson_id IS NULL OR lesson_id = 0) AND is_active = 1", array($course_id));
if($course_questions_active && $course_questions_active->count() > 0) {
    echo "<p><strong>ACTIVE course-level questions:</strong> " . $course_questions_active->first()->total . "</p>";
}

echo "<h2>Summary:</h2>";
echo "<p>If you see different numbers between 'ACTIVE questions only' and 'Course-dashboard query result', there might be a code issue.</p>";
echo "<p>If they match but the frontend still shows wrong numbers, it's likely a cache issue.</p>";
echo "<p>If 'ALL questions' shows more than 'ACTIVE questions', you have inactive questions that should be filtered out.</p>";

?>