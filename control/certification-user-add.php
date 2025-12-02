<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $user_id ){
	foreach($arr as $row){
		if( $course_id   == $row->course_id 	&& $user_id 	== $row->user_id ) 
		return $row->id;
	}
	return "";
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$course_id	 	 	= isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "";
			$user_id		 	= isset( $_POST["user_id"] )   ? strip_tags( $_POST["user_id"] ) : "";
			$res_question       = $db->get('user_certification',"*",array('id',">",0));
			$answer_question_list		= $res_question->results();
			$params = [
				"course_id" 	=> $course_id,
				"user_id"		=> $user_id,
			];

			$found_id = checkFound($answer_question_list, $course_id , $user_id );
			if( $found_id  == ""){
				$result 		= $db->insert('user_certification',$params);
				$print_message 	= ($result == true) ? "success" : "ERR00000008";
			}else{
				$result 		= $db->update('user_certification'  , array("id" => $found_id ) ,$params);
				$print_message 	= ($result == true) ? "success" : "ERR00000008";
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
