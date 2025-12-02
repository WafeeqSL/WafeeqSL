<?php
require_once 'init.php';

// Get database instance
$obj_db = DB::getInstance();

// Get current user
$user_id = 0;
if(isset($_SESSION['userdata_web'])){
    $row_usr = $_SESSION['userdata_web'];
    $user_id = $row_usr->id;
} else {
    die("No user logged in");
}

$course_id = isset($_GET['course']) ? (int)$_GET['course'] : 11;

echo "<h2>Clear Incorrect Lesson Completions</h2>";
echo "<p>User ID: {$user_id}, Course ID: {$course_id}</p>";

if(isset($_POST['confirm'])) {
    // Get lessons for this course
    $res_lessons = $obj_db->get('lessons', "id", array('course_id', "=", $course_id));
    $lesson_ids = [];

    if($res_lessons->count() > 0) {
        foreach($res_lessons->results() as $lesson) {
            $lesson_ids[] = $lesson->id;
        }
    }

    echo "<h3>Removing completion records...</h3>";

    // Remove all lesson_viwed records for this user and these lessons
    foreach($lesson_ids as $lesson_id) {
        $result = $obj_db->query("DELETE FROM lesson_viwed WHERE user_id = ? AND lesson_id = ?", array($user_id, $lesson_id));
        if($result) {
            echo "<p>✅ Removed completion record for lesson {$lesson_id}</p>";
        }
    }

    echo "<p><strong>Done! Please refresh your course dashboard.</strong></p>";
    echo "<p><a href='/ar/course-dashboard/{$course_id}'>Go back to course</a></p>";

} else {
    // Show current completion records
    $res_completions = $obj_db->query("SELECT lv.*, l.name_ar FROM lesson_viwed lv LEFT JOIN lessons l ON l.id = lv.lesson_id WHERE lv.user_id = ? AND l.course_id = ?", array($user_id, $course_id));

    if($res_completions && $res_completions->count() > 0) {
        echo "<h3>Current Completion Records:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>Lesson ID</th><th>Lesson Name</th><th>Will be removed</th></tr>";

        foreach($res_completions->results() as $completion) {
            echo "<tr>";
            echo "<td>{$completion->lesson_id}</td>";
            echo "<td>{$completion->name_ar}</td>";
            echo "<td>YES</td>";
            echo "</tr>";
        }
        echo "</table>";

        echo "<form method='POST'>";
        echo "<p><button type='submit' name='confirm' value='1' onclick='return confirm(\"Are you sure you want to clear all completion records?\")'>Clear All Completions</button></p>";
        echo "</form>";
    } else {
        echo "<p>No completion records found for this user and course.</p>";
    }
}
?>