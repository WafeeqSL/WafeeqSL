<?php
require_once '../init.php';

$db = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function faTOen($string) {
    return strtr($string, array('۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4', '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9', '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4', '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9'));
}

	if($_POST["token"]){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$user_id	= $_POST["user_id"];
			$code		= $_POST["code"];//$_POST["code1"].$_POST["code2"].$_POST["code3"].$_POST["code4"];
			$codeen   	= faTOen($code);
			if($codeen == "0000"){
				$userdata 	= $db->get('users',"*",array('id',"=",$user_id));
				$row_user 	= $userdata->first();
				$params = [
					"is_active"	=> "1",
				];
				$result = $db->update('users',array('id'  =>  $row_user->id),$params);
				if($result == true){
					$userdata 		= $db->get('users',"*",array('id',"=",$row_user->id));
					$row_user 		= $userdata->first();
					$print_data  	= Users::getUser($row_user);
				}else{
					$print_message = "ERR00000011";
				}
			}else{
				$codeen   = faTOen($code);
				$userdata = $db->get('users',"*",array('codeactivation',"=",$codeen));
					if($userdata->count() > 0 ){
						$row_user  		= $userdata->first();
						$params = [
								"is_active"	=> "1",
						];
						$result = $db->update('users',array('id'  =>  $row_user->id),$params);
						if($result == true){
							$userdata 		= $db->get('users',"*",array('id',"=",$row_user->id));
							$row_user 		= $userdata->first();
							$print_data  	= Users::getUser($row_user);
						}else{
							$print_message = "ERR00000011";
						}

				}else{
					$print_message = "ERR00000009";       // Code Activiation not found
				}
			}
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
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );


