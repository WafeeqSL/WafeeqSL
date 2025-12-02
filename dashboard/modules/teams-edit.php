<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id  = strip_tags($_POST['id']);
		$name_en     = strip_tags($_POST['name_en']);
		$name_ar     = strip_tags($_POST['name_ar']);
		$certification     	= strip_tags($_POST['certification']);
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
		$new_password	= strip_tags($_POST['new_password']);
		$confirm_password = strip_tags($_POST['confirm_password']);
		
		$image       = strip_tags($_POST['old_image']);
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
		// Password update logic (optional - only if new password provided)
		$password_update = "";
		if(!empty($new_password)) {
			if(strlen($new_password) < 6) {
				$msg = '<label class="alert alert-danger">Password must be at least 6 characters</label>';
			} elseif($new_password !== $confirm_password) {
				$msg = '<label class="alert alert-danger">Password and confirm password do not match</label>';
			} else {
				$password_update = md5($new_password);
			}
		}
		
		
		if (! ($_FILES['image']['name'] == "")){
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
		// Only proceed if no password errors
		if(empty($new_password) || !empty($password_update)) {
			$params = [
				"name_en"      		=> $name_en,
				"name_ar"      		=> $name_ar,
				"image"		   		=> $image,
				"brief_ar"      	=> $brief_ar,
				"brief_en"      	=> $brief_en,
				"certification"		=> $certification,
				"skills"			=> $skills,
				"mobile"      		=> $mobile,
				"email"      		=> $email,
				"facebook"      	=> $facebook,
				"twitter"       	=> $twitter,
				"whatsapp"      	=> $whatsapp,
				"instagram"     	=> $instagram,
				"job_en"			=> $job_en,
				"job_ar"			=> $job_ar,
				"is_active"	   		=> $is_active,
				"dateupdated"		=> date("Y-m-d h:i:s"),
			];
			
			// Add password to update if provided
			if(!empty($password_update)) {
				$params["password"] = $password_update;
			}

			$result  = $obj_db->update('teams', array("id" => $request_id ) ,$params);
			if(!empty($password_update)) {
				$msg  = ($result == true) ? '<label class="alert alert-success">Instructor updated successfully and password changed!</label>' : '<label class="alert alert-danger">Failed to update instructor</label>';
			} else {
				$msg  = ($result == true) ? '<label class="alert alert-success">Instructor updated successfully!</label>' : '<label class="alert alert-danger">Failed to update instructor</label>';
			}
		}
	}
}


$row    = $obj_db->get('teams',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $brief_ar      	= $row->brief_ar;
  $brief_en      	= $row->brief_en;
  $certification    = $row->certification;
  $skills      		= $row->skills;
  $mobile      		= $row->mobile;
  $email      		= $row->email;
  $facebook      	= $row->facebook;
  $twitter      	= $row->twitter;
  $whatsapp      	= $row->whatsapp;
  $instagram      	= $row->instagram;
  $old_image    	= $row->image;
  $job_ar			= $row->job_ar;
  $job_en			= $row->job_en;
  $isactive			= $row->is_active;
}


$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",   $request_id);
view::replace("[name_en]",      $name_en);
view::replace("[name_ar]",      $name_ar);
view::replace("[brief_ar]",      $brief_ar);
view::replace("[brief_en]",      $brief_en);
view::replace("[certification]",      $certification);
view::replace("[skills]",      	 $skills);
view::replace("[mobile]",      	 $mobile);
view::replace("[email]",      	 $email);
view::replace("[facebook]",      $facebook);
view::replace("[twitter]",       $twitter);
view::replace("[whatsapp]",      $whatsapp);
view::replace("[instagram]",     $instagram);
view::replace("[job_ar]" , 	     $job_ar);
view::replace("[job_en]" , 	     $job_en);
view::replace("[old_image]",     $old_image);

view::replace("[html_is_car]",		$html_is_car);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
