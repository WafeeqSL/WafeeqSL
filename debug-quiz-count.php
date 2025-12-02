<?php
// Debug quiz count mismatch
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$obj_db = DB::getInstance();

echo "<h1>Quiz Count Debug for Course 11</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

$course_id = 11; // From your screenshots

// Test 1: Get all lessons for this course
echo "<h2>Lessons in Course $course_id:</h2>";
$res_lessons = $obj_db->get('lessons', "*", array('course_id', "=", $course_id));

if($res_lessons->count() > 0) {
    foreach($res_lessons->results() as $lesson) {
        echo "<h3>Lesson ID: {$lesson->id} - {$lesson->name_ar}</h3>";

        // Count ALL questions for this lesson
        $all_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id));
        echo "<p>ALL questions: " . $all_questions->count() . "</p>";

        // Count ACTIVE questions for this lesson (like lesson-quiz.php does)
        $active_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson->id, 'is_active', "=", "1"));
        echo "<p>ACTIVE questions: " . $active_questions->count() . "</p>";

        // Show question details
        if($all_questions->count() > 0) {
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>Title AR</th><th>Title EN</th><th>is_active</th><th>Status</th></tr>";
            foreach($all_questions->results() as $q) {
                $status = ($q->is_active == "1") ? "ACTIVE" : "INACTIVE";
                $style = ($q->is_active == "1") ? "background: #d4edda;" : "background: #f8d7da;";
                echo "<tr style='$style'>";
                echo "<td>{$q->id}</td>";
                echo "<td>{$q->title_ar}</td>";
                echo "<td>{$q->title_en}</td>";
                echo "<td>{$q->is_active}</td>";
                echo "<td><strong>$status</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // Test what lesson-quiz.php would show
        if($active_questions->count() > 0) {
            echo "<p><strong>lesson-quiz.php would show:</strong> {$active_questions->count()} questions</p>";
            echo "<p><strong>URL would be:</strong> /ar/lesson-quiz/{$lesson->id}</p>";
        } else {
            echo "<p><strong>lesson-quiz.php would show:</strong> No questions message</p>";
        }

        echo "<hr>";
    }
} else {
    echo "<p>No lessons found for course $course_id</p>";
}

// Test 2: Check course-level questions
echo "<h2>Course-Level Questions:</h2>";
$course_questions_all = $obj_db->get('questions', "*", array('course_id', "=", $course_id));
$course_questions_active = $obj_db->get('questions', "*", array('course_id', "=", $course_id, 'is_active', "=", "1"));

echo "<p>ALL course questions: " . $course_questions_all->count() . "</p>";
echo "<p>ACTIVE course questions: " . $course_questions_active->count() . "</p>";

// Test 3: Check what course-dashboard counts
echo "<h2>Course Dashboard Quiz Counts:</h2>";
$res_lessons_dashboard = $obj_db->get('lessons', "*", array('course_id', "=", $course_id));
if($res_lessons_dashboard->count() > 0) {
    foreach($res_lessons_dashboard->results() as $lesson) {
        // This is the exact query from course-dashboard.php line 141
        $lesson_quiz = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson->id));
        if($lesson_quiz && $lesson_quiz->count() > 0) {
            $quiz_count = $lesson_quiz->first()->total;
            echo "<p>Lesson {$lesson->id} ({$lesson->name_ar}): Dashboard shows <strong>$quiz_count</strong> quizzes</p>";
        }
    }
}

// Test 4: Cache check
echo "<h2>Possible Cache Issues:</h2>";
echo "<ul>";
echo "<li>Browser cache: Clear browser cache or try incognito mode</li>";
echo "<li>Database cache: Question status updated but old data cached</li>";
echo "<li>Session cache: Check if any session data is storing old counts</li>";
echo "</ul>";

echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>If ACTIVE count is 1 but quiz shows 2 questions = Browser cache issue</li>";
echo "<li>If ACTIVE count is 2 = Database not properly updated</li>";
echo "<li>Clear browser cache and test again</li>";
echo "<li>Check which specific question IDs are being shown in the quiz</li>";
echo "</ol>";

?>