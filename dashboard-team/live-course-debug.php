<?php
// Live server course debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session FIRST
session_start();

echo "<h1>Live Server Course Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>Server:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";
echo "<hr>";

// Check if this is the form submission from courses-add
if($_POST && isset($_POST['name_en'])) {
    echo "<div style='background: #d1ecf1; padding: 15px; border: 1px solid #bee5eb; margin: 10px 0;'>";
    echo "<h2>🎯 LIVE FORM SUBMISSION DETECTED!</h2>";
    echo "<p><strong>This means the form IS reaching the server!</strong></p>";

    echo "<h3>📊 Form Data Analysis:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Value</th><th>Status</th></tr>";

    $required_fields = ['name_en', 'name_ar', 'categories', 'save', 'saverequest'];
    foreach($required_fields as $field) {
        $value = isset($_POST[$field]) ? $_POST[$field] : 'NOT SET';
        $status = isset($_POST[$field]) && !empty($_POST[$field]) ? '✅' : '❌';
        echo "<tr><td><strong>$field</strong></td><td>$value</td><td>$status</td></tr>";
    }
    echo "</table>";

    echo "<h3>🔍 Validation Check:</h3>";
    $save_ok = isset($_POST['save']) && $_POST['save'];
    $request_ok = isset($_POST['saverequest']) && $_POST['saverequest'] == 'save';
    echo "<p>Save condition: " . ($save_ok ? "✅ PASS" : "❌ FAIL") . "</p>";
    echo "<p>Request condition: " . ($request_ok ? "✅ PASS" : "❌ FAIL") . "</p>";
    echo "<p><strong>Combined validation: " . ($save_ok && $request_ok ? "✅ SHOULD PROCEED" : "❌ WILL FAIL") . "</strong></p>";

    if($save_ok && $request_ok) {
        echo "<div style='background: #d4edda; padding: 10px; margin: 10px 0;'>";
        echo "<h4>✅ DIAGNOSIS: Form validation passes!</h4>";
        echo "<p>The issue is likely in the database insertion or redirect logic in courses-add.php</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 10px; margin: 10px 0;'>";
        echo "<h4>❌ DIAGNOSIS: Form validation fails!</h4>";
        echo "<p>The issue is in the form field values or validation logic</p>";
        echo "</div>";
    }

    // Test direct course insertion with the received form data
    if($save_ok && $request_ok && isset($obj_db) && isset($obj_user)) {
        echo "<h3>🧪 Testing Course Insertion:</h3>";

        $course_params = [
            "name_en" => strip_tags($_POST['name_en']),
            "name_ar" => strip_tags($_POST['name_ar']),
            "desc_en" => isset($_POST['desc_en']) ? strip_tags($_POST['desc_en']) : "",
            "desc_ar" => isset($_POST['desc_ar']) ? strip_tags($_POST['desc_ar']) : "",
            "condition_en" => isset($_POST['condition_en']) ? strip_tags($_POST['condition_en']) : "",
            "condition_ar" => isset($_POST['condition_ar']) ? strip_tags($_POST['condition_ar']) : "",
            "includes_en" => isset($_POST['includes_en']) ? strip_tags($_POST['includes_en']) : "",
            "includes_ar" => isset($_POST['includes_ar']) ? strip_tags($_POST['includes_ar']) : "",
            "short_en" => isset($_POST['short_en']) ? strip_tags($_POST['short_en']) : "",
            "short_ar" => isset($_POST['short_ar']) ? strip_tags($_POST['short_ar']) : "",
            "team_id" => $obj_user->id,
            "category_id" => strip_tags($_POST['categories']),
            "price" => isset($_POST['price']) ? strip_tags($_POST['price']) : "0",
            "status" => isset($_POST['status']) ? strip_tags($_POST['status']) : "active",
            "video_intro" => isset($_POST['url']) ? strip_tags($_POST['url']) : "",
            "language" => isset($_POST['language_course']) ? strip_tags($_POST['language_course']) : "0",
            "level" => isset($_POST['level_course']) ? strip_tags($_POST['level_course']) : "0",
            "max_num_student" => isset($_POST['max_num_student']) ? strip_tags($_POST['max_num_student']) : "0",
            "duration" => isset($_POST['duration']) ? strip_tags($_POST['duration']) : "",
            "keywords" => isset($_POST['keywords']) ? strip_tags($_POST['keywords']) : "",
            "images" => "[]",
            "images_en" => "[]",
            "date_start" => isset($_POST['date_start']) ? strip_tags($_POST['date_start']) : date('Y-m-d'),
            "date_end" => isset($_POST['date_end']) ? strip_tags($_POST['date_end']) : date('Y-m-d', strtotime('+30 days'))
        ];

        try {
            $result = $obj_db->insert('courses', $course_params);

            if($result === true) {
                echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; margin: 10px 0;'>";
                echo "<h4>🎉 SUCCESS! Course Created Successfully!</h4>";

                // Get the created course
                $last_course = $obj_db->query("SELECT * FROM courses WHERE team_id = ? ORDER BY id DESC LIMIT 1", array($obj_user->id));
                if($last_course && $last_course->count() > 0) {
                    $course = $last_course->first();
                    echo "<p><strong>Course ID:</strong> {$course->id}</p>";
                    echo "<p><strong>Name:</strong> {$course->name_ar}</p>";
                    echo "<p><strong>Status:</strong> {$course->status}</p>";
                }
                echo "<p><strong>The course add functionality IS WORKING!</strong></p>";
                echo "</div>";
            } else {
                echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
                echo "<h4>❌ Course insertion failed</h4>";
                echo "<p>Result: " . var_export($result, true) . "</p>";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
            echo "<h4>❌ Database error:</h4>";
            echo "<p>" . $e->getMessage() . "</p>";
            echo "</div>";
        }
    }

    echo "</div>";
}

// Check session and basic setup
echo "<h2>🔍 Server Environment Check:</h2>";

try {
    include_once '../includes/setting.php';
    echo "<p>✅ setting.php loaded</p>";
} catch (Exception $e) {
    echo "<p>❌ setting.php error: " . $e->getMessage() . "</p>";
}

try {
    include_once '../includes/DB.php';
    $obj_db = DB::getInstance();
    echo "<p>✅ Database connection established</p>";
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

$obj_lg = null;
if(file_exists('../includes/Language.php')) {
    try {
        include_once '../includes/Language.php';
        $obj_lg = new Language();
        echo "<p>✅ Language class loaded</p>";
    } catch (Exception $e) {
        echo "<p>❌ Language error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>⚠️ Language.php file not found - proceeding without it</p>";
}

// Check session
echo "<h3>🔍 Session Analysis:</h3>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session status:</strong> " . session_status() . "</p>";
echo "<p><strong>Session name:</strong> " . session_name() . "</p>";
echo "<p><strong>Session save path:</strong> " . session_save_path() . "</p>";

echo "<p><strong>Cookies received:</strong></p>";
echo "<pre>" . print_r($_COOKIE, true) . "</pre>";

echo "<p><strong>All session data:</strong></p>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

if(isset($_SESSION['userdata_team'])) {
    $obj_user = $_SESSION['userdata_team'];
    echo "<p>✅ Team session found - ID: {$obj_user->id}</p>";
    echo "<p><strong>User object:</strong></p>";
    echo "<pre>" . print_r($obj_user, true) . "</pre>";
} else {
    echo "<p>❌ No team session found</p>";

    // Check for other session keys
    if(!empty($_SESSION)) {
        echo "<p>⚠️ Session exists but no 'userdata_team' key found</p>";
        echo "<p><strong>Available session keys:</strong> " . implode(', ', array_keys($_SESSION)) . "</p>";
    } else {
        echo "<p>⚠️ Session is completely empty</p>";
    }
}

// Test database
if(isset($obj_db)) {
    try {
        $test_query = $obj_db->query("SELECT COUNT(*) as total FROM courses");
        if($test_query && $test_query->count() > 0) {
            $total = $test_query->first()->total;
            echo "<p>✅ Courses table accessible - {$total} courses found</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Database query error: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>📝 Instructions:</h2>";
echo "<ol>";
echo "<li><strong>Upload this file to the live server</strong> in dashboard-team/</li>";
echo "<li><strong>Access it via:</strong> https://wafeeq.com/dashboard-team/live-course-debug.php</li>";
echo "<li><strong>Submit the course form</strong> normally</li>";
echo "<li><strong>Modify the form action temporarily</strong> to point to this debug file</li>";
echo "</ol>";

echo "<h2>🎯 Form Action Test:</h2>";
echo "<p>Change the form action in courses-add.view from:</p>";
echo "<code>action=\"[language]/[pagename]\"</code>";
echo "<p>To:</p>";
echo "<code>action=\"live-course-debug.php\"</code>";
echo "<p>This will show exactly what data reaches the server.</p>";

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>