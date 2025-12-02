<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$results_arr	 = [];
			$resultdata  	 = $db->get('categories', "*" , array('id',">",0));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					$rowdata = array(
						'id' 		  		=> $line->id,
						"parent_id"			=> $line->parent_id,
						'name_en'      		=> $line->name_en,
						'name_ar'			=> $line->name_ar,
						'is_active'			=> $line->is_active,
						'show_home'			=> $line->show_home,
						'image'     		=> $line->image,
						"icon_app"			=> $line->icon_app,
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
