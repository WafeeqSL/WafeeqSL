<?php
class upload{


	private $validextensions_images;
	private $targetPath;

	// This function using to generate new name using in file upload
	public static function getUniqueName($length)
	{
		$code = md5(uniqid(rand(), true));
		if ($length != "") return substr($code, 0, $length);
		else return $code;
	}

	public static function get_extension_images(){
		return array("jpeg", "jpg", "png", "svg");
	}

	public static function get_extension_file(){
		return array("pdf", "doc", "docx");
	}

	public static function get_extension_vedio(){
		return array("mp4");
	}

	public function __construct($targetPath){
		$this->targetPath = $targetPath;
		$this->validextensions_images = Upload::get_extension_images();
	}

	public function UploadImage($thumbnail){

		mkdir($targetPath, 0777);

		$temporary 		 = explode(".", $thumbnail["name"]);
		$file_extension  = end($temporary);
		if ((($thumbnail["type"] == "image/png") 
				|| ($thumbnail["type"] == "image/jpg") || ($thumbnail["type"] == "image/jpeg") 
				|| ($thumbnail["type"] == "image/svg+xml")
		) && ($thumbnail["size"] < 20000000)
			 && in_array($file_extension, $this->validextensions_images)) {
			if ($thumbnail["error"] > 0) {
				return "error002";			// Error Of Size image
			} else {
				$filename	=$thumbnail['name'];
				$newfilename= Upload::getUniqueName(10).".".$file_extension;
				$sourcePath = $thumbnail['tmp_name'];   					// Storing source path of the file in a variable
				$targetPathWithName = $this->targetPath . $newfilename; 	// Target path where file is to be stored

				if( move_uploaded_file($sourcePath, $targetPathWithName) ) 		// Moving Uploaded file
				{
					return $targetPathWithName;
				}else{
					echo "Fail Uploading File";
					return "";
				}

			}
		} else {
			return "error001";
		}

	}

	public function UploadFile($thumbnail , $path){
		//mkdir($path, 0777);

		$temporary 		 	 = explode(".", strtolower( $thumbnail["name"]) );
		$file_extension  = end($temporary);
		$re_file_ex = in_array( $file_extension, upload::get_extension_file() );

		if ( ($thumbnail["size"] < 20000000) &&  $re_file_ex ) {
			if ($thumbnail["error"] > 0) {
				return "error002";			// Error Of Size image
			} else {
				$filename	=$thumbnail['name'];
				$newfilename= Upload::getUniqueName(10).".".$file_extension;
				$sourcePath = $thumbnail['tmp_name'];   					// Storing source path of the file in a variable
				$targetPathWithName = $path . $newfilename; 	// Target path where file is to be stored

				if( move_uploaded_file($sourcePath, $targetPathWithName) ) 		// Moving Uploaded file
				{
					return $targetPathWithName;
				}else{
					echo "Fail Uploading File";
					return "";
				}

			}
		} else {
			return "error001";
		}

	}

	public static function UploadVedioPath($thumbnail , $path){
		$temporary 		 = explode(".", $thumbnail["name"]);
		$file_extension  = end($temporary);
		if ((($thumbnail["type"] == "video/webm" ) || ($thumbnail["type"] == "video/mp4") || ($thumbnail["type"] == "video/ogv" )
		) && ($thumbnail["size"] < 2000000000000000) //Approx. 100kb files can be uploaded. for validation
			 && in_array($file_extension, array("webm", "mp4", "ogv") )) {
			if ($thumbnail["error"] > 0) {
				return "error002";			// Error Of Size image
			} else {
				$filename	= $thumbnail['name'];
				$newfilename= upload::getUniqueName(10).".".$file_extension;
				$targetPathWithName = $path . $newfilename; 	// Target path where file is to be stored

				if( move_uploaded_file($thumbnail['tmp_name'], $targetPathWithName) ) 		// Moving Uploaded file
				{
					return $targetPathWithName;
				}else{
					echo "Fail Uploading File";
					return "";
				}
			}
		} else {
			return "error001";
		}
	}

	public static function UploadImagePath($thumbnail , $path){
		$temporary 		 = explode(".", $thumbnail["name"]);
		$file_extension  = end($temporary);
		if ((($thumbnail["type"] == "image/png") 
			|| ($thumbnail["type"] == "image/jpg") 
			|| ($thumbnail["type"] == "image/jpeg")
			|| ($thumbnail["type"] == "image/svg+xml")
			|| ($thumbnail["type"] == "image/gif")
		) && ($thumbnail["size"] < 50000000) //Approx. 100kb files can be uploaded. for validation
			 && in_array($file_extension, array("jpeg", "jpg", "png" , "svg" , "gif") )) {
			if ($thumbnail["error"] > 0) {
				return "error002";			// Error Of Size image
			} else {
				$filename	= $thumbnail['name'];
				$newfilename= upload::getUniqueName(10).".".$file_extension;
				$targetPathWithName = $path . $newfilename; 	// Target path where file is to be stored

				if( move_uploaded_file($thumbnail['tmp_name'], $targetPathWithName) ) 		// Moving Uploaded file
				{
					return $targetPathWithName;
				}else{
					echo "Fail Uploading File";
					return "";
				}
			}
		} else {
			return "error001";
		}
	}
}

?>
