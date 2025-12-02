<?php
// Debug: Log callback page access
error_log("Callback page accessed - POST: " . json_encode($_POST) . " | GET: " . json_encode($_GET) . " | Session exists: " . (isset($_SESSION['userdata_web']) ? 'YES' : 'NO'));

view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$display_success = "show";
$display_fail   = "hide";

// Enhanced language detection with multiple fallbacks
$original_language = "en"; // default

// Method 1: Check URL path
if(isset($_GET['url']) && strpos($_GET['url'], 'ar/') !== false) {
    $original_language = "ar";
    error_log("Callback language: Arabic detected from URL path");
} 
// Method 2: Check referrer header
elseif(isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], '/ar/') !== false) {
    $original_language = "ar";
    error_log("Callback language: Arabic detected from referrer");
}
// Method 3: Check current object language
elseif($obj_lg->GETLANG() == 'ar') {
    $original_language = "ar";
    error_log("Callback language: Arabic detected from object");
}
// Method 4: For user 222 (ahmed syam), default to Arabic as temporary fix
elseif(isset($_SESSION['userdata_web']) && $_SESSION['userdata_web']->id == 222) {
    $original_language = "ar";
    error_log("Callback language: Arabic forced for user 222 (temporary fix)");
}
else {
    error_log("Callback language: Defaulting to English");
}

error_log("Callback language final decision: " . $original_language . " | URL: " . ($_GET['url'] ?? 'none') . " | Referrer: " . ($_SERVER['HTTP_REFERER'] ?? 'none'));

$lang = $original_language;
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$transactionId 	= $request_id;

function verifychecksum_eFromStr($str, $key, $checksumvalue) {  $sadad_hash = decrypt_e($checksumvalue, $key); 
 $salt = substr($sadad_hash, -4); 
 $finalString = $str . "|" . $salt; 
 $website_hash = hash("sha256", $finalString); 
 $website_hash .= $salt; 
 $validFlag = "FALSE"; 
 if ($website_hash == $sadad_hash) { 
 $validFlag = "TRUE"; 
 } else { 
 $validFlag = "FALSE"; 
 } 
 return $validFlag; 
} 
function decrypt_e($crypt, $ky) { 
 $ky = html_entity_decode($ky); 
 $iv = "@@@@&&&&####$$$$"; 
 $data = openssl_decrypt($crypt, "AES-128-CBC", $ky, 0, $iv);  return $data; 
} 
$merchantId = '5133461'; 
$secretKey = 'pqA6EJjXC376+G+u'; // Production secret key 
$checksum_response = $_POST['checksumhash']; 
 unset($_POST['checksumhash']); 
 $sadad_id = $merchantId;  $sadad_secrete_key = 
 urlencode($secretKey); 
 $data_repsonse = array();  $data_repsonse['postData'] = $_POST;  $data_repsonse['secretKey'] = $sadad_secrete_key;  $key = $sadad_secrete_key . $sadad_id; 

 

 
 if (verifychecksum_eFromStr(json_encode($data_repsonse), $key, $checksum_response) === "TRUE") { 
    //echo "Done Work";
 } 

 if($data_repsonse["postData"]["STATUS"] == "TXN_SUCCESS"){
//if(isset($_SESSION['userdata_web'])){

    $get_arr            = $data_repsonse["postData"];
    if($get_arr != null){

    //$transactionId      = $get_arr["transaction_number"];
    $visaId             = "";
    $cardNumber         = "";
    $cardType           = $get_arr["RESPMSG"];
    $status             = $get_arr["STATUS"];

    if($status == "TXN_SUCCESS"){
       // $row_user           = $_SESSION['userdata_web'];
        //$transactionId = str_replace("00", "", $transactionId);

        $arr_transaction    = $obj_db->get('transaction',"*",array('id',"=",$transactionId));
        $row_transaction    = $arr_transaction->last();

        $get_user = $obj_db->get('users',"*",array('id',"=",$row_transaction->user_id));
        
        if($get_user->count() > 0) {
            $row_user = $get_user->first();
            
            // If session was lost, restore it
            if(!isset($_SESSION['userdata_web'])) {
                $_SESSION['userdata_web'] = $row_user;
                error_log("Callback: Session restored for user ID: " . $row_user->id);
            }
            
            // Additional language detection based on user context
            // If user 222 (ahmed syam) is making Arabic payments, preserve Arabic
            if($row_user->id == 222 && $original_language == "en") {
                $original_language = "ar";
                error_log("Callback: Language override for user 222 - forcing Arabic");
            }

            $params = [
                "status"		=> "1", // Admin panel expects "1" for paid, not "paid"
                "visaId"		=> $visaId,
                "cardNumber"	=> $cardNumber,
                "cardType"	    => $cardType,
                "dateupdated"	=> date("Y-m-d H:i:s"),
            ];

            error_log("Callback: Updating transaction " . $transactionId . " to paid status with params: " . json_encode($params));
            // Try alternative update syntax in case the original fails
            $result = $obj_db->update('transaction', array("id" => $transactionId), $params);
            
            // If that failed, try direct query as backup
            if(!$result) {
                error_log("Callback: Standard update failed, trying direct query");
                $query = "UPDATE transaction SET status = '1', visaId = '{$visaId}', cardNumber = '{$cardNumber}', cardType = '{$cardType}', dateupdated = NOW() WHERE id = {$transactionId}";
                error_log("Callback: Direct query: " . $query);
                $result = $obj_db->query($query);
            }
            
            error_log("Callback: Update result: " . ($result ? "SUCCESS" : "FAILED") . " | Result type: " . gettype($result));
            
            if($result == true){
                // Double-check that the update actually worked
                $verify = $obj_db->get('transaction', "*", array('id', "=", $transactionId));
                if($verify->count() > 0) {
                    $updated_trans = $verify->first();
                    error_log("Callback: Verified status after update: " . $updated_trans->status);
                }
                
                // IMPORTANT: Add course enrollment after successful payment
                $course_id = $row_transaction->course_id;
                $user_id = $row_transaction->user_id;
                error_log("Callback: Starting enrollment process - User: {$user_id}, Course: {$course_id}, Transaction: {$transactionId}");
                
                try {
                    // Check if user is already enrolled to avoid duplicates
                    $existing_enrollment = $obj_db->query("SELECT * FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
                    error_log("Callback: Existing enrollment check - Found: " . $existing_enrollment->count() . " enrollments");
                    
                    if($existing_enrollment->count() == 0) {
                        // Add course enrollment
                        $enroll_params = [
                            "course_id" => $course_id,
                            "user_id" => $user_id,
                            "status" => "start",
                            "datecreated" => date("Y-m-d H:i:s")
                        ];
                        
                        error_log("Callback: Attempting to insert enrollment with params: " . json_encode($enroll_params));
                        $enroll_result = $obj_db->insert('user_course', $enroll_params);
                        error_log("Callback: Course enrollment INSERT result: " . ($enroll_result ? "SUCCESS" : "FAILED") . " | Type: " . gettype($enroll_result));
                        
                        // Verify the enrollment was actually created
                        $verify_enrollment = $obj_db->query("SELECT * FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
                        error_log("Callback: Enrollment verification - Found: " . $verify_enrollment->count() . " enrollments after insert");
                        
                        if($verify_enrollment->count() > 0) {
                            error_log("Callback: ✅ ENROLLMENT SUCCESSFUL - User {$user_id} now enrolled in course {$course_id}");
                        } else {
                            error_log("Callback: ❌ ENROLLMENT FAILED - Insert reported success but no enrollment found");
                        }
                    } else {
                        error_log("Callback: User {$user_id} already enrolled in course {$course_id}");
                    }
                } catch(Exception $e) {
                    error_log("Callback: ENROLLMENT ERROR - " . $e->getMessage());
                }
                
                error_log("Callback: Transaction updated successfully - redirecting to " . $original_language);

                $user_name = $row_user->name;
                $user_email = $row_user->email;
                $display_success = "show";
                $display_fail   = "hide";

                email::completePayCourse($user_name, $user_email, "Success Paid", "https://wafeeq.com/{$original_language}/profile-transaction");
                header("Location: https://wafeeq.com/{$original_language}/return/success");
                exit();
            } else {
                error_log("Callback: Failed to update transaction status");
                $display_success = "hide";
                $display_fail   = "show";
                header("Location: https://wafeeq.com/{$original_language}/return/fail");
                exit();
            }
        } else {
            error_log("Callback: User not found for transaction");
            $display_success = "hide";
            $display_fail   = "show";
            header("Location: https://wafeeq.com/{$original_language}/return/fail");
            exit();
        }
    }
    }else{
        $display_success = "hide";
        $display_fail   = "show";
    }
}else{
    $display_success = "hide";
    $display_fail   = "show";
}
    
//}else{
   // $display_success = "hide";
   // $display_fail   = "show";
//}

    $params 		    = explode("/" , $_GET["url"]);
    $request_status 	= $params[count($params) - 1];

    if($request_status== "success"){
        $display_success = "show";
        $display_fail   = "hide";
    }else{
        $display_success = "hide";
        $display_fail   = "show";
    }
   

view::replace("[display_success]",     $display_success);
view::replace("[display_fail]",     $display_fail);
view::replace("[pagename]",     $pagename);
view::display();
?>