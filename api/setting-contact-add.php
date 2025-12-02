<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$userid		 			 = $_POST["userid"];
			$name		 			 = $_POST["name"];
			$phone		 			 = $_POST["phone"];
			$email		 			 = $_POST["email"];
			$subject				 = $_POST['subject'];
			$message		 		 = $_POST["message"];
			$isread			 		 = "0";

			// Insert Rating User
			$params = [
				"user_id" 				=> $userid,
				"name"			=> $name,
				"phone"			=> $phone,
				"email"			=> $email,
				"subject"				=> $subject,
				"message"				=> $message,
				"isread"				=> $isread,
			];

			$result = $db->insert('contactus',$params);
			$print_message = ($result == true ? "success" : "ERR00000008");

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
