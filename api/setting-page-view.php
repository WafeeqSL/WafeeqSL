<?php
require_once '../init.php';

$db = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";


if($_POST["token"]){
	$requested_token 	= $_POST["token"];
	if($requested_token == "REEMSHWKY"){
	    $arr_pages = [];
	        $result 	= $db->get('pages', "*" ,array('id',">","0"));
			if($result->count() > 0){
				$arr_pages 	= $result->results();
			}
			$print_data = [
				"arr_pages"	=> $arr_pages,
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
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
