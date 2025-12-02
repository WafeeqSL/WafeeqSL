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
		$video			= isset($_POST['url']) ? strip_tags($_POST['url']) : strip_tags($_POST['old_video']);
		
		// Handle new file upload for images
		if (!empty($_FILES['image']['name'])){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/questions/image/");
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
	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"image"		   		=> $image,
			"question_id"		=> $question_id,
			"is_correct"	   		=> $is_correct,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];
	    
	    // Only add video if not empty (to avoid DB errors)
	    if(!empty($video)) {
	        try {
	            $params["video"] = $video;
	        } catch (Exception $e) {
	            // Video column might not exist yet
	        }
	    }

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
  $old_video		= isset($row->video) ? $row->video : "";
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

// Generate HTML for displaying current video
$html_old_video = "";
if(!empty($old_video)) {
    $html_old_video = '<div style="margin: 10px 0;">
        <p><strong>Current Video:</strong></p>
        <iframe src="https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$old_video.'/iframe" style="border: none; width: 200px; height: 113px;" allow="accelerometer; gyroscope; encrypted-media; picture-in-picture;" allowfullscreen="true"></iframe>
    </div>';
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
view::replace("[html_old_video]",	$html_old_video);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
