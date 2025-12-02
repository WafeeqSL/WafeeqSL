<?php
// FIXED VERSION - Working properly with the dashboard-team template system
$params = explode("/", $_GET["url"]);
$request_id = $params[count($params) - 1];
$msg = "";

// Show success message if redirected after update
if(isset($_GET['updated']) && $_GET['updated'] == '1') {
    $msg = '<label class="alert alert-success">' . $obj_lg->get('courses-edit-18') . "</label>";
}

// Initialize all variables
$name_en = "";
$name_ar = "";
$desc_ar = "";
$desc_en = "";
$condition_en = "";
$condition_ar = "";
$includes_en = "";
$includes_ar = "";
$date_start = "";
$date_end = "";
$status = "";
$team_id = "";
$category_id = "";
$price = "";
$keywords = "";
$short_en = "";
$short_ar = "";
$old_imgcourses = "";
$old_image_en = "";
$isactive = "";
$old_video = "";
$img_err = "";
$html_old_images = "";
$html_old_images_en = "";

// Handle form submission FIRST
if(isset($_POST['save']) && $_POST['save'] && $_POST['saverequest'] == "save") {
    $name_en = isset($_POST['name_en']) ? strip_tags($_POST['name_en']) : "";
    $name_ar = isset($_POST['name_ar']) ? strip_tags($_POST['name_ar']) : "";
    $desc_en = isset($_POST['desc_en']) ? strip_tags($_POST['desc_en']) : "";
    $desc_ar = isset($_POST['desc_ar']) ? strip_tags($_POST['desc_ar']) : "";
    $short_en = isset($_POST['short_en']) ? strip_tags($_POST['short_en']) : "";
    $short_ar = isset($_POST['short_ar']) ? strip_tags($_POST['short_ar']) : "";
    $condition_en = isset($_POST['condition_en']) ? strip_tags($_POST['condition_en']) : "";
    $condition_ar = isset($_POST['condition_ar']) ? strip_tags($_POST['condition_ar']) : "";
    $includes_en = isset($_POST['includes_en']) ? strip_tags($_POST['includes_en']) : "";
    $includes_ar = isset($_POST['includes_ar']) ? strip_tags($_POST['includes_ar']) : "";
    $date_start = isset($_POST['date_start']) ? strip_tags($_POST['date_start']) : "";
    $date_end = isset($_POST['date_end']) ? strip_tags($_POST['date_end']) : "";
    $price = isset($_POST['price']) ? strip_tags($_POST['price']) : "";
    $status = isset($_POST['status']) ? strip_tags($_POST['status']) : "";
    $keywords = isset($_POST['keywords']) ? strip_tags($_POST['keywords']) : "";
    $is_active = isset($_POST['is_active']) ? $_POST["is_active"] : "1";

    // Handle file uploads
    $old_imgcourses = isset($_POST["old_imgcourses"]) ? $_POST["old_imgcourses"] : "";
    $arr_imgcourse = [];
    if(isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $uploaddir = '../uploads/courses/';
        if (!file_exists($uploaddir)) {
            mkdir($uploaddir, 0777, true);
        }
        foreach($_FILES['image']['name'] as $key => $val) {
            $fileimage = basename($_FILES['image']['name'][$key]);
            $uploadfile = $uploaddir . $fileimage;
            if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
                $arr_imgcourse[] = "uploads/courses/".$fileimage;
            }
        }
    }
    $courses_images = (count($arr_imgcourse) > 0) ? json_encode($arr_imgcourse, true) : $old_imgcourses;

    $arr_imgcourse_en = [];
    if(isset($_FILES['images_en']) && !empty($_FILES['images_en']['tmp_name'])) {
        $uploaddir = '../uploads/courses/';
        foreach($_FILES['images_en']['name'] as $key => $val) {
            $fileimage = basename($_FILES['images_en']['name'][$key]);
            $uploadfile = $uploaddir . $fileimage;
            if (move_uploaded_file($_FILES['images_en']['tmp_name'][$key], $uploadfile)) {
                $arr_imgcourse_en[] = "uploads/courses/".$fileimage;
            }
        }
    }
    $courses_images_en = (count($arr_imgcourse_en) > 0) ? json_encode($arr_imgcourse_en, true) : (isset($_POST["old_imgcourses_en"]) ? $_POST["old_imgcourses_en"] : "");

    $video = isset($_POST['old_video']) ? strip_tags($_POST['old_video']) : "";
    if (isset($_FILES['video']) && $_FILES['video']['name'] != "") {
        $path_video = upload::UploadVedioPath($_FILES['video'], "../uploads/courses/video/");
        if($path_video == "error002") {
            $img_err = "The video you try to upload is too large try another one. err002";
        } elseif($path_video == "error001") {
            $img_err = "The video you try to upload is not valid,try another one. err001";
        } else {
            $video = str_replace("../", "", $path_video);
        }
    }

    // Database update
    $update_result = $obj_db->update('courses',
        array("id" => $request_id),
        array(
            "name_en" => $name_en,
            "name_ar" => $name_ar,
            "desc_en" => $desc_en,
            "desc_ar" => $desc_ar,
            "short_en" => $short_en,
            "short_ar" => $short_ar,
            "condition_en" => $condition_en,
            "condition_ar" => $condition_ar,
            "includes_en" => $includes_en,
            "includes_ar" => $includes_ar,
            "price" => $price,
            "images" => $courses_images,
            "images_en" => $courses_images_en,
            "status" => $status,
            "date_start" => $date_start,
            "date_end" => $date_end,
            "video_intro" => $video,
            "is_active" => $is_active,
            "keywords" => $keywords,
            "dateupdated" => date("Y-m-d H:i:s")
        )
    );

    if($update_result) {
        Notification::notification_team_edit_course($obj_user->id, $request_id);
        // SIMPLE RELOAD - redirect back to same page to show fresh data
        header("Location: " . $obj_lg->GETLANG() . "/courses-edit/" . $request_id . "?updated=1");
        exit();
    } else {
        $msg = '<label class="alert alert-danger">' . $obj_lg->get('courses-edit-19') . "</label>";
    }
}

// Load current course data
$row = $obj_db->get('courses', "*", array('id', "=", $request_id));
if($row->count() > 0) {
    $course = $row->first();
    // Security check: ensure course belongs to current team
    if($course->team_id != $obj_user->id) {
        header("Location: " . $obj_lg->GETLANG() . "/courses");
        exit();
    }

    // DEBUG: Add extensive console logging
    echo "<script>console.log('=== COURSE DATA DEBUG ===');</script>";
    echo "<script>console.log('Course ID: " . $request_id . "');</script>";
    echo "<script>console.log('Raw name_en from DB: \"" . addslashes($course->name_en) . "\"');</script>";
    echo "<script>console.log('Raw name_ar from DB: \"" . addslashes($course->name_ar) . "\"');</script>";
    echo "<script>console.log('Raw desc_en from DB: \"" . addslashes($course->desc_en) . "\"');</script>";
    echo "<script>console.log('Raw desc_ar from DB: \"" . addslashes($course->desc_ar) . "\"');</script>";

    // Load all course data into variables
    $name_en = $course->name_en;
    $name_ar = $course->name_ar;
    $desc_ar = $course->desc_ar;
    $desc_en = $course->desc_en;
    $condition_en = $course->condition_en;
    $condition_ar = $course->condition_ar;
    $includes_en = $course->includes_en;
    $includes_ar = $course->includes_ar;
    $date_start = $course->date_start;
    $date_end = $course->date_end;
    $status = $course->status;
    $team_id = $course->team_id;
    $category_id = $course->category_id;
    $price = $course->price;
    $keywords = $course->keywords;
    $short_en = $course->short_en;
    $short_ar = $course->short_ar;
    $old_imgcourses = $course->images;
    $old_image_en = $course->images_en;
    $isactive = $course->is_active;
    $old_video = $course->video_intro;

    // Process images
    if($course->images != "") {
        $view_images = json_decode($course->images);
        if(count($view_images) > 0) {
            foreach($view_images as $img) {
                $html_old_images .= "<img class='img-output' src='../".$img."' />";
            }
        }
    }

    if($course->images_en != "") {
        $view_images = json_decode($course->images_en);
        if(is_array($view_images) && count($view_images) > 0) {
            foreach($view_images as $img) {
                $html_old_images_en .= "<img class='img-output' src='../".$img."' />";
            }
        }
    }
} else {
    header("Location: " . $obj_lg->GETLANG() . "/courses");
    exit();
}

// Build dropdown options
$html_teams = "";
$res_teams = $obj_db->get('teams', "*", array('id', ">", 0));
foreach($res_teams->results() as $line) {
    if($line->is_active == "1") {
        $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
        $selected = ($team_id == $line->id) ? "selected='selected'" : "";
        $html_teams .= "<option value='".$line->id."' ".$selected."> $name </option>";
    }
}

$html_categories = "";
$re_categories = $obj_db->get('categories', "*", array('id', ">", 0));
foreach($re_categories->results() as $line) {
    if($line->is_active == "1") {
        $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
        $selected = ($category_id == $line->id) ? "selected='selected'" : "";
        $html_categories .= "<option value='".$line->id."' ".$selected."> $name </option>";
    }
}

$html_is_active = "";
$unselected = ($isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";

// Load template and replace placeholders
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 50);

// DEBUG: Log template replacement values
echo "<script>console.log('=== TEMPLATE REPLACEMENT DEBUG ===');</script>";
echo "<script>console.log('Replacing [name_en] with: \"" . addslashes($name_en) . "\"');</script>";
echo "<script>console.log('Replacing [name_ar] with: \"" . addslashes($name_ar) . "\"');</script>";
echo "<script>console.log('Replacing [desc_en] with: \"" . addslashes($desc_en) . "\"');</script>";
echo "<script>console.log('Replacing [desc_ar] with: \"" . addslashes($desc_ar) . "\"');</script>";

view::replace("[request_id]", $request_id);
view::replace("[name_en]", $name_en);
view::replace("[name_ar]", $name_ar);
view::replace("[desc_ar]", $desc_ar);
view::replace("[desc_en]", $desc_en);
view::replace("[short_en]", $short_en);
view::replace("[short_ar]", $short_ar);
view::replace("[includes_en]", $includes_en);
view::replace("[includes_ar]", $includes_ar);
view::replace("[condition_en]", $condition_en);
view::replace("[condition_ar]", $condition_ar);
view::replace("[date_start]", $date_start);
view::replace("[date_end]", $date_end);
view::replace("[status]", $status);
view::replace("[team_id]", $team_id);
view::replace("[price]", $price);
view::replace("[keywords]", $keywords);
view::replace("[old_image_en]", $old_image_en);
view::replace("[old_imgcourses]", $old_imgcourses);
view::replace("[html_old_images]", $html_old_images);
view::replace("[html_old_images_en]", $html_old_images_en);
view::replace("[html_teams]", $html_teams);
view::replace("[html_is_active]", $html_is_active);
view::replace("[old_video]", $old_video);
view::replace("[html_categories]", $html_categories);
view::replace("[pagename]", $pagename."/".$request_id);
view::replace("[msg]", $msg);
view::replace("[img_err]", $img_err);

view::display();
?>