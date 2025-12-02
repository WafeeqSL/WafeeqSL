<?php
// Simple course insertion debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "<h1>Simple Course Insertion Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

if($_POST) {
    echo "<h2>📤 Form Data Received</h2>";

    // Check basic requirements
    echo "<p>✅ POST data exists</p>";
    echo "<p>✅ Form submitted successfully</p>";

    // Load required files
    try {
        include_once '../includes/setting.php';
        include_once '../includes/DB.php';
        $obj_db = DB::getInstance();
        echo "<p>✅ Database connected</p>";
    } catch (Exception $e) {
        echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
        exit;
    }

    // Check session
    if(isset($_SESSION['userdata_team'])) {
        $obj_user = $_SESSION['userdata_team'];
        echo "<p>✅ Team session found - ID: {$obj_user->id}</p>";
    } else {
        echo "<p>❌ No team session found</p>";
        echo "<p><strong>Session keys:</strong> " . implode(', ', array_keys($_SESSION)) . "</p>";
        exit;
    }

    // Handle image uploads
    echo "<h2>📁 Processing Image Uploads</h2>";

    $arr_imgcourse = [];
    $arr_imgcourse_en = [];

    // Process Arabic images
    if(!empty($_FILES['image']['tmp_name'])) {
        echo "<p>🖼️ Processing Arabic images...</p>";
        $uploaddir = '../uploads/courses/';
        foreach($_FILES['image']['name'] as $key => $val) {
            if($_FILES['image']['tmp_name'][$key] != '') {
                $fileimage = basename($_FILES['image']['name'][$key]);
                $uploadfile = $uploaddir . $fileimage;
                if(move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
                    $arr_imgcourse[] = "uploads/courses/".$fileimage;
                    echo "<p>✅ Uploaded: $fileimage</p>";
                } else {
                    echo "<p>❌ Failed to upload: $fileimage</p>";
                }
            }
        }
    } else {
        echo "<p>⚠️ No Arabic images uploaded</p>";
    }

    // Process English images
    if(!empty($_FILES['images_en']['tmp_name'])) {
        echo "<p>🖼️ Processing English images...</p>";
        $uploaddir = '../uploads/courses/';
        foreach($_FILES['images_en']['name'] as $key => $val) {
            if($_FILES['images_en']['tmp_name'][$key] != '') {
                $fileimage = basename($_FILES['images_en']['name'][$key]);
                $uploadfile = $uploaddir . $fileimage;
                if(move_uploaded_file($_FILES['images_en']['tmp_name'][$key], $uploadfile)) {
                    $arr_imgcourse_en[] = "uploads/courses/".$fileimage;
                    echo "<p>✅ Uploaded: $fileimage</p>";
                } else {
                    echo "<p>❌ Failed to upload: $fileimage</p>";
                }
            }
        }
    } else {
        echo "<p>⚠️ No English images uploaded</p>";
    }

    echo "<p><strong>Arabic images:</strong> " . count($arr_imgcourse) . "</p>";
    echo "<p><strong>English images:</strong> " . count($arr_imgcourse_en) . "</p>";

    // Prepare course data with processed images
    echo "<h2>🔧 Preparing Course Data</h2>";

    $course_data = [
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
        "category_id" => (int)$_POST['categories'],
        "price" => isset($_POST['price']) && $_POST['price'] !== "" ? strip_tags($_POST['price']) : "0",
        "status" => isset($_POST['status']) ? strip_tags($_POST['status']) : "active",
        "video_intro" => isset($_POST['url']) ? strip_tags($_POST['url']) : "",
        "language" => isset($_POST['language_course']) && $_POST['language_course'] !== "" ? (int)$_POST['language_course'] : 0,
        "level" => isset($_POST['level_course']) && $_POST['level_course'] !== "" ? (int)$_POST['level_course'] : 0,
        "max_num_student" => isset($_POST['max_num_student']) && $_POST['max_num_student'] !== "" ? (int)$_POST['max_num_student'] : 0,
        "duration" => isset($_POST['duration']) ? strip_tags($_POST['duration']) : "",
        "keywords" => isset($_POST['keywords']) ? strip_tags($_POST['keywords']) : "",
        "images" => json_encode($arr_imgcourse),
        "images_en" => json_encode($arr_imgcourse_en),
        "date_start" => isset($_POST['date_start']) && $_POST['date_start'] !== "" ? strip_tags($_POST['date_start']) : date('Y-m-d'),
        "date_end" => isset($_POST['date_end']) && $_POST['date_end'] !== "" ? strip_tags($_POST['date_end']) : date('Y-m-d', strtotime('+30 days'))
    ];

    echo "<h3>📋 All Form Data Being Saved:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    foreach($course_data as $key => $value) {
        $display_value = strlen($value) > 50 ? substr($value, 0, 50) . "..." : $value;
        echo "<tr><td><strong>$key</strong></td><td>$display_value</td></tr>";
    }
    echo "</table>";

    echo "<p>✅ Course data prepared</p>";
    echo "<p><strong>Name EN:</strong> {$course_data['name_en']}</p>";
    echo "<p><strong>Name AR:</strong> {$course_data['name_ar']}</p>";
    echo "<p><strong>Team ID:</strong> {$course_data['team_id']}</p>";
    echo "<p><strong>Category ID:</strong> {$course_data['category_id']}</p>";

    // Test insertion
    echo "<h2>💾 Testing Database Insertion</h2>";

    try {
        echo "<p>🔄 Attempting insertion...</p>";
        $result = $obj_db->insert('courses', $course_data);

        if($result === true) {
            echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; margin: 10px 0;'>";
            echo "<h3>🎉 SUCCESS! Course Created!</h3>";

            // Get the created course
            $last_course = $obj_db->query("SELECT * FROM courses WHERE team_id = ? ORDER BY id DESC LIMIT 1", array($obj_user->id));
            if($last_course && $last_course->count() > 0) {
                $course = $last_course->first();
                echo "<p><strong>Course ID:</strong> {$course->id}</p>";
                echo "<p><strong>Name:</strong> {$course->name_ar}</p>";
                echo "<p><strong>Status:</strong> {$course->status}</p>";
                echo "<p><a href='ar/courses' style='color: blue;'>View Courses List</a></p>";
            }
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
            echo "<h3>❌ Insertion Failed</h3>";
            echo "<p><strong>Result:</strong> " . var_export($result, true) . "</p>";
            echo "</div>";
        }

    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
        echo "<h3>❌ Database Exception</h3>";
        echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
        echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
        echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
        echo "</div>";
    }

} else {
    echo "<h2>📝 Instructions</h2>";
    echo "<p>Submit the course form to test insertion.</p>";
}

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>