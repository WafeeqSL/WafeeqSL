<?php
require_once '../init.php';


$db = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
$isDone = false;
$isverify = "0";
$code  = "";
$name = "";
$email = "";

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$id			= $_POST["id"];
			$lang		= $_POST["lang"];
			
			
			// Checked Found This User Found Before
			$userdata = $db->get('users',"*",array('id',"=",$id));
			if($userdata->count() > 0){
				// Insert Data
				$params = [
					"lang"		=> $lang,
					"dateupdated"	=> date("Y-m-d h:i:s"),
				];
				$result 			= $db->update('users',array("id" => $id ),$params);
				if($result){
					$userdata 		= $db->get('users',"*",array('id',"=",$id));
					$row 			= $userdata->first();
					$print_data 	= Users::getUser($row);
					$print_message 	= "success";
				}else{
					$print_message = "ERR00000008";
				}
			}else{
				$print_message = "ERR00000014";			// Not Found Users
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


?>
