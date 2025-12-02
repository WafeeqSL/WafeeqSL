<?php
require_once("../../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../../includes/' . $class . '.php' );
});
$obj_db 		= DB::getInstance();

$print_data 	= "";
$print_message 	= "success";

if(isset($_POST["token"])){
	$requested_token 	= $_POST["token"];
	if($requested_token == "REEMSHWKY"){
			
	$course_id	 	 	= isset( $_POST["course_id"] )          ? strip_tags( $_POST["course_id"] ) : "";
	$lesson_id	 	 	= isset( $_POST["question_lessons"] )   ? strip_tags( $_POST["question_lessons"] ) : null;
	$name_en		 	= isset( $_POST["question_title_en"] )  ? strip_tags( $_POST["question_title_en"] ) : "";
	$name_ar			= isset( $_POST["question_title_ar"] )  ? strip_tags( $_POST["question_title_ar"] ) : "";
    $video              = isset( $_POST["question_add_url"] )   ? strip_tags( $_POST["question_add_url"] ) : "";
    $duration           = isset( $_POST["duration"] )           ? strip_tags( $_POST["duration"] ) : "00:00";
    $is_active          = isset( $_POST["question_is_active"] ) ? strip_tags( $_POST["question_is_active"] ) : "1";
    
	if ($_FILES['question_add_file']['name'] == "") {
		$img_err 					= "Select File To upload!";
		$image           = "";
	} else {
		$path  =  upload::UploadImagePath( $_FILES['question_add_file'] , "../../uploads/questions/image/");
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
        	"title_en"      => $name_en,
        	"title_ar"      => $name_ar,
			"course_id"	   => $course_id,
			"image"		    => $image,
			"video"		   => $video,
			"is_active"    => $is_active,
	    ];

	    // Add lesson_id if provided (for lesson-specific questions)
	    if(!empty($lesson_id) && $lesson_id !== '') {
	        $params["lesson_id"] = $lesson_id;
	    }

		$result        = $obj_db->insert('questions', $params);
        if($result == true){
            $print_message = "success";        // token not match
        }else{
            $print_message = "fail";        
        }
       
		}else{
			$print_message = "ERR00000003";        // token not match
		}
	}else{
		$print_message = "ERR00000002";           // token error
	}

$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );