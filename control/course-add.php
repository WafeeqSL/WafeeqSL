<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $user_id){
	foreach($arr as $row){
		if($course_id == $row->course_id && $user_id == $row->user_id) return true;
	}
	return false;
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$course_id	 	 	= isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "";
			$user_id		 	= isset( $_POST["user_id"] )   ? strip_tags( $_POST["user_id"] ) : "";
			$amount				= isset( $_POST["amount"] )    ? strip_tags( $_POST["amount"] ) : "0";
			$row_conversionrate	= $db->get('setting',"*",array('id',"=","18"));
	$row_conversionrate = $row_conversionrate->first();
    $conversionrate     = $row_conversionrate->content;
	$amount = floatval($conversionrate) * floatval($amount);
	
			$row_user      		= $db->get('users',"*",array('id',"=",$user_id));
	
			if($row_user->count() > 0 ){
				$obj_user  = $row_user->first();
				if( $obj_user->mobile	!= "" && $obj_user->lastname != "" && 
					$obj_user->name 	!= "" && $obj_user->email != "" 
				){
					$result_course      = $db->get('user_course',"*",array('id',">",0));
					$course_list		= $result_course->results();
					$params = [
						"course_id" 	=> $course_id,
						"user_id"		=> $user_id,
					];
					if( ! checkFound($course_list, $course_id , $user_id) ){
						$result 		= $db->insert('user_course',$params);
						if($result == true){
							$arr_transaction  = $db->get('transaction',"*",array('user_id',"=",$user_id));
							$transaction_list = [];
							if($arr_transaction->count() >  0){
								$transaction_list = $arr_transaction->results();
							}
		
							if( ! checkFound($transaction_list, $course_id , $user_id) ){
								$params = [
									"course_id" 	=> $course_id,
									"user_id"		=> $user_id,
									"amount"		=> $amount,
									"status"		=> "not-paid",
									"cardType"		=> "",
									"visaId"		=> "",
									"cardNumber"	=> "",
								];
								$result 		  = $db->insert('transaction',$params);
								$print_message 	  = ($result == true) ? "success" : "ERR00000010";
		
								$arr_transaction  = $db->get('transaction',"*",array('user_id',"=",$user_id));
								$print_data 	  = $arr_transaction->results();
							}else{
		
								$arr_transaction  = $db->get('transaction',"*",array('user_id',"=",$user_id));
								$print_data 	  = $arr_transaction->results();
		
								$print_message 	=  "ERR00000009";
							}
						
						}else{
							$print_message 	=  "ERR00000008";
						}
					}
				}else{
					$print_message = "ERR00000005";     // not complete data of user
				}
				
			}
			else{
				$print_message = "ERR00000004";     // not found user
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
