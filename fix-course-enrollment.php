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

echo "<h2>Fix Course Enrollment - Course ID: {$course_id}</h2>";
echo "<p>User ID: {$user_id}</p>";

// Check if user has valid transaction for this course
$res_transaction = $obj_db->query("SELECT * FROM transaction WHERE user_id = ? AND course_id = ? AND (status = 'paid' OR status = 'is-paid' OR status = '1')", array($user_id, $course_id));

if($res_transaction->count() == 0) {
    die("No valid purchase found for this course");
}

$transaction = $res_transaction->first();
echo "<p>✅ Valid purchase found: Transaction ID {$transaction->id} with status '{$transaction->status}'</p>";

// Check if user is enrolled in user_course
$res_enrollment = $obj_db->query("SELECT * FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));

if($res_enrollment->count() == 0) {
    // Create enrollment record
    $enrollment_params = [
        'user_id' => $user_id,
        'course_id' => $course_id,
        'status' => 'active',
        'datecreated' => date('Y-m-d H:i:s'),
        'dateupdated' => date('Y-m-d H:i:s')
    ];

    $result = $obj_db->insert('user_course', $enrollment_params);
    if($result) {
        echo "<p>✅ Created enrollment record in user_course table</p>";
    } else {
        echo "<p>❌ Failed to create enrollment record</p>";
    }
} else {
    $enrollment = $res_enrollment->first();
    echo "<p>✅ Enrollment exists with status: {$enrollment->status}</p>";

    // Check if all lessons are completed
    $res_lessons = $obj_db->get('lessons', "id", array('course_id', "=", $course_id));
    $total_lessons = $res_lessons->count();

    $res_completed = $obj_db->query("SELECT COUNT(*) as completed FROM lesson_viwed lv INNER JOIN lessons l ON l.id = lv.lesson_id WHERE lv.user_id = ? AND l.course_id = ?", array($user_id, $course_id));
    $completed_lessons = $res_completed->first()->completed;

    echo "<p>Lessons: {$completed_lessons}/{$total_lessons} completed</p>";

    if($completed_lessons == $total_lessons && $total_lessons > 0) {
        // Update enrollment status to finished
        $update_result = $obj_db->query("UPDATE user_course SET status = 'finished', dateupdated = ? WHERE user_id = ? AND course_id = ?", array(date('Y-m-d H:i:s'), $user_id, $course_id));
        if($update_result) {
            echo "<p>✅ Updated course status to 'finished'</p>";
        } else {
            echo "<p>❌ Failed to update course status</p>";
        }
    } else {
        echo "<p>⚠️ Course not yet completed. Complete all lessons first.</p>";
    }
}

echo "<p><a href='/ar/course-dashboard/{$course_id}'>Go back to course dashboard</a></p>";
?>