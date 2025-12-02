<?php
// Choice deletion debug script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Choice Deletion Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Check if this is a delete request
if($_POST) {
    echo "<h2>🗑️ DELETE REQUEST DETECTED</h2>";

    echo "<h3>📋 All POST Data:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr><th>Field</th><th>Value</th><th>Status</th></tr>";
    foreach($_POST as $key => $value) {
        $status = !empty($value) ? '✅' : '❌';
        echo "<tr><td><strong>$key</strong></td><td>" . htmlspecialchars($value) . "</td><td>$status</td></tr>";
    }
    echo "</table>";

    // Check specific deletion fields
    echo "<h3>🔍 Deletion Field Analysis:</h3>";
    $save = isset($_POST['save']) ? $_POST['save'] : 'NOT SET';
    $deleteing = isset($_POST['deleteing']) ? $_POST['deleteing'] : 'NOT SET';
    $id_delete = isset($_POST['id_delete']) ? $_POST['id_delete'] : 'NOT SET';

    echo "<p><strong>save:</strong> '{$save}'</p>";
    echo "<p><strong>deleteing:</strong> '{$deleteing}'</p>";
    echo "<p><strong>id_delete:</strong> '{$id_delete}'</p>";

    // Check validation conditions
    echo "<h3>✅ Validation Check:</h3>";
    $save_ok = isset($_POST['save']) && $_POST['save'];
    $deleteing_ok = isset($_POST['deleteing']) && $_POST['deleteing'] == 'savedata';
    $id_ok = isset($_POST['id_delete']) && !empty($_POST['id_delete']);

    echo "<p>Save check: " . ($save_ok ? "✅ PASS" : "❌ FAIL") . "</p>";
    echo "<p>Deleteing check: " . ($deleteing_ok ? "✅ PASS" : "❌ FAIL") . "</p>";
    echo "<p>ID check: " . ($id_ok ? "✅ PASS" : "❌ FAIL") . "</p>";
    echo "<p><strong>Overall validation: " . ($save_ok && $deleteing_ok && $id_ok ? "✅ SHOULD PROCEED" : "❌ WILL FAIL") . "</strong></p>";

    if($save_ok && $deleteing_ok) {
        if(empty($_POST['id_delete'])) {
            echo "<div style='background: #f8d7da; padding: 15px; border: 1px solid #f5c6cb; margin: 10px 0;'>";
            echo "<h4>❌ ROOT CAUSE FOUND!</h4>";
            echo "<p>The form submission is working correctly, but <strong>id_delete is empty</strong>.</p>";
            echo "<p>This means the JavaScript OnDelete() function is not setting the ID properly.</p>";
            echo "</div>";
        } else {
            echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; margin: 10px 0;'>";
            echo "<h4>✅ Form validation passes!</h4>";
            echo "<p>ID: {$_POST['id_delete']}</p>";
            echo "</div>";

            // Test actual deletion if we have everything
            try {
                session_start();
                include_once '../includes/setting.php';
                include_once '../includes/DB.php';
                include_once '../includes/language.php';

                $obj_db = DB::getInstance();
                $obj_lg = new language();

                if(isset($_SESSION['userdata_team'])) {
                    $obj_user = $_SESSION['userdata_team'];
                    $id_delete = strip_tags($_POST['id_delete']);

                    // Check if choice exists
                    $check_choice = $obj_db->get('questions_choose', '*', array('id', '=', $id_delete));
                    if($check_choice && $check_choice->count() > 0) {
                        $choice = $check_choice->first();
                        echo "<p>✅ Choice found: {$choice->name_ar} (ID: {$choice->id})</p>";

                        // Test deletion
                        $result_del = $obj_db->delete("questions_choose", array('id','=',$id_delete));
                        if($result_del == true) {
                            echo "<p>✅ Deletion successful!</p>";
                        } else {
                            echo "<p>❌ Deletion failed</p>";
                        }
                    } else {
                        echo "<p>❌ Choice not found with ID: {$id_delete}</p>";
                    }
                } else {
                    echo "<p>❌ No team session found</p>";
                }
            } catch (Exception $e) {
                echo "<p>❌ Error: " . $e->getMessage() . "</p>";
            }
        }
    }

} else {
    echo "<h2>📝 Instructions</h2>";
    echo "<p>This script will show you exactly what data the delete form is sending.</p>";
    echo "<p><strong>To test:</strong></p>";
    echo "<ol>";
    echo "<li>Go to the questions-choose page</li>";
    echo "<li>Temporarily change the form action in footer.view from [language]/[pagename] to 'choice-delete-debug.php'</li>";
    echo "<li>Try to delete a choice</li>";
    echo "<li>You'll see exactly what data is being sent</li>";
    echo "</ol>";

    echo "<h3>🔧 Temporary Fix Instructions:</h3>";
    echo "<p>In footer.view, change:</p>";
    echo "<code>&lt;form method=\"post\" action=\"[language]/[pagename]\"&gt;</code>";
    echo "<p>To:</p>";
    echo "<code>&lt;form method=\"post\" action=\"choice-delete-debug.php\"&gt;</code>";
    echo "<p>Don't forget to change it back!</p>";
}

echo "<h2>📋 JavaScript Check</h2>";
echo "<p>The OnDelete() function should set the id_delete field. Check browser console for any JavaScript errors.</p>";

echo "<script>";
echo "console.log('🔍 CHOICE DEBUG: Checking OnDelete function...');";
echo "if(typeof OnDelete === 'function') {";
echo "    console.log('✅ OnDelete function exists');";
echo "} else {";
echo "    console.log('❌ OnDelete function not found');";
echo "}";
echo "</script>";

echo "<p><strong>Debug completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>