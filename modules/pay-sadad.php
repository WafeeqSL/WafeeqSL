<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

function getChecksumFromString($str, $key) {

    $salt = generateSalt_e(4);
    $finalString = $str . "|" . $salt;
    $hash = hash("sha256", $finalString);
    $hashString = $hash . $salt;
    $checksum = encrypt_e($hashString, $key);
    return $checksum;

}

function generateSalt_e($length) {

    $random = "";
    srand((double) microtime() * 1000000);
    $data = "AbcDE123IJKLMN67QRSTUVWXYZ";
    $data .= "aBCdefghijklmn123opq45rs67tuv89wxyz";
    $data .= "0FGH45OP89";
    for ($i = 0; $i < $length; $i++) {
        $random .= substr($data, (rand() % (strlen($data))), 1);
    }
    return $random;
}

function encrypt_e($input, $ky) {
    $ky = html_entity_decode($ky);
    $iv = "@@@@&&&&####$$$$";
    $data = openssl_encrypt($input, "AES-128-CBC", $ky, 0, $iv);
    return $data;
}

function safe_trim($value) {
    return $value !== null ? trim($value) : '';
}


$params 		        = explode("/" , $_GET["url"]);
$request_course_id 	    = $params[count($params) - 1];

if(! isset($_SESSION['userdata_web'])){
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url."ar/login");
    exit();
}

$row_user   = $_SESSION['userdata_web'];

$user_id            = $row_user->id;
$name               = $row_user->name ?? 'User';
$last_name          = (!empty($row_user->lastname)) ? $row_user->lastname : "wafeeq";
$email              = (!empty($row_user->email)) ? $row_user->email : $user_id."@wafeeq.com";
$mobile             = (!empty($row_user->mobile)) ? $row_user->mobile : "966500000000";
// Get the latest transaction for this user and course
$transaction_query = $obj_db->query("SELECT * FROM transaction WHERE user_id = ? AND course_id = ? ORDER BY id DESC LIMIT 1", array($user_id, $request_course_id));

if($transaction_query->count() == 0) {
    // No transaction found, redirect back to course page
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=no_transaction");
    exit();
}

$row_transaction = $transaction_query->first();

$transaction_num    = $row_transaction->id;
$transaction_amount = $row_transaction->amount;

// Validate transaction data
if($transaction_amount <= 0) {
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=invalid_amount");
    exit();
}


    $sadad_checksum_array = [];
    $sadad__checksum_data = [];
    $txnDate = date('Y-m-d H:i:s');
    $secretKey = 'pqA6EJjXC376+G+u'; // Production secret key
    $merchantID = '5133461';//Your merchant id/sadad id
    $sadad_checksum_array['merchant_id']    = $merchantID;
    $sadad_checksum_array['ORDER_ID']       = $transaction_num;
    $sadad_checksum_array['WEBSITE']        = 'wafeeq.com'; //Should be same as domain name which is used to generate the secret key
    $sadad_checksum_array['TXN_AMOUNT']     = $transaction_amount;
    $sadad_checksum_array['CUST_ID']        = $email;
    $sadad_checksum_array['EMAIL']          = $email;
    $sadad_checksum_array['MOBILE_NO']      = $mobile;
    $sadad_checksum_array['CALLBACK_URL']   = 'https://wafeeq.com/'.$obj_lg->GETLANG().'/callback/'.$transaction_num; //replace with your callback url
    $sadad_checksum_array['txnDate']        = $txnDate;
    $sadad_checksum_array['productdetail'] =
    array(
    array(
    'order_id'=> $sadad_checksum_array['ORDER_ID'],
		'quantity'      => '1',
		'amount'        => $transaction_amount,
        'itemname'      => 'Sample Product'
   
    )
    );
       

        $sAry1 = [];
        $sadad_checksum_array1 = [];
        
        foreach ($sadad_checksum_array as $pK => $pV) {
	    if ($pK == 'checksumhash')
	        continue;
	    if (is_array($pV)) {
	        $prodSize = sizeof($pV);
	        for ($i = 0; $i < $prodSize; $i++) {
	            foreach ($pV[$i] as $innK => $innV) {
	                $sAry1[] = "<input type='hidden' name='productdetail[$i][" . $innK . "]' value='" . safe_trim($innV) . "'/>";
	                $sadad_checksum_array1['productdetail'][$i][$innK] = safe_trim($innV);
	            }
	        }
	    } else {
$sAry1[] = "<input type='hidden' name='" . $pK . "' id='" . $pK . "' value='" . safe_trim($pV) . "'/>";
	        $sadad_checksum_array1[$pK] = safe_trim($pV);
	    }
	 
	}




        $sadad__checksum_data['postData'] = $sadad_checksum_array1;
        $sadad__checksum_data['secretKey'] = $secretKey;

        $checksum = getChecksumFromString(json_encode($sadad__checksum_data), $secretKey . $merchantID);

       
        $sAry1[] = "<input type='hidden' name='checksumhash' value='" . $checksum . "'/>";
            
        $action_url = 'https://secure.sadadqa.com/webpurchasepage'; // Working Sadad URL   
        
    $html_form = '<form action="' . $action_url . '" method="post" id="paymentform" name="paymentform" data-link="' . $action_url .'">';
    $html_form .=  implode('', $sAry1);
    $html_form .= "<input type='submit' class='btn btn-out-four' value='Pay Now'/>";
    $html_form .= '</form>';
view::replace("[html_form]",   $html_form );
view::display();
?>

