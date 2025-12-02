<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$results_arr	 = [];
			$course_id	 	 = isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "0";
			$res_        	= $db->get('zoom',"*",array('id',">",0));
			
			if($res_->count() > 0){
				$line 				 = $res_->last();
				/*
				$metting_name         = ($obj_lg->GETLANG() == "en") ? $row_metting->name_en : $row_metting->name_ar;
				$metting_id           =  $row_metting->metting_id;
				$metting_password     =  $row_metting->metting_password;
				$metting_id           = preg_replace('/\s+/', '', $metting_id);
				
				$url_meeting 		  = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB . "en/zoom-details?" : URL_HOST_WEB."ar/zoom-details?";
				$url_meeting_index    = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB."en/zoom" : URL_HOST_WEB."ar/zoom";
				*/

				$rowdata 		= array(
					'id' 		  		=> $line->id,
					'name_en'      		=> $line->name_en,
					'name_ar'			=> $line->name_ar,
					"metting_id"		=> $line->metting_id,
					"metting_password"	=> $line->metting_password,
					'is_active'			=> $line->is_active,
					'datecreated'		=> $line->datecreated,
					'dateupdated'		=> $line->dateupdated,
				);
					
				$results_arr	= $rowdata;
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
