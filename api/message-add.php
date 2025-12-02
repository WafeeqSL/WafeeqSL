<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

function faTOen($string) {
    return strtr($string, array('۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4', '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9', '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4', '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9'));
}

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$admin_id		 = isset( $_POST["admin_id"] ) ? $_POST["admin_id"] : "0";
			$name	     	 = $_POST["name"];
			$subject	 	 = isset( $_POST["subject"] ) ?  strip_tags( $_POST["subject"] ) : "";
			$message		 = isset( $_POST["message"] ) ?  strip_tags( $_POST["message"] ) : "";
			$user_id		 = isset( $_POST["user_id"] ) ?  strip_tags( $_POST["user_id"] ) : "0";
			$ipaddress		 = $_SERVER['REMOTE_ADDR'];

			$params = [
				"name" 			=> $name,
				"subject"		=> $subject,
				"message" 		=> $message,
				"ipaddress"		=> $ipaddress,
			];
			
			$result = $db->insert('contact_us',$params);
			$print_message = ($result == true) ? "success" : "ERR00000008";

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
