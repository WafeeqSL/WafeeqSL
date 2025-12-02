<?php
// Simple deletion debug script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Course Deletion Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Check if this is a delete request
if($_POST && isset($_POST['deleteing']) && $_POST['deleteing'] == 'savedata') {
    echo "<h2>🗑️ DELETE REQUEST DETECTED</h2>";

    try {
        // Start session
        session_start();
        echo "<p>✅ Session started</p>";

        // Load required files
        include_once '../includes/setting.php';
        echo "<p>✅ Setting.php loaded</p>";

        include_once '../includes/DB.php';
        echo "<p>✅ DB.php loaded</p>";

        include_once '../includes/language.php';
        echo "<p>✅ language.php loaded</p>";

        include_once '../includes/notification.php';
        echo "<p>✅ notification.php loaded</p>";

        // Initialize objects
        $obj_db = DB::getInstance();
        echo "<p>✅ Database connection established</p>";

        $obj_lg = new Language();
        echo "<p>✅ Language object created</p>";

        // Check session
        if(!isset($_SESSION['userdata_team'])) {
            echo "<p>❌ No team session found</p>";
            echo "<p>Session keys: " . implode(', ', array_keys($_SESSION)) . "</p>";
            exit;
        }

        $obj_user = $_SESSION['userdata_team'];
        echo "<p>✅ Team user found - ID: {$obj_user->id}</p>";

        // Get course ID
        $id_delete = strip_tags($_POST['id_delete']);
        echo "<p><strong>Course ID to delete:</strong> {$id_delete}</p>";

        // Check if course exists
        $check_course = $obj_db->get('courses', '*', array('id', '=', $id_delete));
        if($check_course && $check_course->count() > 0) {
            $course = $check_course->first();
            echo "<p>✅ Course found: {$course->name_ar} (Team: {$course->team_id})</p>";

            // Check ownership
            if($course->team_id != $obj_user->id) {
                echo "<p>❌ Permission denied - Course belongs to team {$course->team_id}, but user is team {$obj_user->id}</p>";
                exit;
            }
            echo "<p>✅ Permission check passed</p>";
        } else {
            echo "<p>❌ Course not found with ID: {$id_delete}</p>";
            exit;
        }

        // Attempt deletion
        echo "<h3>🔄 Attempting Deletion...</h3>";
        $result_del = $obj_db->delete("courses", array('id','=',$id_delete));

        if($result_del == true) {
            echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; margin: 10px 0;'>";
            echo "<h3>✅ SUCCESS! Course Deleted!</h3>";
            echo "<p>Course ID {$id_delete} has been successfully deleted</p>";

            // Test notification
            try {
                notification::notification_team_delete_course($obj_user->id, $id_delete);
                echo "<p>✅ Notification sent successfully</p>";
            } catch (Exception $e) {
                echo "<p>⚠️ Notification failed: " . $e->getMessage() . "</p>";
            }

            echo "</div>";

            // Test redirect URL
            $lang = $obj_lg->GETLANG();
            $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=1";
            echo "<p><strong>Would redirect to:</strong> <a href='{$redirect_url}'>{$redirect_url}</a></p>";

        } else {
            echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
            echo "<h3>❌ Deletion Failed</h3>";
            echo "<p>Result: " . var_export($result_del, true) . "</p>";
            echo "</div>";
        }

    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
        echo "<h3>❌ ERROR OCCURRED</h3>";
        echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
        echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
        echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
        echo "<p><strong>Stack trace:</strong></p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
        echo "</div>";
    }

} else {
    echo "<h2>📝 Instructions</h2>";
    echo "<p>Use this form to test course deletion:</p>";

    // Show available courses
    try {
        session_start();
        include_once '../includes/setting.php';
        include_once '../includes/DB.php';
        $obj_db = DB::getInstance();

        if(isset($_SESSION['userdata_team'])) {
            $obj_user = $_SESSION['userdata_team'];
            $courses = $obj_db->get('courses', '*', array('team_id', '=', $obj_user->id));

            if($courses && $courses->count() > 0) {
                echo "<h3>Your Courses:</h3>";
                echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
                echo "<tr><th>ID</th><th>Name (AR)</th><th>Name (EN)</th><th>Status</th><th>Action</th></tr>";

                foreach($courses->results() as $course) {
                    echo "<tr>";
                    echo "<td>{$course->id}</td>";
                    echo "<td>{$course->name_ar}</td>";
                    echo "<td>{$course->name_en}</td>";
                    echo "<td>{$course->status}</td>";
                    echo "<td>";
                    echo "<form method='post' style='display: inline;'>";
                    echo "<input type='hidden' name='id_delete' value='{$course->id}'>";
                    echo "<input type='hidden' name='deleteing' value='savedata'>";
                    echo "<button type='submit' onclick='return confirm(\"Delete course {$course->name_ar}?\")' style='background: red; color: white; padding: 5px 10px; border: none;'>Delete</button>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No courses found for your team.</p>";
            }
        } else {
            echo "<p>❌ No team session found. Please login first.</p>";
        }
    } catch (Exception $e) {
        echo "<p>❌ Error loading courses: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>📋 Debug Info</h2>";
echo "<p><strong>POST Data:</strong></p>";
echo "<pre>" . print_r($_POST, true) . "</pre>";

echo "<p><strong>Session Data:</strong></p>";
if(session_status() == PHP_SESSION_NONE) session_start();
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>