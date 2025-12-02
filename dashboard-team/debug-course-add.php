<?php
// Debug course creation to identify issues
session_start();
include_once '../includes/setting.php';
include_once '../includes/DB.php';
include_once '../includes/Language.php';

$obj_db = DB::getInstance();
$obj_lg = new Language();

// Check if user session exists
if(!isset($_SESSION['userdata_team'])){
    die("Error: No team session found. Please login first.");
}

$obj_user = $_SESSION['userdata_team'];
$team_id = $obj_user->id;

echo "<h1>Course Creation Debug Test</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>Team ID:</strong> $team_id</p>";
echo "<hr>";

// Test 1: Validate team exists
echo "<h2>1. Team Validation:</h2>";
$team_check = $obj_db->get('teams', "*", array('id', "=", $team_id));
if($team_check->count() > 0) {
    $team = $team_check->first();
    echo "<p style='color: green;'>✅ Team found: {$team->name_ar} ({$team->name_en})</p>";
} else {
    echo "<p style='color: red;'>❌ Team not found!</p>";
    exit();
}

// Test 2: Check categories
echo "<h2>2. Categories Check:</h2>";
$categories = $obj_db->get('categories',"*",array('id',">",0));
if($categories->count() > 0) {
    echo "<p style='color: green;'>✅ Found " . $categories->count() . " categories</p>";
    foreach($categories->results() as $cat) {
        if($cat->is_active == "1") {
            echo "<p>- Category ID: {$cat->id}, Name: {$cat->name_ar} (Active: {$cat->is_active})</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ No categories found!</p>";
}

// Test 3: Simulate course creation with test data
echo "<h2>3. Test Course Creation:</h2>";

$test_data = [
    "name_en" => "Test Course EN " . date('Y-m-d H:i:s'),
    "name_ar" => "دورة تجريبية " . date('Y-m-d H:i:s'),
    "desc_en" => "This is a test course description in English",
    "desc_ar" => "هذا وصف دورة تجريبية باللغة العربية",
    "condition_en" => "Basic computer skills required",
    "condition_ar" => "مهارات أساسية في الحاسوب مطلوبة",
    "includes_en" => "Video lessons, exercises, certificate",
    "includes_ar" => "دروس فيديو، تمارين، شهادة",
    "short_ar" => "دورة قصيرة تجريبية",
    "short_en" => "Short test course",
    "date_start" => date('Y-m-d'),
    "date_end" => date('Y-m-d', strtotime('+30 days')),
    "keywords" => "test,course,debug",
    "max_num_student" => "50",
    "price" => "100",
    "duration" => "10:30",
    "category_id" => "1", // Assuming category 1 exists
    "team_id" => $team_id,
    "video_intro" => "test-video-id-123", // Test Cloudflare Stream ID
    "language" => "0", // Arabic
    "level" => "0", // Beginner
    "status" => "active",
    "images" => json_encode(["uploads/courses/test-image.jpg"], true),
    "images_en" => json_encode(["uploads/courses/test-image-en.jpg"], true),
];

echo "<h3>Test Data:</h3>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Field</th><th>Value</th></tr>";
foreach($test_data as $key => $value) {
    echo "<tr><td>$key</td><td>$value</td></tr>";
}
echo "</table>";

// Test database insertion
echo "<h3>Database Insertion Test:</h3>";
try {
    $result = $obj_db->insert('courses', $test_data);

    if($result == true) {
        echo "<p style='color: green;'>✅ Course created successfully!</p>";

        // Get the created course ID
        $last_course = $obj_db->query("SELECT * FROM courses WHERE team_id = ? ORDER BY id DESC LIMIT 1", array($team_id));
        if($last_course && $last_course->count() > 0) {
            $course = $last_course->first();
            echo "<p><strong>Created Course ID:</strong> {$course->id}</p>";
            echo "<p><strong>Course Name:</strong> {$course->name_ar}</p>";
            echo "<p><strong>Video Intro:</strong> {$course->video_intro}</p>";
            echo "<p><strong>Status:</strong> {$course->status}</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Course creation failed!</p>";
        echo "<p>Database error or validation issue</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception occurred: " . $e->getMessage() . "</p>";
}

// Test 4: Check database connection and table structure
echo "<h2>4. Database Structure Check:</h2>";
try {
    $table_info = $obj_db->query("DESCRIBE courses");
    if($table_info && $table_info->count() > 0) {
        echo "<p style='color: green;'>✅ Courses table exists</p>";
        echo "<h4>Table Structure:</h4>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach($table_info->results() as $col) {
            echo "<tr><td>{$col->Field}</td><td>{$col->Type}</td><td>{$col->Null}</td><td>{$col->Key}</td><td>{$col->Default}</td></tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Table structure check failed: " . $e->getMessage() . "</p>";
}

// Test 5: Check form processing simulation
echo "<h2>5. Form Processing Simulation:</h2>";
echo "<p>Simulating POST data like the actual form would send:</p>";

$_POST = [
    'save' => 'save',
    'saverequest' => 'save',
    'name_en' => $test_data['name_en'],
    'name_ar' => $test_data['name_ar'],
    'desc_en' => $test_data['desc_en'],
    'desc_ar' => $test_data['desc_ar'],
    'price' => $test_data['price'],
    'categories' => $test_data['category_id'],
    'keywords' => $test_data['keywords'],
    'status' => $test_data['status'],
    'date_start' => $test_data['date_start'],
    'date_end' => $test_data['date_end'],
    'condition_en' => $test_data['condition_en'],
    'condition_ar' => $test_data['condition_ar'],
    'includes_en' => $test_data['includes_en'],
    'includes_ar' => $test_data['includes_ar'],
    'short_en' => $test_data['short_en'],
    'short_ar' => $test_data['short_ar'],
    'language_course' => $test_data['language'],
    'level_course' => $test_data['level'],
    'max_num_student' => $test_data['max_num_student'],
    'duration' => $test_data['duration'],
    'url' => $test_data['video_intro'] // This is the Cloudflare Stream ID
];

echo "<p style='color: blue;'>📋 POST data simulated</p>";
foreach($_POST as $key => $value) {
    echo "<p>- {$key}: {$value}</p>";
}

// Test 6: Error logging
echo "<h2>6. Error Logging:</h2>";
if(ini_get('log_errors')) {
    echo "<p style='color: green;'>✅ Error logging enabled</p>";
    echo "<p>Log file: " . ini_get('error_log') . "</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Error logging disabled</p>";
}

echo "<h2>7. Recommendations:</h2>";
echo "<ul>";
echo "<li>Check browser console for JavaScript errors</li>";
echo "<li>Verify Cloudflare Stream video upload process</li>";
echo "<li>Check if form validation is preventing submission</li>";
echo "<li>Verify redirect after successful creation</li>";
echo "<li>Check if error messages are being displayed</li>";
echo "</ul>";

echo "<h2>8. Next Steps:</h2>";
echo "<ol>";
echo "<li>Test actual form submission in browser</li>";
echo "<li>Check network tab for failed requests</li>";
echo "<li>Verify video upload completes before form submission</li>";
echo "<li>Check if localStorage is interfering</li>";
echo "</ol>";

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>