<?php
require_once("../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../includes/' . $class . '.php' );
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