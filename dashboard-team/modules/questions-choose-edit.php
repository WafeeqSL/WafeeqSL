<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";	$old_is_correct	 = "0";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$team_id		= $obj_user->id;

// Verify that this question choice belongs to the instructor's team
$choice_check = $obj_db->query("
    SELECT qc.id 
    FROM questions_choose qc 
    INNER JOIN questions q ON qc.question_id = q.id 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE qc.id = ? AND c.team_id = ?
", array($request_id, $team_id));

if($choice_check->count() == 0) {
    // Redirect if trying to access a choice that doesn't belong to this team
    header("Location: " . $obj_lg->GETLANG() . "/questions");
    exit;
}
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en    	= strip_tags($_POST['name_en']);
		$name_ar    	= strip_tags($_POST['name_ar']);
		$question_id 	= strip_tags($_POST['questions']);
		$is_correct	 	= ( isset( $_POST['is_correct'] )) ? $_POST['is_correct'] : "0";
		$image       	= strip_tags($_POST['old_image']);
		$video			= strip_tags($_POST['url']); // Get video URL from existing upload system
		$old_video_id	= strip_tags($_POST['old_video']); // Keep existing video if no new upload
		
		// Handle new file upload for images
		if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK && !empty($_FILES['image']['name'])) {
			// Simple custom upload validation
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
	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"image"		   		=> $image,
			"video"		   		=> !empty($video) ? $video : $old_video_id, // Use new video or keep old one
			"question_id"		=> $question_id,
			"is_correct"	   		=> $is_correct,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result = false;
		try {
		    $result  = $obj_db->update('questions_choose', array("id" => $request_id ) ,$params);
		    $msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-edit-14') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('questions-edit-15') . "</label>";
		} catch (Exception $e) {
		    $msg = '<label class="alert alert-danger">Error: ' . $e->getMessage() . '</label>';
		    $result = false;
		}

	}
}


$row    = $obj_db->get('questions_choose',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $question_id	 	= $row->question_id;
  $old_image    	= $row->image;
  $old_video		= $row->video; // Get existing video ID
  $is_correct		= $row->is_correct;
  $old_is_correct	= $row->is_correct;
}

$html_questions 	 = "";
// Get only questions that belong to this team
$res_questions 	 = $obj_db->query("
    SELECT q.* 
    FROM questions q 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE c.team_id = ? AND q.is_active = '1'
", array($team_id));
foreach( $res_questions->results() as $line){
	$name	  		  =  ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
	$selected 		  = ($question_id == $line->id) ? "selected='selected'" : "";
	$html_questions  .= "<option value='".$line->id."' ".$selected."> $name </option>";
}

$html_is_active  = "";
$txt_correct = ($obj_lg->GETLANG() == "en") ? "Correct Answer" : "اجابه صحيحه";
$txt_wrong = ($obj_lg->GETLANG() == "en") ? "Wrong Answer" : "اجابه خطأ";
$unselected 	 = ( $is_correct == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>" . $txt_correct . "</option>";
$html_is_active .= "<option value='0' ".$unselected.">" . $txt_wrong . "</option>";

// Generate HTML for displaying current image
$html_old_image = "";
if(!empty($old_image)) {
    $img_src = "../" . $old_image;
    $html_old_image = '<div style="margin: 10px 0;">
        <p><strong>Current Image:</strong></p>
        <img src="'.$img_src.'" style="max-width: 200px; max-height: 150px; border: 1px solid #ddd; padding: 5px;" />
    </div>';
}

// Generate video preview HTML (same pattern as lessons)
if(isset($old_video) && !empty($old_video)){
    $video_view_html = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$old_video."/iframe' style='border: none' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
}else{
    $video_view_html = '';
}

view::replace("[request_id]",   	$request_id);
view::replace("[name_en]",      	$name_en);
view::replace("[name_ar]",      	$name_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[old_video]",    	$old_video);
view::replace("[old_is_correct]",   $is_correct);

view::replace("[html_questions]",		$html_questions);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[html_old_image]",	$html_old_image);
view::replace("[video_view_html]",	$video_view_html);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
