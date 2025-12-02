<?php
/*
require_once("../../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../../includes/' . $class . '.php' );
});
$obj_db 		= DB::getInstance();


if (!$_FILES["uploadingfile_video_en"]["tmp_name"]) {//No file chosen
    echo "ERROR: Please browse for a file before clicking the upload button.";
    exit();
} else {
    $extension = pathinfo($_FILES['uploadingfile_video_en']['name'], PATHINFO_EXTENSION);
    if ((($_FILES["uploadingfile_video_en"]["type"] == "video/mp4")) && $extension == 'mp4') {
        
		$request_id   = strip_tags($_POST['id']);
		$key     	  = strip_tags($_POST['key']);
		$file_path    = strip_tags($_POST['old_video_en']);
		//$image_ar    = strip_tags ( $_POST['old_image_ar']);

        $folderPath = "../uploads/tooltips/";
        $original_file_name = $_FILES["uploadingfile_video_en"]["name"];
        $size_raw = $_FILES["uploadingfile_video_en"]["size"];
        $size_as_mb = number_format(($size_raw / 1048576), 2);
        
        if (move_uploaded_file($_FILES["uploadingfile_video_en"]["tmp_name"], "$folderPath" . $key."-en.mp4" . "")) {
            
			$file_path = str_replace("../","", $folderPath.$key."-en.mp4");

            $params = [
                "image_en"		 => $file_path,
                "dateupdated"    => date("Y-m-d h:i:s"),
            ];

			$result  = $obj_db->update('sign_language', array("id" => $request_id ) ,$params);
            echo "$original_file_name <span class='en'>upload is complete</span><span class='ar'>تم الرفع بنجاح</span>";
        }
    } else {
        echo "File is not a MP4";
        exit;
    }
}
*/ 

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
			
	$course_id	 	 	= isset( $_POST["course_lesson_id"] )       ? strip_tags( $_POST["course_lesson_id"] ) : "";
	$name_en		 	= isset( $_POST["lesson_add_name_en"] )     ? strip_tags( $_POST["lesson_add_name_en"] ) : "";
	$name_ar			= isset( $_POST["lesson_add_name_ar"] )    ? strip_tags( $_POST["lesson_add_name_ar"] ) : "0";
    $video              = isset( $_POST["lesson_add_url"] )         ? strip_tags( $_POST["lesson_add_url"] ) : "0";
    $duration        	= isset( $_POST["lesson_add_duration"] )    ? strip_tags( $_POST["lesson_add_duration"] ) : "0";

    
	$arr_files = [];
		if(isset($_FILES['lesson_add_file']) && !empty($_FILES['lesson_add_file']['tmp_name'])){
			$uploaddir = '../../uploads/lessons/';
			// Create directory if it doesn't exist
			if (!file_exists($uploaddir)) {
				mkdir($uploaddir, 0755, true);
			}



			// Handle both single and multiple file uploads
			if(is_array($_FILES['lesson_add_file']['name'])){
				// Multiple files
				foreach($_FILES['lesson_add_file']['name'] as $key => $val ){
					if($_FILES['lesson_add_file']['tmp_name'][$key] != ""){
						$fileimage  = basename($_FILES['lesson_add_file']['name'][$key]);
						$uploadfile = $uploaddir . $fileimage;
						if (move_uploaded_file($_FILES['lesson_add_file']['tmp_name'][$key], $uploadfile)) {
							$arr_files[] = "uploads/lessons/".$fileimage;
						}
					}
				}
			} else {
				// Single file
				if($_FILES['lesson_add_file']['tmp_name'] != ""){
					$fileimage  = basename($_FILES['lesson_add_file']['name']);
					$uploadfile = $uploaddir . $fileimage;
					if (move_uploaded_file($_FILES['lesson_add_file']['tmp_name'], $uploadfile)) {
						$arr_files[] = "uploads/lessons/".$fileimage;
					}
				}
			}
		}
		$arr_files = ( count($arr_files) > 0) ? json_encode($arr_files , true) : "";
        $params = [
        	"name_en"      => $name_en,
        	"name_ar"      => $name_ar,
			"course_id"	   => $course_id,
			"duration"	   => $duration,
			"files"		   => $arr_files,
			"video"		   => $video,
			"is_active"    => "1",
			"is_agree"     => "0",
			"datecreated"  => date("Y-m-d H:i:s"),
	    ];

		$result        = $obj_db->insert('lessons', $params);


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