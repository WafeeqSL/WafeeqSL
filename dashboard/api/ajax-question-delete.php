<?php
require_once '../../init.php';

$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$results_arr	 = [];
			$question_del_id	= isset( $_POST["question_del_id"] ) ? strip_tags( $_POST["question_del_id"] ) : "0";

			$result_del = $db->delete("questions",array('id','=',$question_del_id));
			if($result_del == true){
				$print_message = "success";      
			}else{
				$print_message = "fail";        
			}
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
