<?php
require_once 'init.php';

// Get database instance
$obj_db = DB::getInstance();

// Debug course access for course ID 11
$course_id = 11; // From URL
$user_id = 0;

// Get current user
if(isset($_SESSION['userdata_web'])){
    $row_usr = $_SESSION['userdata_web'];
    $user_id = $row_usr->id;
    echo "<h2>User Info</h2>";
    echo "<p><strong>User ID:</strong> {$user_id}</p>";
    echo "<p><strong>Username:</strong> {$row_usr->name}</p>";
} else {
    echo "<p><strong>No user logged in</strong></p>";
    exit();
}

echo "<h2>Course Access Debug - Course ID: {$course_id}</h2>";

// Check transactions
echo "<h3>1. Transaction Check</h3>";
$res_transaction = $obj_db->get('transaction', "*", array('user_id', "=", $user_id));
if($res_transaction->count() > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Course ID</th><th>Amount</th><th>Status</th><th>Created</th></tr>";
    foreach($res_transaction->results() as $trans) {
        $highlight = ($trans->course_id == $course_id) ? "style='background-color: yellow;'" : "";
        echo "<tr $highlight>";
        echo "<td>{$trans->id}</td>";
        echo "<td>{$trans->course_id}</td>";
        echo "<td>{$trans->amount}</td>";
        echo "<td><strong>{$trans->status}</strong></td>";
        echo "<td>{$trans->datecreated}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No transactions found for user</p>";
}

// Check if purchased
$purchased_by_user = false;
if($user_id != "0"){
    $res_transaction = $obj_db->get('transaction', "*", array('user_id', "=", $user_id));
    if($res_transaction->count() > 0){
        foreach($res_transaction->results() as $trans){
            if($trans->course_id == $course_id && ($trans->status == "paid" || $trans->status == "is-paid")){
                $purchased_by_user = true;
                echo "<p><strong>✅ PURCHASED: Course {$course_id} has been purchased by user {$user_id}</strong></p>";
                break;
            }
        }
    }
}

if(!$purchased_by_user) {
    echo "<p><strong>❌ NOT PURCHASED: Course {$course_id} has NOT been purchased by user {$user_id}</strong></p>";
}

// Check lesson viewed records
echo "<h3>2. Lesson Completion Check</h3>";
$result_course = $obj_db->get('lesson_viwed', "*", array('id', ">", 0));
$lessons_list = $result_course->results();

// Helper function
function checkFound($arr, $lesson_id, $user_id){
    foreach($arr as $row){
        if($lesson_id == $row->lesson_id && $user_id == $row->user_id) return true;
    }
    return false;
}

// Get lessons for this course
echo "<h3>3. Lessons for Course {$course_id}</h3>";
$res_lessons = $obj_db->get('lessons', "*", array('course_id', "=", $course_id));
if($res_lessons->count() > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Lesson #</th><th>Lesson ID</th><th>Name (AR)</th><th>Actually Completed?</th><th>Should Be Locked?</th></tr>";

    $i = 0;
    foreach($res_lessons->results() as $row_lessons) {
        $is_completed = checkFound($lessons_list, $row_lessons->id, $user_id);

        // Check if lesson should be locked
        $should_be_locked = false;
        if($user_id == "0") {
            // Guest users can only access first lesson
            if($i > 0) {
                $should_be_locked = true;
            }
        } else if(!$purchased_by_user && $i > 0) {
            // Logged in users who haven't purchased can only access first lesson
            $should_be_locked = true;
        }

        $completion_color = $is_completed ? "background-color: lightgreen;" : "background-color: lightcoral;";
        $lock_color = $should_be_locked ? "background-color: orange;" : "background-color: lightblue;";

        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>{$row_lessons->id}</td>";
        echo "<td>{$row_lessons->name_ar}</td>";
        echo "<td style='$completion_color'>" . ($is_completed ? "YES ✅" : "NO ❌") . "</td>";
        echo "<td style='$lock_color'>" . ($should_be_locked ? "YES 🔒" : "NO 🔓") . "</td>";
        echo "</tr>";

        $i++;
    }
    echo "</table>";
} else {
    echo "<p>No lessons found for course {$course_id}</p>";
}

// Check lesson viewed records for this user
echo "<h3>4. All Lesson Views for User {$user_id}</h3>";
$user_lessons = array_filter($lessons_list, function($lesson) use ($user_id) {
    return $lesson->user_id == $user_id;
});

if(count($user_lessons) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Lesson ID</th><th>User ID</th><th>Date</th></tr>";
    foreach($user_lessons as $lesson) {
        echo "<tr>";
        echo "<td>{$lesson->lesson_id}</td>";
        echo "<td>{$lesson->user_id}</td>";
        echo "<td>" . (isset($lesson->created_at) ? $lesson->created_at : 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No lesson views recorded for this user</p>";
}

echo "<h3>5. Summary</h3>";
echo "<ul>";
echo "<li>User ID: {$user_id}</li>";
echo "<li>Course ID: {$course_id}</li>";
echo "<li>Purchased: " . ($purchased_by_user ? "YES" : "NO") . "</li>";
echo "<li>Total lessons viewed by user: " . count($user_lessons) . "</li>";
echo "</ul>";
?>