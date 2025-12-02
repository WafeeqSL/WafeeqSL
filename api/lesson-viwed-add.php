<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $lesson_id , $user_id){
	foreach($arr as $row){
		if($lesson_id == $row->lesson_id && $user_id == $row->user_id) return true;
	}
	return false;
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
		$lesson_id	 	 	= isset( $_POST["lesson_id"] ) ? strip_tags( $_POST["lesson_id"] ) : "";
		$user_id		 	= isset( $_POST["user_id"] )   ? strip_tags( $_POST["user_id"] ) : "";
			
		
			$row_user      		= $db->get('users',"*",array('id',"=",$user_id));
			if($row_user->count() > 0 ){

					$result_course      = $db->get('lesson_viwed',"*",array('id',">",0));
					$course_list		= $result_course->results();
					$params = [
						"lesson_id" 	=> $lesson_id,
						"user_id"		=> $user_id,
					];
					if( ! checkFound($course_list, $lesson_id , $user_id) ){
						$result 		= $db->insert('lesson_viwed',$params);
						if($result == true){
							$print_message 	  = ($result == true) ? "success" : "ERR00000010";
						}else{
							$print_message 	=  "ERR00000008";
						}
					}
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
