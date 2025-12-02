<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name 		= "";	$mobile 	= "";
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
		$name     	 = strip_tags($_POST['name']);
		$mobile      = strip_tags($_POST['mobile']);
		$email	 	 = strip_tags($_POST['email'] ) ;
		$address	 = strip_tags($_POST['address'] ) ;
		$password	 =  ( !isset (  $_POST['password'] ) ) ? strip_tags($_POST['password'] ) : strip_tags($_POST['old_password'] );
		$lang	 	 = strip_tags($_POST['lang'] ) ;
		$facebook	 = strip_tags($_POST['facebook'] ) ;
		$twitter	 = strip_tags($_POST['twitter'] ) ;
		$instagram	 = strip_tags($_POST['instagram'] ) ;
		$image       = strip_tags($_POST['old_image']);
		$codeactivation       = strip_tags($_POST['codeactivation']);
		//
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
		
		if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/users/");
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
        	"name"      		=> $name,
        	"mobile"      		=> $mobile,
        	"email"      		=> $email,
        	"address"      		=> $address,
        	"password"      	=> $password,
			"image"		   		=> $image,
			"is_active"	   		=> $is_active,
			"facebook"			=> $facebook,
			"twitter"			=> $twitter,
			"instagram"			=> $instagram,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('users', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('users-edit-29') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('users-edit-30') . "</label>";

	}
}


$row    = $obj_db->get('users',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          = $row->first();
  $name      	= $row->name;
  $mobile      	= $row->mobile;
  $email   		= $row->email;
  $address   		= $row->address;
  $password   		= $row->password;
  $old_password	 	= $row->password;
  $codeactivation   = $row->codeactivation;
  $ip   		= $row->ip;
  $lang   		= $row->lang;
  $facebook   	= $row->facebook;
  $twitter   	= $row->twitter;
  $instagram   	= $row->instagram;
  $isactive		= $row->is_active;

  $image        = "img/no-image.svg";
  if (strpos($line->image, "http") !== false || strpos($line->image, "https") !== false){
    $image        = $line->image;
  }
  else if (strpos($line->image, "@gmailod.com") !== false || 
          strpos($line->image, "@twitch.work") !== false ||
       ($line->image == $line->email)
  ){
    $image        = "img/no-image.svg";
  }
  else{
    $image        ='../'.$line->image;
  }
}

$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",   	$request_id);
view::replace("[name]",      		$name);
view::replace("[mobile]",      		$mobile);
view::replace("[email]",      		$email);
view::replace("[address]",      	$address);
view::replace("[password]",      	$password);
view::replace("[old_password]",    	$old_password);
view::replace("[ip]",    			$ip);
view::replace("[facebook]",    		$facebook);
view::replace("[twitter]",    		$twitter);
view::replace("[instagram]",    	$instagram);
view::replace("[lang]",    			$lang);
view::replace("[codeactivation]",	$codeactivation);
view::replace("[old_image]", 		$old_image);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
