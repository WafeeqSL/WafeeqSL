<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$results_arr	 = [];
			$resultdata  	 = $db->get('teams', "*" , array('id',">",0));
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					
					$res_courses    = $db->query("SELECT * FROM courses WHERE team_id = ? AND is_active = 1", array($line->id));
					$count_courses  = $res_courses->count();
					$rowdata 		= array(
						'id' 		  		=> $line->id,
						'name_en'      		=> $line->name_en,
						'name_ar'			=> $line->name_ar,
						"brief_en"			=> $line->brief_en,
						"brief_ar"			=> $line->brief_ar,
						'job_en'			=> $line->job_en,
						'job_ar'			=> $line->job_ar,
						'certification'		=> $line->certification,
						'skills'			=> $line->skills,
						'categories'		=> $line->categories,
						'image'				=> $line->image,
						'mobile'			=> $line->mobile,
						'address'			=> $line->address,
						'email'				=> $line->email,
						'facebook'			=> $line->facebook,
						'twitter'			=> $line->twitter,
						'whatsapp'     		=> $line->whatsapp,
						'instagram'     	=> $line->instagram,
						'youtube'     		=> $line->youtube,
						'is_active'     	=> $line->is_active,
						'lastlogin'     	=> $line->lastlogin,
						'count_courses'		=> $count_courses,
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
