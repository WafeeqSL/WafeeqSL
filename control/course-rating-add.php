<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $user_id){
	foreach($arr as $row){
		if($course_id == $row->course_id && $user_id == $row->user_id) return true;
	}
	return false;
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$course_id	 	 	= isset( $_POST["course_rating_id"] ) ? strip_tags( $_POST["course_rating_id"] ) : "";
			$user_id		 	= isset( $_POST["user_rating_id"] )   ? strip_tags( $_POST["user_rating_id"] ) : "";
			$rating		 		= isset( $_POST["rating"] )    ? strip_tags( $_POST["rating"] ) : "";
			$comment		 	= isset( $_POST["comment"] )   ? strip_tags( $_POST["comment"] ) : "";
			$row_user      		= $db->get('users',"*",array('id',"=",$user_id));
			if($row_user->count() > 0 ){
			
			$result_course      = $db->get('course_rating',"*",array('id',">",0));
			$course_list		= $result_course->results();
			$params = [
				"course_id" 	=> $course_id,
				"user_id"		=> $user_id,
				"rating"		=> $rating,
				"comment"		=> $comment,
			];
			if( ! checkFound($course_list, $course_id , $user_id)){
				$result 		= $db->insert('course_rating',$params);
				$print_message 	= ($result == true) ? "success" : "ERR00000008";
			}
			
		}else{
			$print_message = "ERR00000004";     // not found user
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
