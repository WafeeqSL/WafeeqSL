<?php
require_once '../../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$res_c        = $db->get('users',	"*"	,array('id',">",0));
			$arr_u        = $res_c->results();

			$results_arr	 = [];
			$course_id	 	 = isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "0";
			$resultdata  	 = $db->get('user_course', 	"*" , 	array('course_id',"=",$course_id));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					$obj_user   	= returnvalue($arr_u , $line->user_id);
					if($obj_user != ""){
						$rowdata 		= array(
							'id' 		  	=> $line->id,
							'user_id'      	=> $line->user_id,
							'course_id'		=> $line->course_id,
							"obj_user"		=> $obj_user,
							'image'			=> $obj_user->image,
							'student_name'	=> $obj_user->name . " " .$obj_user->lastname,
							'email'			=> $obj_user->email,
							'mobile'		=> $obj_user->mobile,
							"status"		=> $line->status,
							'datecreated'	=> $line->datecreated,
							'dateupdated'	=> $line->dateupdated,
						);
						$results_arr[]	= $rowdata;
					}
					
			}
		}
			
			$print_data  = $results_arr;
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
