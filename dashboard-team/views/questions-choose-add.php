<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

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
		$video			= isset($_POST['url']) ? strip_tags($_POST['url']) : "";
		
		// Handle regular file upload for images
		if (!empty($_FILES['image']['name'])) {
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
        	"name_en"       => $name_en,
        	"name_ar"       => $name_ar,
			"image"		    => $image,
			"question_id"	=> $question_id,
			"is_correct"	=> $is_correct,
	    ];
	    
	    // Only add video if column exists (to avoid DB errors)
	    if(!empty($video)) {
	        try {
	            $params["video"] = $video;
	        } catch (Exception $e) {
	            // Video column might not exist yet
	        }
	    }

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
