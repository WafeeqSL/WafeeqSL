<?php
require_once '../init.php';

$db = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

if($_POST["token"]){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$user_id			= $_POST["user_id"];
			$name				= $_POST["name"];
			$lastname			= $_POST["lastname"];
			$email				= $_POST["email"];
			$phone				= $_POST["phone"];
			$address			= $_POST["address"];
			//$aboutme			= $_POST["aboutme"];
			$facebook			= $_POST["facebook"];
			$twitter			= $_POST["twitter"];
			$instagram			= $_POST["instagram"];
			$whatsapp			= $_POST["whatsapp"];
			$country_id			= isset( $_POST["country_id"] ) ? $_POST["country_id"]  : "0";
			$city_id			= isset( $_POST["city_id"] ) ? $_POST["city_id"]  : "0";
			$ip					= $_SERVER['REMOTE_ADDR'];
			$imgprofile 		= "";
			
			$userdata = $db->get('users',"*",array('id',"=",$user_id));
			if($userdata->count() > 0 ){
				$row_user  	= $userdata->first();
				$imgprofile = $row_user->image;
				
				if(!empty($_FILES['appprofileimg']['tmp_name'] )){
				  $uploaddir = '../uploads/users/';
				  $fileimage  = basename($_FILES['appprofileimg']['name']);
				  $uploadfile = $uploaddir . $fileimage;
				  if (move_uploaded_file($_FILES['appprofileimg']['tmp_name'], $uploadfile)) {
					$imgprofile = "uploads/users/".$fileimage;
				  }
				}
				$params = [
					"name"         	=> $name,
					"mobile"         => $phone,
					"email"        	=> $email,
					"address"      	=> $address,
					"ip" 			=> $ip,
					"lastname"	=> $lastname,
					//"city_id"		=> $city_id,
					//"aboutme"		=> $aboutme,
					"image"   		=> $imgprofile,
					"facebook"		=> $facebook,
					"twitter"		=> $twitter,
					"whatsapp"		=> $whatsapp,
				];
				$result = $db->update('users',array('id' => $user_id),$params);
			
				if($result){
					$userdata 		= $db->get('users',"*",array('id',"=",$user_id));
					$row 			= $userdata->first();
					$print_data 	= Users::getUser($row);
					$print_message 	= "success";
				}else{
					$print_message = "ERR00000008";
				}


			}else{
				$print_message = "ERR00000013";       // Not Found User
			}
		}else{
			$print_message = "ERR00000003";        // token not match
		}
}else{
	$print_message = "ERR00000002";           // token error
}
//}
//else{
//$print_message =  "ERR00000001";// no data
//}
$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
