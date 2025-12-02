<?php
/*
$name                   = "Reem";
$email                  = "eng.reem.shwky@gmail.com";
$mobile                 = "+201020189717";
$transaction_num        = "004";
$transaction_amount     = "2";
$last_name              = "";

function guidv4($data = null)
{
    $data = $data ?? random_bytes(16);
        assert(strlen($data) == 16);
        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

if(! isset($_SESSION['userdata_web'])){
    $web_url = URL_HOST_WEB;
	header("Location: ".$web_url."ar/login");
    exit();
}

    $row_user   = $_SESSION['userdata_web'];
    
    $user_id            = $row_user->id;
    $name               = $row_user->name;
    $last_name          = $row_user->lastname;
    $email              = ( $row_user->email != "" ) ? $row_user->email  : "no email";
    $mobile             = ( $row_user->mobile != "" ) ? $row_user->mobile  : "no mobile";
    $arr_transaction    = $obj_db->get('transaction',"*",array('user_id',"=",$user_id));
    $row_transaction    = $arr_transaction->first();

    $transaction_num    = "00".$row_transaction->id;
    $transaction_amount = $row_transaction->amount;  //* floatval($conversionrate);
 
   // echo "<pre />";
   // print_r($row_user);
   // print_r($row_transaction);

$productionURL  = "https://api.skipcash.app/api/v1/payments"; // Production URL - ACTIVE

$myuuid = guidv4();
$secretkey = "lRSSmLdH4e1RbYpA5AuKpIQ7OT8Vqm4AdKYt0pmEm31sWEvSStrdsN/UrXafHIQA6mz8NNngT9PwcvfyIDgqJzHw5rNaFh+zcjwxo5LH+U1015jG1nzTT3BKAlhf1YX0scFHF2IYRrAmGaitMdWLz5hfMuMoB5E1HKz35Z0qWhbJAqffxVNS4MYiISuVQ2WEOAVNCjNnroVifXkrF4wlWZ1QY2JRPOcz0hnN0J9xs7pMZK+j2q6wGmCTG9nV+7oDDIb/AkMhUTiVFVFodmVz9gvTuZqIIYb1wI1uCqEguzTbFARxBPnSxn7NNN065HtNbd6XkaO3bCp103dkgr9CDa5GeOFQ3v2GEhntVDbVbWdasam4zVVfPDZkrQnSTQyAm8dyfYFKDqUR/DnfyQCSezjrCK9UpJPDCghBn1bidGLTYQIrSurXCij9lrloW5qDPrEdZED5ltE4yoCr9Msq/iPY5SQmjHc90w5D1WIWiDlrBTtLOvDj/tvnT6LbRVjnjfbSmYL/RXsPI1kTQUFVJg==";
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//
$data = [];
$data['Uid']            = $myuuid;
$data['KeyId']          = "0543ef61-a70c-412d-95ed-9c03174813d7"; //"d015f0ee-c43f-4d8d-86a2-f604569e2408";//
$data['Amount']         = "20"; //"1";
$data['FirstName']      = $name; //"achouak";
$data['LastName']       = $last_name;
$data['Phone']          = $mobile; //"+97455999148";
$data['Email']          = $email;  //"achouak@skipcash.com";
$data["Street"]         = "Minia";
$data["City"]           = "Minia";
$data["State"]           = "Minia";
$data["Country"]         = "Egypt";
$data["PostalCode"]         = "Egypt";
$data['TransactionId']  = "0024567"; // $transaction_num;

// Debug output removed for production

$data_string = json_encode($data);
$resultheader = "Uid=" . $data['Uid'] . ',KeyId=' . $data['KeyId'] . ',Amount=' . $data['Amount'] . ',FirstName=' . $data['FirstName'] . ',LastName=' . $data['LastName'] . ',Phone=' . $data['Phone'] . ',Email=' . $data['Email']. ',TransactionId=' . $data['TransactionId'];

$s = hash_hmac('sha256', $resultheader, $secretkey, true);
$authorisationheader = base64_encode($s);

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $productionURL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => $data_string,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json', 'Authorization: ' . $authorisationheader
    ),
));

$response = curl_exec($curl);

curl_close($curl);

echo "Response :- ".$response;

$response = json_decode($response, true);

// Debug output removed for production

$result = $response['resultObj'];
$payUrl = $result['payUrl'];

header('Content-Type: application/json; charset=utf-8');
header("Location:".$payUrl);
exit();
*/
$name                   = "Reem";
$email                  = "eng.reem.shwky@gmail.com";
$mobile                 = "+201020189717";
$transaction_num        = "004";
$transaction_amount     = "2";
$last_name              = "test";

function guidv4($data = null)
{
    $data = $data ?? random_bytes(16);
        assert(strlen($data) == 16);
        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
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
$name               = $row_user->name;
$last_name          = ( $row_user->lastname != "" ) ? $row_user->lastname  : "wafeeq";
$email              = ( $row_user->email != "" ) ? $row_user->email  : $user_id."@wafeeq.com";
// $mobile             = ( $row_user->mobile != "" ) ? $row_user->mobile  : "no mobile";
$arr_transaction    = $obj_db->get('transaction',"*",array('user_id',"=",$user_id));
$arr_transaction    = $arr_transaction->results();

$row_transaction    = returnObjectByCloumn($arr_transaction , $request_course_id ,"course_id");

// Debug: Check if transaction was found
if (!$row_transaction) {
    error_log("ERROR: No transaction found for user " . $user_id . " and course " . $request_course_id);
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=transaction_not_found");
    exit();
}

$transaction_num    = "00".$row_transaction->id;
$transaction_amount = $row_transaction->amount;
 /*
echo "<pre />";
print_r($row_user);
print_r($row_transaction);
*/

$productionURL  = "https://api.skipcash.app/api/v1/payments"; // Production URL - ACTIVE

$myuuid = guidv4();
$secretkey = "tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g=="; // Production Secret Key
//"JouWYaFMVwmfepzJ+vwXW1ev3RdYHufLbuF7xkZ/W+dgFzO0W6MNNngdkEVKbFppQJupVOoWt4owB8C0CZy5r6Nthb50y/yYqe+JCFe6sjCanqM7YCADnYyY1MxKhegOut365KFonfPjcGddoNJLcceEKRghTz/jOTuF5Xxn6JNgAKlRKyGZ88tgaj3yNIvOondQtQTnacUGivFEGuA81EkHF9snZCeyKupz6DG6meP9b971vpecIGdDjmSw+PgdGwv7aWBoxD2g8FTiwwlSZxPJQD5OV60VxdWO9hhSs34lEsocmc445S4xjf7WOUhwh4Ft0zRy2i277Av3oPK66UsvxwlhP4HdjPdAZUUpSeIFXGXtxG4CCW/eq9U2NvB0cACDU0mfd5IA0veBU7fN6lBRyOh3EDF4iZwODJfY46+JZt1vJEzaQO/ggzPZreMkQclYgAv9JGUsnjqodVPkWVml87Vc5B310VDHFFWNDmPHuHzDvR/hzGNhKbZRq42k5NpOf5gGLijzQ9cGEGmkxQ==";
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//"JouWYaFMVwmfepzJ+vwXW1ev3RdYHufLbuF7xkZ/W+dgFzO0W6MNNngdkEVKbFppQJupVOoWt4owB8C0CZy5r6Nthb50y/yYqe+JCFe6sjCanqM7YCADnYyY1MxKhegOut365KFonfPjcGddoNJLcceEKRghTz/jOTuF5Xxn6JNgAKlRKyGZ88tgaj3yNIvOondQtQTnacUGivFEGuA81EkHF9snZCeyKupz6DG6meP9b971vpecIGdDjmSw+PgdGwv7aWBoxD2g8FTiwwlSZxPJQD5OV60VxdWO9hhSs34lEsocmc445S4xjf7WOUhwh4Ft0zRy2i277Av3oPK66UsvxwlhP4HdjPdAZUUpSeIFXGXtxG4CCW/eq9U2NvB0cACDU0mfd5IA0veBU7fN6lBRyOh3EDF4iZwODJfY46+JZt1vJEzaQO/ggzPZreMkQclYgAv9JGUsnjqodVPkWVml87Vc5B310VDHFFWNDmPHuHzDvR/hzGNhKbZRq42k5NpOf5gGLijzQ9cGEGmkxQ==";
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//
$data = [];
$data['Uid']            = $myuuid;
$data['KeyId']          = "d891441f-33c6-46e2-a392-ccdeb9ea2986"; // Production Key ID
$data['Amount']         = $transaction_amount; //"1";
$data['FirstName']      = $name; //"achouak";
$data['LastName']       = $last_name;
// Ensure phone number is in proper format for SkipCash
$phone = (!empty($row_user->mobile)) ? $row_user->mobile : "+966500000000";
// Remove any spaces, dashes, or other formatting
$phone = preg_replace('/[^+0-9]/', '', $phone);
// Ensure it starts with + for international format
if (substr($phone, 0, 1) !== '+') {
    if (substr($phone, 0, 3) === '966') {
        $phone = '+' . $phone;
    } elseif (substr($phone, 0, 1) === '0') {
        $phone = '+966' . substr($phone, 1);
    } else {
        $phone = '+966' . $phone;
    }
}
$data['Phone'] = $phone;
$data['Email']          = $email;  //"achouak@skipcash.com";
$data['TransactionId']  = $transaction_num; // $transaction_num;

// Validate required fields before making API call
if (empty($data['Amount']) || $data['Amount'] <= 0) {
    error_log("SkipCash Error: Invalid amount - " . $data['Amount']);
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=invalid_amount");
    exit();
}

if (empty($data['FirstName']) || empty($data['Email'])) {
    error_log("SkipCash Error: Missing required user data");
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=missing_user_data");
    exit();
}

// Debug output removed for production


$data_string = json_encode($data);

$resultheader = "Uid=" . $data['Uid'] . ',KeyId=' . $data['KeyId'] . ',Amount=' . $data['Amount'] . ',FirstName=' . $data['FirstName'] . ',LastName=' . $data['LastName'] . ',Phone=' . $data['Phone'] . ',Email=' . $data['Email'] . ',TransactionId=' . $data['TransactionId'];
/*
echo "Result header :- ".$resultheader;
*/

// Log request details for debugging
error_log("SkipCash Request Data: " . print_r($data, true));
error_log("SkipCash HMAC String: " . $resultheader);

$s = hash_hmac('sha256', $resultheader, $secretkey, true);
$authorisationheader = base64_encode($s);

error_log("SkipCash Authorization Header: " . $authorisationheader);

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $productionURL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => $data_string,
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json', 'Authorization: ' . $authorisationheader
    ),
));

$response = curl_exec($curl);
$curl_error = curl_error($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

// Check for CURL errors
if ($curl_error) {
    error_log("SkipCash CURL Error: " . $curl_error);
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=payment_connection_error");
    exit();
}

// Check HTTP status code
if ($http_code !== 200) {
    error_log("SkipCash HTTP Error: HTTP " . $http_code . " - Response: " . $response);
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=payment_http_error");
    exit();
}

error_log("SkipCash Raw Response: " . $response);

$response = json_decode($response, true);

// Log the actual response for debugging
error_log("SkipCash API Response: " . print_r($response, true));

// Check if response is valid
if (!$response) {
    error_log("SkipCash Error: Invalid JSON response");
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=payment_api_error");
    exit();
}

// Check different response structures
if (isset($response['resultObj'])) {
    $result = $response['resultObj'];
} elseif (isset($response['result'])) {
    $result = $response['result'];
} elseif (isset($response['data'])) {
    $result = $response['data'];
} else {
    error_log("SkipCash Error: No result object found in response");
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=payment_api_error");
    exit();
}

// Check if payUrl exists
if (!isset($result['payUrl']) || empty($result['payUrl'])) {
    // Handle missing payment URL
    $web_url = URL_HOST_WEB;
    header("Location: ".$web_url.$obj_lg->GETLANG()."/course-details/".$request_course_id."?error=payment_url_error");
    exit();
}

$payUrl = $result['payUrl'];

header('Content-Type: application/json; charset=utf-8');
header("Location:".$payUrl);
exit();
?>
