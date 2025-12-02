<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $user_id ,  $question_id , $choose_id){
	foreach($arr as $row){
		if( $course_id   == $row->course_id 	&& $user_id 	== $row->user_id && 
			$question_id == $row->question_id	//&& $choose_id	== $row->choose_id
		  ) return $row->id;
	}
	return "";
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$course_id	 	 	= isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "";
			$question_id	 	= isset( $_POST["question_id"] ) ? strip_tags( $_POST["question_id"] ) : "";
			$choose_id	 	 	= isset( $_POST["choose_id"] ) ? strip_tags( $_POST["choose_id"] ) : "";
			$user_id		 	= isset( $_POST["user_id"] )   ? strip_tags( $_POST["user_id"] ) : "";
			$row_user      		= $db->get('users',"*",array('id',"=",$user_id));
			if($row_user->count() > 0 ){

			$res_question       = $db->get('user_questions',"*",array('id',">",0));
			$answer_question_list		= $res_question->results();
			$params = [
				"course_id" 	=> $course_id,
				"user_id"		=> $user_id,
				"question_id"	=> $question_id,
				"choose_id"		=> $choose_id,
			];

			$found_id = checkFound($answer_question_list, $course_id , $user_id , $question_id , $choose_id);
			if( $found_id  == ""){
				$result 		= $db->insert('user_questions',$params);
				$print_message 	= ($result == true) ? "success" : "ERR00000008";
			}else{
				$result 		= $db->update('user_questions'  , array("id" => $found_id ) ,$params);
				$print_message 	= ($result == true) ? "success" : "ERR00000008";
			}
		} else{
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
