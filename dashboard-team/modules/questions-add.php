<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$img_err	= "";
$image		= "";
$video		= "";

$params 		= explode("/" , $_GET["url"]);
$team_id		= $obj_user->id;

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);
		$course_id     	= strip_tags($_POST['courses']);
		$is_active	 	= isset($_POST['is_active']) ? $_POST["is_active"] : "1";

		// Basic validation
		if(empty($title_en) || empty($title_ar) || empty($course_id)) {
			$msg = '<label class="alert alert-danger" style="display:block;">Please fill all required fields</label>';
		} else {
		
		$img_err = ""; // Initialize error variable
		$lesson_id     	= (isset($_POST['lessons']) && !empty($_POST['lessons'])) ? strip_tags($_POST['lessons']) : NULL;
		$video			= isset($_POST['url']) ? strip_tags($_POST['url']) : "";
		$image      	= "";
		// Handle image upload (optional) - Enhanced validation
		if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK && !empty($_FILES['image']['name'])) {
			$file = $_FILES['image'];
			$filename = $file['name'];
			$tempname = $file['tmp_name'];
			$filesize = $file['size'];
			$filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
			
			// Allowed file types
			$allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'webp');
			
			if (in_array($filetype, $allowed_types) && $filesize < 10000000) { // 10MB limit
				$newfilename = substr(md5(uniqid()), 0, 10) . '.' . $filetype;
				$targetpath = "../uploads/questions/" . $newfilename;
				
				// Create directory if it doesn't exist
				if (!file_exists("../uploads/questions/")) {
					mkdir("../uploads/questions/", 0777, true);
				}
				
				if (move_uploaded_file($tempname, $targetpath)) {
					$image = "uploads/questions/" . $newfilename;
				} else {
					$img_err = "Failed to upload image. Please check directory permissions.";
				}
			} else {
				$img_err = "Invalid image file. Allowed: JPG, PNG, GIF, WEBP (max 10MB). Found: " . $filetype . " (" . round($filesize/1024/1024, 2) . "MB)";
			}
		} elseif (isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE) {
			// Handle upload errors
			switch($_FILES['image']['error']) {
				case UPLOAD_ERR_INI_SIZE:
				case UPLOAD_ERR_FORM_SIZE:
					$img_err = "File is too large.";
					break;
				case UPLOAD_ERR_PARTIAL:
					$img_err = "File was only partially uploaded.";
					break;
				default:
					$img_err = "File upload error occurred.";
			}
		}
		/*
		if ($_FILES['video']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadVedioPath( $_FILES['video'] , "../uploads/questions/video/");
			if($path == "error002"){
				$img_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image = str_replace("../","",$path) ;
			}
		}
		*/

	    $params = [
        	"title_en"      => $title_en,
        	"title_ar"      => $title_ar,
			"image"		    => $image,
			"video"		    => $video,
			"course_id"		=> $course_id,
			"is_active"		=> $is_active
	    ];

	    // Add lesson_id if provided (for lesson-specific questions)
	    if(!empty($lesson_id)) {
	        $params["lesson_id"] = $lesson_id;
	    }

			try {
				$result = $obj_db->insert('questions', $params);

				if($result == true){
					// Redirect after successful insertion to prevent blank page
					header("Location: " . $obj_lg->GETLANG() . "/questions-add?success=1");
					exit();
				} else {
					$msg = '<label class="alert alert-danger" style="display:block;">' . $obj_lg->get('questions-add-15') ."</label>";
				}
			} catch (Exception $e) {
				$msg = '<label class="alert alert-danger" style="display:block;">Database error: ' . $e->getMessage() . '</label>';
			}
		}
	}
}

// Check for success message
if(isset($_GET['success']) && $_GET['success'] == '1') {
  $msg = '<label class="alert alert-success" style="display:block;">' . $obj_lg->get('questions-add-14') ."</label>";
  $title_ar = "";
  $title_en = "";
}

$html_courses 	 = "";
$res_courses 	 = $obj_db->get('courses',"*",array('team_id',"=",$team_id));
foreach( $res_courses->results() as $line){
	if($line->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_courses  .= "<option value='".$line->id."' > $name </option>";
	}
}


// Get lessons grouped by course
$html_lessons = '<option value="">Course-level question (no specific lesson)</option>';
try {
    $res_lessons = $obj_db->query("
        SELECT l.*, c.name_en as course_name_en, c.name_ar as course_name_ar
        FROM lessons l
        JOIN courses c ON l.course_id = c.id
        WHERE l.is_active = 1 AND c.team_id = ?
        ORDER BY c.id, l.id
    ", array($team_id));
    if($res_lessons && $res_lessons->count() > 0){
        $current_course = "";
        foreach($res_lessons->results() as $lesson){
            $course_name = ($obj_lg->GETLANG() == "en") ? $lesson->course_name_en : $lesson->course_name_ar;
            $lesson_name = ($obj_lg->GETLANG() == "en") ? $lesson->name_en : $lesson->name_ar;

            if($current_course != $lesson->course_id){
                if($current_course != "") $html_lessons .= '</optgroup>';
                $html_lessons .= '<optgroup label="'.$course_name.'">';
                $current_course = $lesson->course_id;
            }
            $html_lessons .= '<option value="'.$lesson->id.'" data-course="'.$lesson->course_id.'">'.$lesson_name.'</option>';
        }
        if($current_course != "") $html_lessons .= '</optgroup>';
    }
} catch (Exception $e) {
    // Handle error silently
}

view::replace("[html_courses]",     	$html_courses);
view::replace("[html_lessons]",     	$html_lessons);
view::replace("[title_en]",     		$title_en);
view::replace("[title_ar]",     		$title_ar);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename);
view::display();
?>
