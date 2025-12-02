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
	
	// Coupon data
	$coupon_code		= isset( $_POST["coupon_code"] ) ? trim(strip_tags( $_POST["coupon_code"] )) : "";
	$coupon_id			= isset( $_POST["coupon_id"] ) && trim($_POST["coupon_id"]) !== "" ? intval( $_POST["coupon_id"] ) : 0;
	$discount_amount	= isset( $_POST["discount_amount"] ) && trim($_POST["discount_amount"]) !== "" ? floatval( $_POST["discount_amount"] ) : 0;
	$final_amount		= isset( $_POST["final_amount"] ) && trim($_POST["final_amount"]) !== "" ? floatval( $_POST["final_amount"] ) : 0;
	
	// Clean up empty coupon data
	if ($coupon_code === "" || $coupon_id === 0) {
		$coupon_code = "";
		$coupon_id = 0;
		$discount_amount = 0;
		$final_amount = 0;
	}
			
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
								// Use final amount if coupon applied, otherwise use original amount
								$transaction_amount = ($coupon_id > 0 && $final_amount > 0) ? $final_amount : $amount;
								
								// Check if coupon columns exist in database by trying a test query
								$coupon_columns_exist = false;
								try {
									$test_query = $db->query("SHOW COLUMNS FROM transaction LIKE 'coupon_id'");
									$coupon_columns_exist = ($test_query->count() > 0);
								} catch(Exception $e) {
									$coupon_columns_exist = false;
								}
								
								// Basic transaction parameters (always supported)
								$params = [
									"course_id" 		=> $course_id,
									"user_id"			=> $user_id,
									"amount"			=> $transaction_amount,
									"status"			=> "not-paid",  // 8 chars - fits in varchar(15)
									"cardType"			=> "",
									"visaId"			=> "",
									"cardNumber"		=> "",
								];
								
								// Add coupon fields only if database supports them
								if($coupon_columns_exist) {
									$params["original_amount"] = $amount;
									// Ensure proper NULL values for coupon fields when no coupon is used
									if($coupon_id > 0 && !empty($coupon_code)) {
										$params["coupon_id"] = intval($coupon_id);
										$params["coupon_code"] = $coupon_code;
										$params["discount_amount"] = floatval($discount_amount);
									} else {
										// Explicitly set to NULL for database
										$params["coupon_id"] = null;
										$params["coupon_code"] = null;
										$params["discount_amount"] = 0.00;
									}
								}
								
								try {
									$result = $db->insert('transaction',$params);
								} catch(Exception $e) {
									// Log the error for debugging
									$result = false;
									error_log("Transaction insert failed: " . $e->getMessage() . " | Params: " . json_encode($params));
								}
								
								// If coupon was used and coupon system is available, record the usage
								if($coupon_id > 0 && $result && $coupon_columns_exist) {
									try {
										$usage_params = [
											"coupon_id"			=> $coupon_id,
											"user_id"			=> $user_id,
											"course_id"			=> $course_id,
											"original_amount"	=> $amount,
											"discount_amount"	=> $discount_amount,
											"final_amount"		=> $transaction_amount,
											"status"			=> "pending"
										];
										$db->insert('coupon_usage', $usage_params);
										
										// Update coupon used count
										$db->query("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?", array($coupon_id));
									} catch(Exception $e) {
										// Coupon usage tracking failed, but continue with payment
										// This prevents the whole transaction from failing if coupon tables don't exist
									}
								}
								$print_message 	  = ($result == true) ? "success" : "ERR00000010";
		
								$arr_transaction  = $db->get('transaction',"*",array('user_id',"=",$user_id));
								$print_data 	  = $arr_transaction->results();
								
								$r_email = email::subscribeCourse($obj_user->name." ".$obj_user->lastname,
									$obj_user->email, "Congratulations , Subscribe Course" , URL_HOST_WEB."en/course-details/".$course_id);
							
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
