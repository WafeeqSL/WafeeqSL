<?php
require_once '../../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			

			$res_zoom     = $db->get('zoom',	"*"	,array('id',">",0));
			$arr_zoom     = $res_zoom->results();

			$results_arr	 = [];
			$course_id	 	 = isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "0";
			$resultdata  	 = $db->get('course_zoom', 	"*" , 	array('course_id',"=",$course_id));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					$obj_zoom   	= returnvalue($arr_zoom , $line->zoom_id);
					$rowdata 		= array(
						'id' 		  		=> $line->id,
						'course_id'      	=> $line->course_id,
						'zoom_id'			=> $line->zoom_id,
						"obj_zoom"			=> $obj_zoom,
						'is_active'			=> $line->is_active,
						'datecreated'		=> $line->datecreated,
						'dateupdated'		=> $line->dateupdated,
					);
					
					$results_arr[]	= $rowdata;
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
