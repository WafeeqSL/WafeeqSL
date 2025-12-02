<?php
require_once("../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../includes/' . $class . '.php' );
});
$obj_db 		= DB::getInstance();


if (!$_FILES["uploadingfile"]["tmp_name"]) {//No file chosen
    echo "ERROR: Please browse for a file before clicking the upload button.";
    exit();
} else {
    $extension = pathinfo($_FILES['uploadingfile']['name'], PATHINFO_EXTENSION);
    if ((($_FILES["uploadingfile"]["type"] == "video/mp4")) && $extension == 'mp4') {
        
		$request_id = $_POST["course_id"];
        //Directory to put file into
        $folderPath = "../uploads/courses/video/";
        
        //File name
        $original_file_name = $_FILES["uploadingfile"]["name"];
        
        $size_raw = $_FILES["uploadingfile"]["size"];//File size in bytes
        
        $size_as_mb = number_format(($size_raw / 1048576), 2);//Convert bytes to Megabytes
        
        if (move_uploaded_file($_FILES["uploadingfile"]["tmp_name"], "$folderPath" . $_FILES["uploadingfile"]["name"] . "")) {
            
			$file_path = str_replace("../","", $folderPath.$original_file_name);
			$params = ["video_intro"		=> $file_path];
			$result  = $obj_db->update('courses', array("id" => $request_id ) ,$params);
            //Move file
            echo "$original_file_name upload is complete";


        }
    } else {
        echo "File is not a MP4";
        exit;
    }
}