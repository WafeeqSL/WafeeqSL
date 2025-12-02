<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$results_arr	 = [];
			$resultdata  	 = $db->get('events', "*" , array('id',">",0));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					
					$res_courses    = $db->get('courses',"*",array('team_id',"=",$line->id ));
					$count_courses  = $res_courses->count();
					$rowdata 		= array(
						'id' 		  		=> $line->id,
						'name_en'      		=> $line->name_en,
						'name_ar'			=> $line->name_ar,
						"desc_en"			=> $line->desc_en,
						"desc_ar"			=> $line->desc_ar,
						'images'			=> json_decode ( $line->images , true ),
						'videos'			=> json_decode ( $line->videos , true ),
						'date'				=> $line->date,
						'address_en'		=> $line->address_en,
						'address_ar'		=> $line->address_ar,
						'status'			=> $line->status,
						'is_active'			=> $line->is_active,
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
