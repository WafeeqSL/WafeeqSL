<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$certification  = strip_tags($_POST['certification']);
		$skills     	= strip_tags($_POST['skills']);
		
		$brief_ar		= strip_tags($_POST['brief_ar']);
		$brief_en		= strip_tags($_POST['brief_en']);
		$mobile			= strip_tags($_POST['mobile']);
		$email			= strip_tags($_POST['email']);
		$facebook		= strip_tags($_POST['facebook']);
		$twitter		= strip_tags($_POST['twitter']);
		$whatsapp		= strip_tags($_POST['whatsapp']);
		$instagram		= strip_tags($_POST['instagram']);
		$job_en			= strip_tags($_POST['job_en']);
		$job_ar			= strip_tags($_POST['job_ar']);
		$password		= strip_tags($_POST['password']);
		$confirm_password = strip_tags($_POST['confirm_password']);
		$image      	= "";
		
		// Password validation
		if(empty($password)) {
			$msg = '<label class="alert alert-danger">Password is required</label>';
		} elseif(strlen($password) < 6) {
			$msg = '<label class="alert alert-danger">Password must be at least 6 characters</label>';
		} elseif($password !== $confirm_password) {
			$msg = '<label class="alert alert-danger">Password and confirm password do not match</label>';
		} else {
			$password_hashed = md5($password);
		}

		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/teams/");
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

		// Only proceed if password validation passed and image upload succeeded
		if(isset($password_hashed) && $img_err == "") {
			$params = [
				"name_en"       => $name_en,
				"name_ar"       => $name_ar,
				"brief_ar"      => $brief_ar,
				"brief_en"      => $brief_en,
				"certification"	=> $certification,
				"skills"		=> $skills,
				"mobile"      	=> $mobile,
				"email"      	=> $email,
				"facebook"      => $facebook,
				"twitter"       => $twitter,
				"whatsapp"      => $whatsapp,
				"instagram"     => $instagram,
				"job_en"		=> $job_en,
				"job_ar"		=> $job_ar,
				"password"      => $password_hashed,  // Add hashed password
				"image"		    => $image,
				"is_active"     => "1",  // Set instructor as active by default
			];

			$result     	= $obj_db->insert('teams', $params);
			$msg  	    	= ($result == true) ? '<label class="alert alert-success">Instructor created successfully with login credentials!</label>' : '<label class="alert alert-danger">Failed to create instructor. Please try again.</label>';
			$msg_loading  	= ($result == true) ? '<label class="alert alert-success">Instructor created successfully!</label>': '<label class="alert alert-danger">Creation failed!</label>';
			
			if($result == true){
				// Clear form after successful creation
				$name_ar = "";
				$name_en = "";
				$brief_ar = "";
				$brief_en = "";
				$certification = "";
				$skills = "";
				$mobile = "";
				$email = "";
				$facebook = "";
				$twitter = "";
				$whatsapp = "";
				$instagram = "";
				$job_en = "";
				$job_ar = "";
				$password = "";
				$confirm_password = "";
			}
		} else {
			// If password validation failed or image error, don't proceed
			if($img_err != "" && !isset($password_hashed)) {
				$msg = '<label class="alert alert-danger">Please fix password and image errors</label>';
			}
		}
	}
}
view::replace("[required_class]",     '<span class="required_span"> * </span>');
view::replace("[name_en]",     $name_en);
view::replace("[name_ar]",     $name_ar);
view::replace("[brief_ar]",    isset($brief_ar) ? $brief_ar : "");
view::replace("[brief_en]",    isset($brief_en) ? $brief_en : "");
view::replace("[certification]", isset($certification) ? $certification : "");
view::replace("[skills]",      isset($skills) ? $skills : "");
view::replace("[mobile]",      isset($mobile) ? $mobile : "");
view::replace("[email]",       isset($email) ? $email : "");
view::replace("[facebook]",    isset($facebook) ? $facebook : "");
view::replace("[twitter]",     isset($twitter) ? $twitter : "");
view::replace("[whatsapp]",    isset($whatsapp) ? $whatsapp : "");
view::replace("[instagram]",   isset($instagram) ? $instagram : "");
view::replace("[job_en]",      isset($job_en) ? $job_en : "");
view::replace("[job_ar]",      isset($job_ar) ? $job_ar : "");
view::replace("[password]",    isset($password) ? $password : "");
view::replace("[confirm_password]", isset($confirm_password) ? $confirm_password : "");
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[pagename]",    $pagename);
view::display();
?>
