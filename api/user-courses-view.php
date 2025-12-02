<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$user_id		 = strtolower($_POST["user_id"]);
			$re_user_course  = $db->get('user_course', "*" , array('user_id',"=",$user_id));
			
			if($re_user_course->count() > 0){
				$results_arr	 = [];
				foreach($re_user_course->results() as $line){
					$re_course  	 = $db->get('courses', "*" , array('id',"=",$line->course_id));
					$obj_course 	= $re_course->first();
					

					$rowdata 	= array(
						'id' 		  		=> $line->id,
						'obj_course'      	=> $obj_course,
						'user_id'			=> $line->user_id,
						"course_id"			=> $line->course_id,
						"status"			=> $line->status,
						'datecreated'		=> $line->datecreated,
						'dateupdated'		=> $line->dateupdated,
					);
					
					$results_arr[]	= $rowdata;
				}
			}
		
			
			$print_data  = array_reverse( $results_arr );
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
//echo "<pre />";
//print_r($array_print);
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
