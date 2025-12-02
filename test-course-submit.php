<?php
session_start();
require_once("includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "includes/".$class_name.".php";
});

$obj_db = DB::getInstance();
$obj_user = isset($_SESSION['userdata_team']) ? $_SESSION['userdata_team'] : null;

echo "<h1>Course Edit Form Submission Test</h1>";

if(!$obj_user) {
    echo "<p style='color:red;'>ERROR: No team login session found!</p>";
    exit();
}

echo "<h3>Current Team Login:</h3>";
echo "Team ID: " . $obj_user->id . "<br>";
echo "Team Name: " . $obj_user->name_en . "<br>";
echo "Email: " . $obj_user->email . "<br>";

// Test course ID 11
$course_id = 11;
echo "<h3>Testing Course ID: $course_id</h3>";

// Check if course exists and belongs to team
$row = $obj_db->get('courses',"*",array('id',"=",$course_id));
if($row->count() > 0) {
    $course = $row->first();
    echo "<strong>Course Found:</strong><br>";
    echo "Name EN: " . $course->name_en . "<br>";
    echo "Name AR: " . $course->name_ar . "<br>";
    echo "Team ID: " . $course->team_id . "<br>";

    if($course->team_id == $obj_user->id) {
        echo "<p style='color:green;'>✓ Course belongs to current team</p>";
    } else {
        echo "<p style='color:red;'>✗ Course belongs to different team (ID: " . $course->team_id . ")</p>";
    }
} else {
    echo "<p style='color:red;'>Course not found!</p>";
}

// Test form submission
if(isset($_POST['test_submit'])) {
    echo "<h3>FORM SUBMISSION TEST RESULTS:</h3>";

    echo "<strong>POST Data Received:</strong><br>";
    foreach($_POST as $key => $value) {
        echo "$key = '$value'<br>";
    }

    echo "<br><strong>Testing Database Update:</strong><br>";

    $test_name = "TEST UPDATE " . date('Y-m-d H:i:s');
    $params = [
        "name_en" => $test_name,
        "dateupdated" => date("Y-m-d H:i:s")
    ];

    try {
        $result = $obj_db->update('courses', array("id" => $course_id), $params);

        if($result) {
            echo "<p style='color:green;'>✓ Database update SUCCESSFUL</p>";

            // Test data reload
            $verify_row = $obj_db->get('courses',"*",array('id',"=",$course_id));
            if($verify_row->count() > 0) {
                $verify_course = $verify_row->first();
                echo "Updated name_en: " . $verify_course->name_en . "<br>";
                echo "<p style='color:green;'>✓ Data reload SUCCESSFUL</p>";
            }

        } else {
            echo "<p style='color:red;'>✗ Database update FAILED</p>";
        }

    } catch (Exception $e) {
        echo "<p style='color:red;'>✗ DATABASE ERROR: " . $e->getMessage() . "</p>";
    }
}

?>

<style>
body { font-family: Arial; margin: 20px; }
.test-form { background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 5px; }
input, textarea { margin: 5px 0; padding: 8px; width: 300px; }
button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
</style>

<div class="test-form">
    <h3>Test Form Submission</h3>
    <form method="POST" action="">
        <label>Test Name EN:</label><br>
        <input type="text" name="test_name_en" value="Test Course Name" required><br>

        <label>Test Name AR:</label><br>
        <input type="text" name="test_name_ar" value="اسم الدورة التجريبية" required><br>

        <label>Test Description:</label><br>
        <textarea name="test_desc">Test description content</textarea><br>

        <button type="submit" name="test_submit">Submit Test Form</button>
    </form>
</div>

<h3>Instructions:</h3>
<ol>
    <li>Check that course exists and belongs to your team ✓</li>
    <li>Submit the test form above</li>
    <li>Check if database update works</li>
    <li>Check if data reload works</li>
    <li>Compare with actual course edit behavior</li>
</ol>

<p><a href="dashboard-team/ar/courses-edit/11">← Back to Course Edit</a></p>