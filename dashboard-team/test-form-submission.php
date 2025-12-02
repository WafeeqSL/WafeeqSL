<?php
// Test the exact form submission process from courses-add
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include_once '../includes/setting.php';
include_once '../includes/DB.php';

$obj_db = DB::getInstance();

echo "<h1>Course Form Submission Test</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Simulate the exact same process as courses-add.php
$obj_user = $_SESSION['userdata_team'];
$team_id = $obj_user->id;

echo "<p><strong>Team ID:</strong> $team_id</p>";

// Simulate POST data exactly like the form sends
$_POST = [
    'save' => 'save',
    'saverequest' => 'save',
    'name_en' => 'Test Course English',
    'name_ar' => 'دورة تجريبية عربية',
    'desc_en' => 'This is a test course description in English',
    'desc_ar' => 'هذا وصف دورة تجريبية باللغة العربية',
    'price' => '150',
    'categories' => '1',
    'keywords' => 'test,debug,course',
    'status' => 'active',
    'date_start' => '2025-09-20',
    'date_end' => '2025-10-20',
    'condition_en' => 'Basic computer skills',
    'condition_ar' => 'مهارات حاسوبية أساسية',
    'includes_en' => 'Videos, exercises, certificate',
    'includes_ar' => 'فيديوهات، تمارين، شهادة',
    'short_en' => 'Short test course',
    'short_ar' => 'دورة قصيرة تجريبية',
    'language_course' => '0',
    'level_course' => '0',
    'max_num_student' => '50',
    'duration' => '15:30',
    'url' => 'cloudflare-test-video-id-123' // Simulated Cloudflare Stream ID
];

echo "<h2>1. POST Data Simulation:</h2>";
foreach($_POST as $key => $value) {
    echo "<p>- $key: $value</p>";
}

echo "<h2>2. Form Processing (Exact Same Logic as courses-add.php):</h2>";

if(isset($_POST['save'])){
    if($_POST['save'] && $_POST['saverequest'] == "save" ){
        echo "<p style='color: blue;'>✅ Form validation passed</p>";

        $name_en = strip_tags($_POST['name_en']);
        $name_ar = strip_tags($_POST['name_ar']);
        $desc_en = strip_tags($_POST['desc_en']);
        $desc_ar = strip_tags($_POST['desc_ar']);
        $price = strip_tags($_POST['price']);
        $team_id = $obj_user->id;
        $category_id = strip_tags($_POST['categories']);
        $keywords = strip_tags($_POST['keywords']);
        $status = strip_tags($_POST['status']);
        $date_start = strip_tags($_POST['date_start']);
        $date_end = strip_tags($_POST['date_end']);
        $condition_en = strip_tags($_POST['condition_en']);
        $condition_ar = strip_tags($_POST['condition_ar']);
        $includes_en = strip_tags($_POST['includes_en']);
        $includes_ar = strip_tags($_POST['includes_ar']);
        $short_en = strip_tags($_POST['short_en']);
        $short_ar = strip_tags($_POST['short_ar']);
        $language_course = strip_tags($_POST['language_course']);
        $level_course = strip_tags($_POST['level_course']);
        $max_num_student = strip_tags($_POST['max_num_student']);
        $duration = strip_tags($_POST['duration']);
        $video = strip_tags($_POST['url']);

        echo "<p style='color: blue;'>✅ All form fields processed</p>";

        // Simulate image arrays (empty for test)
        $arr_imgcourse = [];
        $arr_imgcourse_en = [];

        $params = [
            "name_en" => $name_en,
            "name_ar" => $name_ar,
            "desc_en" => $desc_en,
            "desc_ar" => $desc_ar,
            "condition_en" => $condition_en,
            "condition_ar" => $condition_ar,
            "includes_en" => $includes_en,
            "includes_ar" => $includes_ar,
            "short_ar" => $short_ar,
            "short_en" => $short_en,
            "date_start" => $date_start,
            "date_end" => $date_end,
            "keywords" => $keywords,
            "max_num_student" => $max_num_student,
            "price" => $price,
            "duration" => $duration,
            "category_id" => $category_id,
            "team_id" => $team_id,
            "video_intro" => $video,
            "language" => $language_course,
            "level" => $level_course,
            "status" => $status,
            "images" => json_encode($arr_imgcourse, true),
            "images_en" => json_encode($arr_imgcourse_en, true),
        ];

        echo "<h3>Parameters for Database:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Field</th><th>Value</th></tr>";
        foreach($params as $key => $value) {
            echo "<tr><td>$key</td><td>$value</td></tr>";
        }
        echo "</table>";

        echo "<h2>3. Database Insertion Test:</h2>";
        try {
            $result = $obj_db->insert('courses', $params);

            if($result == true){
                echo "<p style='color: green;'>✅ Course insertion successful!</p>";

                // Get the last inserted course
                $last_course = $obj_db->query("SELECT * FROM courses WHERE team_id = ? ORDER BY id DESC LIMIT 1", array($team_id));
                if($last_course && $last_course->count() > 0) {
                    $course = $last_course->first();
                    echo "<p><strong>Course ID:</strong> {$course->id}</p>";
                    echo "<p><strong>Name AR:</strong> {$course->name_ar}</p>";
                    echo "<p><strong>Name EN:</strong> {$course->name_en}</p>";
                    echo "<p><strong>Video Intro:</strong> {$course->video_intro}</p>";
                    echo "<p><strong>Status:</strong> {$course->status}</p>";
                    echo "<p><strong>Team ID:</strong> {$course->team_id}</p>";
                }

                echo "<h3>✅ CONCLUSION: Database insertion works perfectly!</h3>";
                echo "<p>The issue is likely in the frontend form submission or JavaScript.</p>";

            } else {
                echo "<p style='color: red;'>❌ Course insertion failed!</p>";
                echo "<p>Database returned: " . var_export($result, true) . "</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
        }
    }
}

echo "<h2>4. Potential Issues to Check:</h2>";
echo "<ul>";
echo "<li><strong>Frontend Form:</strong> Check if form actually submits</li>";
echo "<li><strong>JavaScript Errors:</strong> Check browser console for errors</li>";
echo "<li><strong>Video Upload:</strong> Check if Cloudflare Stream upload completes</li>";
echo "<li><strong>Form Validation:</strong> Check if frontend validation prevents submission</li>";
echo "<li><strong>Redirect Issues:</strong> Check if redirect after success works</li>";
echo "<li><strong>LocalStorage:</strong> Check if localStorage interferes</li>";
echo "</ul>";

echo "<h2>5. Next Debugging Steps:</h2>";
echo "<ol>";
echo "<li>Open browser dev tools (F12)</li>";
echo "<li>Go to courses-add form</li>";
echo "<li>Fill form and submit</li>";
echo "<li>Check Console tab for JavaScript errors</li>";
echo "<li>Check Network tab for failed HTTP requests</li>";
echo "<li>Check if form actually POSTs to server</li>";
echo "</ol>";

echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>