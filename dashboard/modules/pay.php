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
$secretkey = "tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g=="; // Production Secret Key
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//
$data = [];
$data['Uid']            = $myuuid;
$data['KeyId']          = "d891441f-33c6-46e2-a392-ccdeb9ea2986"; // Production Key ID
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

echo "Print Data :- ";
echo "<pre />";
print_r($data);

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

var_dump(implode(",",$response['resultObj']));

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

$transaction_num    = "00".$row_transaction->id;
$transaction_amount = $row_transaction->amount;
 /*
echo "<pre />";
print_r($row_user);
print_r($row_transaction);
*/

$productionURL  = "https://api.skipcash.app/api/v1/payments"; // Production URL - ACTIVE

$myuuid = guidv4();
$secretkey = "JouWYaFMVwmfepzJ+vwXW1ev3RdYHufLbuF7xkZ/W+dgFzO0W6MNNngdkEVKbFppQJupVOoWt4owB8C0CZy5r6Nthb50y/yYqe+JCFe6sjCanqM7YCADnYyY1MxKhegOut365KFonfPjcGddoNJLcceEKRghTz/jOTuF5Xxn6JNgAKlRKyGZ88tgaj3yNIvOondQtQTnacUGivFEGuA81EkHF9snZCeyKupz6DG6meP9b971vpecIGdDjmSw+PgdGwv7aWBoxD2g8FTiwwlSZxPJQD5OV60VxdWO9hhSs34lEsocmc445S4xjf7WOUhwh4Ft0zRy2i277Av3oPK66UsvxwlhP4HdjPdAZUUpSeIFXGXtxG4CCW/eq9U2NvB0cACDU0mfd5IA0veBU7fN6lBRyOh3EDF4iZwODJfY46+JZt1vJEzaQO/ggzPZreMkQclYgAv9JGUsnjqodVPkWVml87Vc5B310VDHFFWNDmPHuHzDvR/hzGNhKbZRq42k5NpOf5gGLijzQ9cGEGmkxQ==";
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//"JouWYaFMVwmfepzJ+vwXW1ev3RdYHufLbuF7xkZ/W+dgFzO0W6MNNngdkEVKbFppQJupVOoWt4owB8C0CZy5r6Nthb50y/yYqe+JCFe6sjCanqM7YCADnYyY1MxKhegOut365KFonfPjcGddoNJLcceEKRghTz/jOTuF5Xxn6JNgAKlRKyGZ88tgaj3yNIvOondQtQTnacUGivFEGuA81EkHF9snZCeyKupz6DG6meP9b971vpecIGdDjmSw+PgdGwv7aWBoxD2g8FTiwwlSZxPJQD5OV60VxdWO9hhSs34lEsocmc445S4xjf7WOUhwh4Ft0zRy2i277Av3oPK66UsvxwlhP4HdjPdAZUUpSeIFXGXtxG4CCW/eq9U2NvB0cACDU0mfd5IA0veBU7fN6lBRyOh3EDF4iZwODJfY46+JZt1vJEzaQO/ggzPZreMkQclYgAv9JGUsnjqodVPkWVml87Vc5B310VDHFFWNDmPHuHzDvR/hzGNhKbZRq42k5NpOf5gGLijzQ9cGEGmkxQ==";
//"tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";//
$data = [];
$data['Uid']            = $myuuid;
$data['KeyId']          = "941ab5bf-7fa6-4bc0-a340-737fcd97fbb9"; //d891441f-33c6-46e2-a392-ccdeb9ea2986; //"d891441f-33c6-46e2-a392-ccdeb9ea2986";//
$data['Amount']         = $transaction_amount; //"1";
$data['FirstName']      = $name; //"achouak";
$data['LastName']       = $last_name;
// $data['Phone']          = $mobile; //"+97455999148";
$data['Email']          = $email;  //"achouak@skipcash.com";
$data['TransactionId']  = $transaction_num; // $transaction_num;
/*
echo "Print Data :- ";
echo "<pre />";
print_r($data);
*/

$data_string = json_encode($data);

$resultheader = "Uid=" . $data['Uid'] . ',KeyId=' . $data['KeyId'] . ',Amount=' . $data['Amount'] . ',FirstName=' . $data['FirstName'] . ',LastName=' . $data['LastName'] . ',Email=' . $data['Email'] . ',TransactionId=' . $data['TransactionId'];
// ',Phone=' . $data['Phone'] .
/*
echo "Result header :- ".$resultheader;
*/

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

$response = json_decode($response, true);

var_dump(implode(",",$response['resultObj']));

$result = $response['resultObj'];
$payUrl = $result['payUrl'];

header('Content-Type: application/json; charset=utf-8');
header("Location:".$payUrl);
exit();
?>
