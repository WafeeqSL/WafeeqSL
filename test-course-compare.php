<?php
session_start();
require_once("includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "includes/".$class_name.".php";
});

$obj_db = DB::getInstance();
$obj_user = isset($_SESSION['userdata_team']) ? $_SESSION['userdata_team'] : null;
$obj_lg = new LG();

echo "<h1>Course Edit vs Test Comparison</h1>";

$course_id = 11;

// Load current course data
$row = $obj_db->get('courses',"*",array('id',"=",$course_id));
if($row->count() > 0) {
    $course = $row->first();
    echo "<h3>Current Database Values:</h3>";
    echo "name_en: '" . $course->name_en . "'<br>";
    echo "name_ar: '" . $course->name_ar . "'<br>";
    echo "desc_en: '" . $course->desc_en . "'<br>";
    echo "desc_ar: '" . $course->desc_ar . "'<br>";
}

if(isset($_POST['real_submit'])) {
    echo "<h3>REAL COURSE EDIT SUBMISSION TEST:</h3>";

    // Use EXACT same logic as course edit form
    $request_id = isset($_POST['id']) ? strip_tags($_POST['id']) : "";
    $name_en = isset($_POST['name_en']) ? strip_tags($_POST['name_en']) : "";
    $name_ar = isset($_POST['name_ar']) ? strip_tags($_POST['name_ar']) : "";
    $desc_en = isset($_POST['desc_en']) ? strip_tags($_POST['desc_en']) : "";
    $desc_ar = isset($_POST['desc_ar']) ? strip_tags($_POST['desc_ar']) : "";

    echo "Received data:<br>";
    echo "request_id: '$request_id'<br>";
    echo "name_en: '$name_en'<br>";
    echo "name_ar: '$name_ar'<br>";
    echo "desc_en: '$desc_en'<br>";
    echo "desc_ar: '$desc_ar'<br>";

    // Build params exactly like course edit
    $params = [
        "name_en" => $name_en,
        "name_ar" => $name_ar,
        "desc_en" => $desc_en,
        "desc_ar" => $desc_ar,
        "dateupdated" => date("Y-m-d h:i:s"), // Note: same format as course edit
    ];

    echo "<br>Update params:<br>";
    foreach($params as $key => $value) {
        echo "$key = '$value'<br>";
    }

    try {
        $result = $obj_db->update('courses', array("id" => $request_id), $params);

        if($result == true) {
            echo "<p style='color:green;'>✓ REAL UPDATE SUCCESSFUL</p>";

            // Test reload exactly like course edit
            $reload_row = $obj_db->get('courses',"*",array('id',"=",$request_id));
            if($reload_row->count() > 0) {
                $reload_data = $reload_row->first();
                echo "<br>Reloaded data:<br>";
                echo "name_en: '" . $reload_data->name_en . "'<br>";
                echo "name_ar: '" . $reload_data->name_ar . "'<br>";
                echo "desc_en: '" . $reload_data->desc_en . "'<br>";
                echo "desc_ar: '" . $reload_data->desc_ar . "'<br>";
            }

            // Test the redirect that course edit does
            echo "<br><strong>Course edit would redirect to:</strong><br>";
            echo $obj_lg->GETLANG() . "/courses-edit/" . $request_id . "?updated=1<br>";
            echo "<a href='dashboard-team/" . $obj_lg->GETLANG() . "/courses-edit/" . $request_id . "?updated=1'>Click to test redirect</a>";

        } else {
            echo "<p style='color:red;'>✗ UPDATE FAILED</p>";
        }

    } catch (Exception $e) {
        echo "<p style='color:red;'>ERROR: " . $e->getMessage() . "</p>";
    }
}
?>

<style>
body { font-family: Arial; margin: 20px; }
.test-form { background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 5px; }
input, textarea { margin: 5px 0; padding: 8px; width: 300px; display: block; }
button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; margin: 10px 0; }
</style>

<div class="test-form">
    <h3>Test Real Course Edit Logic</h3>
    <form method="POST" action="">
        <input type="hidden" name="id" value="11">

        <label>Name EN:</label>
        <input type="text" name="name_en" value="REAL TEST UPDATE" required>

        <label>Name AR:</label>
        <input type="text" name="name_ar" value="تحديث حقيقي تجريبي" required>

        <label>Description EN:</label>
        <textarea name="desc_en">Real test description EN</textarea>

        <label>Description AR:</label>
        <textarea name="desc_ar">وصف تجريبي حقيقي عربي</textarea>

        <button type="submit" name="real_submit">Submit Real Course Edit Test</button>
    </form>
</div>

<h3>Comparison Results:</h3>
<ol>
    <li><strong>Simple test</strong>: Database update works ✓</li>
    <li><strong>Real course edit test</strong>: Use form above to test exact same logic</li>
    <li><strong>Compare behavior</strong>: Does this behave differently than actual course edit?</li>
</ol>

<p><a href="test-course-submit.php">← Back to Simple Test</a></p>
<p><a href="dashboard-team/ar/courses-edit/11">← Back to Real Course Edit</a></p>