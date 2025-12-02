<?php
// Debug question add process
include_once '../includes/setting.php';
include_once '../includes/DB.php';

$obj_db = DB::getInstance();

echo "<h1>Question Add Debug Test</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Check if we have POST data
if($_POST) {
    echo "<h2>POST Data Received:</h2>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    echo "<h2>FILES Data:</h2>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

    // Test the exact same logic as questions-add.php
    if(isset($_POST['save']) && $_POST['save'] && $_POST['saverequest'] == "save") {
        echo "<h2>Processing Form...</h2>";

        $title_en = strip_tags($_POST['title_en']);
        $title_ar = strip_tags($_POST['title_ar']);
        $course_id = strip_tags($_POST['courses']);
        $is_active = isset($_POST['is_active']) ? $_POST["is_active"] : "1";

        echo "<p><strong>Title EN:</strong> '$title_en'</p>";
        echo "<p><strong>Title AR:</strong> '$title_ar'</p>";
        echo "<p><strong>Course ID:</strong> '$course_id'</p>";
        echo "<p><strong>Is Active:</strong> '$is_active'</p>";

        // Basic validation
        if(empty($title_en) || empty($title_ar) || empty($course_id)) {
            echo "<p style='color: red;'><strong>VALIDATION FAILED:</strong> Missing required fields</p>";
        } else {
            echo "<p style='color: green;'><strong>VALIDATION PASSED</strong></p>";

            // Test team_id (simulate logged in user)
            $team_id = 1; // Use a test team ID
            echo "<p><strong>Team ID:</strong> $team_id</p>";

            // Security check: Verify the course belongs to this team
            try {
                $course_check = $obj_db->get('courses', '*', array('id', '=', $course_id, 'team_id', '=', $team_id));
                echo "<p><strong>Course ownership check:</strong> " . $course_check->count() . " courses found</p>";

                if($course_check->count() == 0) {
                    echo "<p style='color: red;'><strong>SECURITY CHECK FAILED:</strong> Course doesn't belong to team</p>";
                } else {
                    echo "<p style='color: green;'><strong>SECURITY CHECK PASSED</strong></p>";

                    // Process other fields
                    $lesson_id = (isset($_POST['lessons']) && !empty($_POST['lessons'])) ? strip_tags($_POST['lessons']) : NULL;
                    $video = isset($_POST['url']) ? strip_tags($_POST['url']) : "";
                    $image = "";

                    echo "<p><strong>Lesson ID:</strong> " . ($lesson_id ? $lesson_id : "NULL") . "</p>";
                    echo "<p><strong>Video:</strong> '$video'</p>";
                    echo "<p><strong>Image:</strong> '$image'</p>";

                    // Prepare params
                    $params = [
                        "title_en" => $title_en,
                        "title_ar" => $title_ar,
                        "image" => $image,
                        "video" => $video,
                        "course_id" => $course_id,
                        "is_active" => $is_active
                    ];

                    // Add lesson_id if provided
                    if(!empty($lesson_id)) {
                        $params["lesson_id"] = $lesson_id;
                    }

                    echo "<h3>Parameters to insert:</h3>";
                    echo "<pre>";
                    print_r($params);
                    echo "</pre>";

                    // Test the insert
                    try {
                        echo "<h3>Attempting Database Insert...</h3>";
                        $result = $obj_db->insert('questions', $params);

                        if($result == true) {
                            echo "<p style='color: green; font-weight: bold;'>✅ INSERT SUCCESSFUL!</p>";
                            echo "<p>Last inserted ID: " . $obj_db->lastInsertId() . "</p>";
                        } else {
                            echo "<p style='color: red; font-weight: bold;'>❌ INSERT FAILED!</p>";
                            echo "<p>Result: " . var_export($result, true) . "</p>";
                        }
                    } catch (Exception $e) {
                        echo "<p style='color: red; font-weight: bold;'>❌ DATABASE ERROR:</p>";
                        echo "<p>" . $e->getMessage() . "</p>";
                        echo "<pre>" . $e->getTraceAsString() . "</pre>";
                    }
                }
            } catch (Exception $e) {
                echo "<p style='color: red;'><strong>COURSE CHECK ERROR:</strong> " . $e->getMessage() . "</p>";
            }
        }
    } else {
        echo "<p style='color: orange;'>Form submitted but conditions not met</p>";
        echo "<p>save: " . (isset($_POST['save']) ? $_POST['save'] : "NOT SET") . "</p>";
        echo "<p>saverequest: " . (isset($_POST['saverequest']) ? $_POST['saverequest'] : "NOT SET") . "</p>";
    }
} else {
    echo "<h2>No POST data - Showing Test Form</h2>";

    // Show available courses for testing
    echo "<h3>Available Courses:</h3>";
    try {
        $courses = $obj_db->get('courses', '*', array('id', '>', 0));
        if($courses->count() > 0) {
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Name EN</th><th>Name AR</th><th>Team ID</th><th>Active</th></tr>";
            foreach($courses->results() as $course) {
                echo "<tr>";
                echo "<td>{$course->id}</td>";
                echo "<td>{$course->name_en}</td>";
                echo "<td>{$course->name_ar}</td>";
                echo "<td>{$course->team_id}</td>";
                echo "<td>{$course->is_active}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } catch (Exception $e) {
        echo "<p>Error loading courses: " . $e->getMessage() . "</p>";
    }

    echo '<form method="post" action="" enctype="multipart/form-data">
        <h3>Test Question Add Form</h3>
        <p>Title EN: <input type="text" name="title_en" value="Test Question EN" required /></p>
        <p>Title AR: <input type="text" name="title_ar" value="Test Question AR" required /></p>
        <p>Course ID: <input type="number" name="courses" value="1" required /></p>
        <p>Lesson ID: <input type="number" name="lessons" value="" placeholder="Optional" /></p>
        <p>Video URL: <input type="text" name="url" value="" placeholder="Optional" /></p>
        <p>Image: <input type="file" name="image" /></p>
        <p>Active:
            <input type="checkbox" name="is_active" value="1" checked />
            <input type="hidden" name="is_active" value="0" />
        </p>
        <input type="hidden" name="saverequest" value="save" />
        <p><button type="submit" name="save" value="1">Test Add Question</button></p>
    </form>';
}

// Show questions table structure
echo "<h2>Questions Table Structure:</h2>";
try {
    $structure = $obj_db->query("DESCRIBE questions");
    if($structure->count() > 0) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        foreach($structure->results() as $column) {
            echo "<tr>";
            echo "<td>{$column->Field}</td>";
            echo "<td>{$column->Type}</td>";
            echo "<td>{$column->Null}</td>";
            echo "<td>{$column->Key}</td>";
            echo "<td>{$column->Default}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p>Error getting table structure: " . $e->getMessage() . "</p>";
}

?>