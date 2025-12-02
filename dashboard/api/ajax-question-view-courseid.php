<?php
require_once '../../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			

			$results_arr	 = [];
			$course_id	 	 = isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "0";
			$resultdata  	 = $db->get('questions', 	"*" , 	array('course_id',"=",$course_id));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){

					$rowdata 		= array(
						'id' 		  		=> $line->id,
						'title_en'      	=> $line->title_en,
						'title_ar'			=> $line->title_ar,
						"course_id"			=> $line->course_id,
						"video"				=> $line->video,
						'image'				=> $line->image,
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
