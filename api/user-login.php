<?php
require_once '../init.php';

$db = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

if($_POST["token"]){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$username	= strtolower($_POST["username"]);
			$password	= md5( strip_tags( $_POST["password"] )); 

			// Checked Username
			if($print_data == ""){
				$userdata = $db->get('users',"*",array('email',"=",$username));
				if($userdata->count() && (strlen($username) > 1) ){
					$row  			   = $userdata->first();
					if($row->password == $password){
						$print_data    = Users::getUser($row);
					}else{
						$print_message = "ERR00000005";    // Password not invalid
					}
				}else{
					$print_message = "ERR00000006";
				}
			}

			// Checked Email
			if($print_data == ""){
				$userdata = $db->get('users',"*",array('mobile',"=",$username));
				if($userdata->count() && (strlen($username) > 1) ){
					$row  			= $userdata->first();
					if($row->password == $password){
						$print_data    = Users::getUser($row);
					}else{
						$print_message = "ERR00000005";    // Password not invalid
					}
				}else{
					$print_message = "ERR00000006";
				}
			}
			/*
			// Checked Phone
			if($print_data == ""){
				$userdata = $db->get('users',"*",array('phone',"=",$username));
				if($userdata->count() && (strlen($username) > 1) ){
					$row  			  = $userdata->first();
					if($row->password == $password){
						$print_data   = getUser($row);
					}else{
						$print_message = "ERR00000005";    // Password not invalid
					}
				}else{
					$print_message = "ERR00000006";
				}
			}

			
			if($print_data == ""){
				$print_message = "ERR00000004";       // Account Not Valid
			}
			*/

		}else{
			$print_message = "ERR00000003";           // token not match
		}
}else{
	$print_message = "ERR00000002";                  // token error
}

$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
