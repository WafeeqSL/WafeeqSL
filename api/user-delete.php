<?php
require_once '../init.php';

$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){		
			$user_id	    = $_POST['user_id'] ;
			$result 		= $db->delete("users",array('id','=',$user_id));
			$print_message 	= ($result == true) ? "success" : "ERR00000008";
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

?>
