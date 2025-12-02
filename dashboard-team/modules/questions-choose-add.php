<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";
$video_err  = "";

$params 		= explode("/" , $_GET["url"]);
$question_id 	= $params[count($params) - 1];
$team_id		= $obj_user->id;

// Verify that this question belongs to the instructor's team
$question_check = $obj_db->query("
    SELECT q.id 
    FROM questions q 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE q.id = ? AND c.team_id = ?
", array($question_id, $team_id));

if($question_check->count() == 0) {
    // Redirect if trying to access a question that doesn't belong to this team
    header("Location: " . $obj_lg->GETLANG() . "/questions");
    exit;
}

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$question_id    = strip_tags($_POST['questions']);
		$is_correct	 	= ( isset( $_POST['is_correct'] )) ? $_POST['is_correct'] : "0";
		$image      	= "";
		$video			= strip_tags($_POST['url']); // Get video URL from existing upload system

		// Handle regular file upload for images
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
        	"name_en"       => $name_en,
        	"name_ar"       => $name_ar,
			"image"		    => $image,
			"video"		    => $video, // Store the Cloudstream video ID
			"question_id"	=> $question_id,
			"is_correct"	=> $is_correct,
	    ];

		$result = false;
		try {
		    $result     	= $obj_db->insert('questions_choose', $params);
		    $msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-choose-add-14') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('questions-choose-add-15') ."</label>";
		} catch (Exception $e) {
		    $msg = '<label class="alert alert-danger">Error: ' . $e->getMessage() . '</label>';
		    $result = false;
		}
		
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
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
	$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
	$selected 		= ($question_id == $line->id) ? "selected='selected'" : "";
  	$html_questions  .= "<option value='".$line->id."' ".$selected."> $name </option>";
}


view::replace("[html_questions]",     	$html_questions);
view::replace("[name_en]",     			$name_en);
view::replace("[name_ar]",     			$name_ar);

view::replace("[question_id]",         			$question_id);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename."/".$question_id);
view::display();
?>
