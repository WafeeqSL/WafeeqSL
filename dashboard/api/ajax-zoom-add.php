<?php

require_once("../../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../../includes/' . $class . '.php' );
});
$obj_db 		= DB::getInstance();

$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $zoom_id){
	foreach($arr as $row){
		if($course_id == $row->course_id && $zoom_id == $row->zoom_id) return true;
	}
	return false;
}

if(isset($_POST["token"])){
	$requested_token 	= $_POST["token"];
	if($requested_token == "REEMSHWKY"){
			
	$zoom_id	 	 	= isset( $_POST["zoom_add_id"] )       ? strip_tags( $_POST["zoom_add_id"] ) : "";
	$course_id	 	 	= isset( $_POST["course_lesson_id"] )       ? strip_tags( $_POST["course_lesson_id"] ) : "";
	$params = [
		"course_id"      => $course_id,
		"zoom_id"     	 => $zoom_id,
		"is_active"	  	 => "1",
	];
	$res_      			= $obj_db->get('course_zoom',"*",array('id',">",0));
	$course_list		= $res_->results();
	if( ! checkFound($course_list, $course_id , $zoom_id) ){
		$result     = $obj_db->insert('course_zoom', $params);
		if($result == true){
            $print_message = "success";        // token not match
        }else{
            $print_message = "fail";        
        }
	}else{
		$print_message = "success";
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