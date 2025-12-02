<?php
// SkipCash API Debug Script
// This script will help debug the SkipCash API integration

function guidv4($data = null) {
    $data = $data ?? random_bytes(16);
    assert(strlen($data) == 16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

echo "<h2>SkipCash API Debug Test</h2>";

$productionURL = "https://api.skipcash.app/api/v1/payments";
$myuuid = guidv4();
$secretkey = "tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";

// Test data
$data = [];
$data['Uid'] = $myuuid;
$data['KeyId'] = "d891441f-33c6-46e2-a392-ccdeb9ea2986";
$data['Amount'] = "20";
$data['FirstName'] = "Test";
$data['LastName'] = "User";
$data['Phone'] = "+966500000000";
$data['Email'] = "test@wafeeq.com";
$data['TransactionId'] = "TEST" . time();

echo "<h3>Request Data:</h3>";
echo "<pre>" . json_encode($data, JSON_PRETTY_PRINT) . "</pre>";

$data_string = json_encode($data);
$resultheader = "Uid=" . $data['Uid'] . ',KeyId=' . $data['KeyId'] . ',Amount=' . $data['Amount'] . ',FirstName=' . $data['FirstName'] . ',LastName=' . $data['LastName'] . ',Phone=' . $data['Phone'] . ',Email=' . $data['Email'] . ',TransactionId=' . $data['TransactionId'];

echo "<h3>HMAC String:</h3>";
echo "<pre>" . $resultheader . "</pre>";

$s = hash_hmac('sha256', $resultheader, $secretkey, true);
$authorisationheader = base64_encode($s);

echo "<h3>Authorization Header:</h3>";
echo "<pre>" . $authorisationheader . "</pre>";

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
        'Content-Type: application/json',
        'Authorization: ' . $authorisationheader
    ),
));

echo "<h3>Making API Request...</h3>";

$response = curl_exec($curl);
$curl_error = curl_error($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$curl_info = curl_getinfo($curl);

curl_close($curl);

echo "<h3>Results:</h3>";
echo "<strong>HTTP Code:</strong> " . $http_code . "<br>";
echo "<strong>CURL Error:</strong> " . ($curl_error ?: "None") . "<br>";

echo "<h3>Full CURL Info:</h3>";
echo "<pre>" . print_r($curl_info, true) . "</pre>";

echo "<h3>Raw Response:</h3>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

if ($response) {
    $response_data = json_decode($response, true);
    if ($response_data) {
        echo "<h3>Parsed Response:</h3>";
        echo "<pre>" . json_encode($response_data, JSON_PRETTY_PRINT) . "</pre>";
    } else {
        echo "<h3>JSON Parse Error:</h3>";
        echo "Response is not valid JSON";
    }
}

echo "<h3>Next Steps:</h3>";
if ($http_code !== 200) {
    echo "❌ HTTP Error " . $http_code . " - Check the response above for details<br>";
    echo "Common issues:<br>";
    echo "- 401: Authentication failed (check KeyId/Secret)<br>";
    echo "- 400: Bad request (check data format)<br>";
    echo "- 403: Forbidden (check account status)<br>";
    echo "- 500: Server error (contact SkipCash)<br>";
} else {
    echo "✅ Request successful!<br>";
}
?>