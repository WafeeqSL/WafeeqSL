<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$title_en 		= "";	$title_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";
$html_old_image = "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$team_id		= $obj_user->id;
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id  = strip_tags($_POST['id']);
		$title_en    = strip_tags($_POST['title_en']);
		$title_ar    = strip_tags($_POST['title_ar']);
		$course_id	 = strip_tags($_POST['courses']);
		$lesson_id   = (isset($_POST['lessons']) && !empty($_POST['lessons'])) ? strip_tags($_POST['lessons']) : NULL;
		$image       = strip_tags($_POST['old_image']);
		$video       = strip_tags($_POST['url']); 		//old_video
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
		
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
					$image = strip_tags($_POST['old_image']); // Keep old image on error
				}
			} else {
				$img_err = "Invalid image file. Allowed: JPG, PNG, GIF, WEBP (max 10MB). Found: " . $filetype . " (" . round($filesize/1024/1024, 2) . "MB)";
				$image = strip_tags($_POST['old_image']); // Keep old image on error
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
			$image = strip_tags($_POST['old_image']); // Keep old image on error
		}
	    $params = [
        	"title_en"      	=> $title_en,
        	"title_ar"      	=> $title_ar,
			"image"		   		=> $image,
			"video"		    	=> $video,
			"course_id"			=> $course_id,
			"is_active"	   		=> $is_active,
			//"chooses"			=> "",
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];
	    
	    // Only add lesson_id if it's not empty (in case column doesn't exist yet)
	    if(!empty($lesson_id)) {
	        $params["lesson_id"] = $lesson_id;
	    }

		$result  = $obj_db->update('questions', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-edit-15') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('questions-edit-16') . "</label>";
	}
}


$row    = $obj_db->get('questions',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $title_en      	= $row->title_en;
  $title_ar      	= $row->title_ar;
  $course_id	 	= $row->course_id;
  $lesson_id	 	= $row->lesson_id;
  $old_image    	= $row->image;
  $old_video		= $row->video;
  $isactive			= $row->is_active;
}

$html_courses 	 = "";
$res_courses 	 = $obj_db->get('courses',"*",array('team_id',"=",$team_id));
foreach( $res_courses->results() as $line){
	if($line->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 		= ($course_id == $line->id) ? "selected='selected'" : "";
		$html_courses  .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}

// Get lessons grouped by course
$html_lessons = '<option value="">Course-level question (no specific lesson)</option>';
$res_lessons = $obj_db->query("
    SELECT l.*, c.name_en as course_name_en, c.name_ar as course_name_ar 
    FROM lessons l 
    JOIN courses c ON l.course_id = c.id 
    WHERE l.is_active = 1 AND c.team_id = ?
    ORDER BY c.id, l.id
", array($team_id));
if($res_lessons->count() > 0){
	$current_course = "";
	foreach($res_lessons->results() as $lesson){
		$course_name = ($obj_lg->GETLANG() == "en") ? $lesson->course_name_en : $lesson->course_name_ar;
		$lesson_name = ($obj_lg->GETLANG() == "en") ? $lesson->name_en : $lesson->name_ar;
		
		if($current_course != $lesson->course_id){
			if($current_course != "") $html_lessons .= '</optgroup>';
			$html_lessons .= '<optgroup label="'.$course_name.'">';
			$current_course = $lesson->course_id;
		}
		$selected = (isset($lesson_id) && $lesson_id == $lesson->id) ? 'selected="selected"' : '';
		$html_lessons .= '<option value="'.$lesson->id.'" data-course="'.$lesson->course_id.'" '.$selected.'>'.$lesson_name.'</option>';
	}
	if($current_course != "") $html_lessons .= '</optgroup>';
}
if(isset($old_video) && !empty($old_video) && strlen($old_video) > 5){
	// Only show video iframe if old_video looks like a valid video ID (not an image path)
	if(!strpos($old_video, '.jpg') && !strpos($old_video, '.png') && !strpos($old_video, '.gif') && !strpos($old_video, 'uploads/')){
		$video_view_html = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$old_video."/iframe' style='border: none' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
	} else {
		$video_view_html = '<p style="color: #666;">No video uploaded</p>';
	}
}else{
	$video_view_html = '<p style="color: #666;">No video uploaded</p>';
}
$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";

// Generate HTML for displaying current image
$html_old_image = "";
if(!empty($old_image)) {
    $img_src = "../" . $old_image;
    $html_old_image = '<div style="margin: 10px 0;">
        <p><strong>Current Image:</strong></p>
        <img src="'.$img_src.'" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; padding: 5px;" />
    </div>';
}

view::replace("[request_id]",   	$request_id);
view::replace("[title_en]",      	$title_en);
view::replace("[title_ar]",      	$title_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[old_video]",    	$old_video);
view::replace("[video_view_html]",    		$video_view_html);

view::replace("[html_courses]",		$html_courses);
view::replace("[html_lessons]",		$html_lessons);
view::replace("[html_old_image]",	$html_old_image);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[isactive]", 		$isactive);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
