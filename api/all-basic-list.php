<?php
require_once '../init.php';
$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";


if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$arr_faqs 					= [];		$arr_images 				= [];
			$arr_setting				= [];		//$arr_provider 				= [];
			//$arr_offers				= [];		
			//$arr_countries 			= [];
			$arr_categories 			= [];
			$result 	= $db->get('categories', "*" ,array('is_active',"=","1"));
			if($result->count() > 0){
				$arr_categories 	= $result->results();
			}

			$result 	= $db->get('faqs', "*" ,array('is_active',"=","1"));
			if($result->count() > 0){
				$arr_faqs 	= $result->results();
			}

			$result 	= $db->get('images', "*" ,array('id',">","0"));
			if($result->count() > 0){
				$arr_images 	= $result->results();
			}

			$result 	= $db->get('setting', "*" ,array('id',">","0"));
			if($result->count() > 0){
				$arr_setting 	= $result->results();
			}

			/*
			
			$result 	= $db->get('modal', "*" ,array('id',">","0"));
			if($result->count() > 0){
				$arr_modal 	= $result->results();
			}
			
			$result 	= $db->get('provider', "*" ,array('id',">","0"));
			if($result->count() > 0){
				$arr_provider 	= $result->results();
			}

			$result 	= $db->get('provider_offers', "*" ,array('id',">",0));
			if($result->count() > 0){
				$arr_offers 	= $result->results();
			}
			*/
		

			//arr_permission
			$print_data 	= [
				"arr_categories" 		=> $arr_categories,
				"arr_faqs"				=> $arr_faqs,
				"arr_images" 			=> $arr_images,
				"arr_setting"			=> $arr_setting,
				
				/*
				"arr_provider"			=> $arr_provider,
				"arr_offers"			=> $arr_offers,
				"arr_cities" 			=> $arr_cities,
				*/
			];
			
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
//echo "<pre />";
//print_r($array_print);
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
