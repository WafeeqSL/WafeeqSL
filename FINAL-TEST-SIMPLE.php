<?php
session_start();
require_once("includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "includes/".$class_name.".php";
});

$obj_db = DB::getInstance();
$obj_user = isset($_SESSION['userdata_team']) ? $_SESSION['userdata_team'] : null;

if(!$obj_user) {
    die("Not logged in as team");
}

$course_id = 11;
$message = "";

// Handle form submission
if(isset($_POST['simple_submit'])) {
    $new_name_en = $_POST['name_en'];
    $new_name_ar = $_POST['name_ar'];

    $update_result = $obj_db->update('courses',
        array("id" => $course_id),
        array(
            "name_en" => $new_name_en,
            "name_ar" => $new_name_ar,
            "dateupdated" => date("Y-m-d H:i:s")
        )
    );

    if($update_result) {
        $message = "<div style='background:green;color:white;padding:10px;'>SUCCESS: Course updated!</div>";
    } else {
        $message = "<div style='background:red;color:white;padding:10px;'>ERROR: Update failed!</div>";
    }
}

// Load current course data
$row = $obj_db->get('courses',"*",array('id',"=",$course_id));
if($row->count() > 0) {
    $course = $row->first();
    if($course->team_id != $obj_user->id) {
        die("Course doesn't belong to your team");
    }
} else {
    die("Course not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FINAL SIMPLE TEST</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f0f0; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; }
        input, textarea { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 2px solid #ddd; font-size: 16px; }
        button { background: #007cba; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        .debug { background: #ffffcc; padding: 10px; margin: 10px 0; border: 1px solid #999; }
    </style>
</head>
<body>

<div class="container">
    <h1>🔥 FINAL SIMPLE COURSE EDIT TEST 🔥</h1>

    <?php echo $message; ?>

    <div class="debug">
        <h3>DEBUG INFO:</h3>
        <strong>Course ID:</strong> <?php echo $course_id; ?><br>
        <strong>Team ID:</strong> <?php echo $obj_user->id; ?><br>
        <strong>Current DB name_en:</strong> "<?php echo htmlspecialchars($course->name_en); ?>"<br>
        <strong>Current DB name_ar:</strong> "<?php echo htmlspecialchars($course->name_ar); ?>"<br>
        <strong>Last Updated:</strong> <?php echo $course->dateupdated; ?><br>
    </div>

    <form method="POST" action="">
        <h3>Edit Course:</h3>

        <label><strong>Name EN:</strong></label>
        <input type="text" name="name_en" value="<?php echo htmlspecialchars($course->name_en); ?>" required>

        <label><strong>Name AR:</strong></label>
        <input type="text" name="name_ar" value="<?php echo htmlspecialchars($course->name_ar); ?>" required>

        <button type="submit" name="simple_submit">UPDATE COURSE</button>
    </form>

    <div class="debug">
        <h3>WHAT TO TEST:</h3>
        <ol>
            <li><strong>Check that current values show in form fields above ↑</strong></li>
            <li><strong>Change the values</strong></li>
            <li><strong>Click UPDATE COURSE</strong></li>
            <li><strong>Check that form reloads with NEW values</strong></li>
        </ol>

        <p><strong>If this simple test works:</strong> Problem is in the complex course edit system</p>
        <p><strong>If this simple test fails:</strong> Problem is deeper (database/session/browser)</p>
    </div>

</div>

</body>
</html>