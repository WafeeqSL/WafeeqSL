<?php
// Debug: Log return page access
error_log("Return page accessed - GET: " . json_encode($_GET) . " | Session exists: " . (isset($_SESSION['userdata_web']) ? 'YES' : 'NO'));

view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$display_success = "show";
$display_fail   = "hide";

// Detect original language early for proper redirects
$original_language = "en"; // default

// First check current URL path
if(isset($_GET['url']) && strpos($_GET['url'], 'ar/') !== false) {
    $original_language = "ar";
} elseif(isset($_GET['lang'])) {
    $original_language = $_GET['lang'];
} elseif(isset($_SESSION['language'])) {
    $original_language = $_SESSION['language'];
} else {
    // Try to detect from referrer
    if(strpos($_SERVER['HTTP_REFERER'] ?? '', '/ar/') !== false) {
        $original_language = "ar";
    }
}
error_log("Language detection: " . $original_language . " | URL: " . ($_GET['url'] ?? 'none') . " | Referrer: " . ($_SERVER['HTTP_REFERER'] ?? 'none'));

if(isset($_GET['id'])){
    $id = (isset($_GET['id'])) ? $_GET['id'] : "";
    $curl = curl_init();
    $clientId = "d891441f-33c6-46e2-a392-ccdeb9ea2986";
    $productionURL = "https://api.skipcash.app/api/v1/payments/"; // Production URL - ACTIVE

    curl_setopt_array($curl, array(
        CURLOPT_URL => $productionURL . $id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json', 'Accept: application/json', 'Authorization: ' . $clientId
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    
    if($response != null){
        $response = json_decode($response, true);
        
        // Debug: Log the payment response
        error_log("Payment Response: " . json_encode($response));

        $get_arr = $response['resultObj'];
        if($get_arr != null){
            // Debug: Log parsed payment data
            error_log("Payment Data Parsed: " . json_encode($get_arr));
            
            $transactionId = $get_arr["transactionId"];
            $visaId = $get_arr["visaId"];
            $cardNumber = $get_arr["cardNumber"];
            $cardType = $get_arr["cardType"];
            $status = $get_arr["status"];

            if($status == "paid"){
                $transactionId = str_replace("00", "", $transactionId);
                error_log("Processing paid transaction ID: " . $transactionId);

                // Get transaction from database
                $arr_transaction = $obj_db->get('transaction',"*",array('id',"=",$transactionId));
                
                if($arr_transaction->count() > 0) {
                    $row_transaction = $arr_transaction->first();
                    error_log("Transaction found: User ID " . $row_transaction->user_id . ", Course ID " . $row_transaction->course_id);

                    // Get user from database
                    $get_user = $obj_db->get('users',"*",array('id',"=",$row_transaction->user_id));
                    
                    if($get_user->count() > 0) {
                        $row_user = $get_user->first();
                        
                        // If session was lost, try to restore it
                        if(!isset($_SESSION['userdata_web'])) {
                            $_SESSION['userdata_web'] = $row_user;
                            error_log("Session restored for user ID: " . $row_user->id);
                        }
                        
                        // Language was already detected at the beginning

                        // Update transaction status
                        $params = [
                            "status" => "1", // Admin panel expects "1" for paid
                            "visaId" => $visaId,
                            "cardNumber" => $cardNumber,
                            "cardType" => $cardType,
                            "dateupdated" => date("Y-m-d H:i:s"),
                        ];

                        // Debug: Log the update attempt
                        error_log("Payment Update Attempt - Transaction ID: {$transactionId}, Status: paid, Params: " . json_encode($params));
                        
                        $result = $obj_db->update('transaction', array("id" => $transactionId), $params);
                        
                        // Debug: Log the result
                        error_log("Payment Update Result: " . ($result ? "SUCCESS" : "FAILED"));
                        
                        if($result == true){
                            error_log("Payment successfully updated - redirecting to success");
                            
                            $user_name = $row_user->name;
                            $user_email = $row_user->email;
                            $display_success = "show";
                            $display_fail = "hide";

                            email::completePayCourse($user_name, $user_email, "Success Paid", "https://wafeeq.com/{$original_language}/profile-transaction");
                            header("Location: ".URL_HOST_WEB.$original_language."/return/success");
                            exit();
                        } else {
                            error_log("ERROR: Failed to update transaction status");
                            $display_success = "hide";
                            $display_fail = "show";
                            header("Location: ".URL_HOST_WEB.$original_language."/return/fail");
                            exit();
                        }
                    } else {
                        error_log("ERROR: User not found for transaction");
                        $display_success = "hide";
                        $display_fail = "show";
                    }
                } else {
                    error_log("ERROR: Transaction not found with ID: " . $transactionId);
                    $display_success = "hide";
                    $display_fail = "show";
                }
            } else {
                error_log("Payment status is not paid: " . $status);
                $display_success = "hide";
                $display_fail = "show";
            }
        } else {
            error_log("ERROR: No payment result object");
            $display_success = "hide";
            $display_fail = "show";
        }
    } else {
        error_log("ERROR: No response from payment gateway");
        $display_success = "hide";
        $display_fail = "show";
    }
} else {
    // No ID parameter - handle URL-based status
    $params = explode("/", $_GET["url"]);
    $request_status = $params[count($params) - 1];

    if($request_status == "success"){
        $display_success = "show";
        $display_fail = "hide";
    } else {
        $display_success = "hide";
        $display_fail = "show";
    }
}

view::replace("[display_success]", $display_success);
view::replace("[display_fail]", $display_fail);
view::replace("[pagename]", $pagename);
view::display();
?>