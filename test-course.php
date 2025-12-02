<?php
// Simple test to check course ID 11
session_start();
require_once("includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "includes/".$class_name.".php";
});

$obj_db = DB::getInstance();
$obj_user = isset($_SESSION['userdata_team']) ? $_SESSION['userdata_team'] : null;

echo "<h2>Testing Course ID 11</h2>";

// Check current team login
if($obj_user) {
    echo "<h3>Current Team Login:</h3>";
    echo "Team ID: " . $obj_user->id . "<br>";
    echo "Team Name: " . $obj_user->name_en . "<br>";
    echo "Email: " . $obj_user->email . "<br>";
} else {
    echo "<h3>NO TEAM LOGIN SESSION FOUND!</h3>";
}

// Test basic course query
$row = $obj_db->get('courses',"*",array('id',"=","11"));
echo "Query result count: " . $row->count() . "<br>";

if($row->count() > 0){
    $course = $row->first();
    echo "<h3>Course Found:</h3>";
    echo "ID: " . $course->id . "<br>";
    echo "Name EN: " . $course->name_en . "<br>";
    echo "Name AR: " . $course->name_ar . "<br>";
    echo "Team ID: " . $course->team_id . "<br>";
    echo "Category ID: " . $course->category_id . "<br>";
    echo "Status: " . $course->status . "<br>";
    echo "Is Active: " . $course->is_active . "<br>";
    echo "Price: " . $course->price . "<br>";
    echo "Date Start: " . $course->date_start . "<br>";
    echo "Date End: " . $course->date_end . "<br>";
    echo "Description EN: " . substr($course->desc_en, 0, 100) . "...<br>";
    echo "Description AR: " . substr($course->desc_ar, 0, 100) . "...<br>";

    // Check if current team can edit this course
    if($obj_user && $obj_user->id == $course->team_id) {
        echo "<h3 style='color: green;'>✓ CURRENT TEAM CAN EDIT THIS COURSE</h3>";
    } elseif($obj_user) {
        echo "<h3 style='color: red;'>✗ TEAM MISMATCH: Course belongs to team " . $course->team_id . " but you're logged in as team " . $obj_user->id . "</h3>";
    } else {
        echo "<h3 style='color: red;'>✗ NO TEAM LOGIN</h3>";
    }
} else {
    echo "Course ID 11 NOT FOUND in database!<br>";
}

// Test if we can connect to database at all
echo "<h3>Database Connection Test:</h3>";
$test_query = $obj_db->get('courses',"COUNT(*) as total",array('id',">","0"));
if($test_query->count() > 0){
    echo "Database connection: OK<br>";
    echo "Total courses in database: " . $test_query->first()->total . "<br>";
} else {
    echo "Database connection: FAILED<br>";
}
?>