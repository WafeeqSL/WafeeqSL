
<form action="checkout.php" method="POST">
<input type="submit" value="Online Payment" name="save" />
</form>

<?php



    function guidv4($data = null)
    {
        // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
        $data = $data ?? random_bytes(16);
        assert(strlen($data) == 16);
        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    $productionURL = "https://api.skipcash.app/api/v1/payments"; // Production URL - ACTIVE
    
    echo "<br />";
    echo "<br />";
    echo "<br />";
    echo "<br />";
    echo "<br />";
    echo "<br />";
    echo guidv4();

    if(isset($_POST['save'])){	
    
        $myuuid                 = guidv4();
        $secretkey              = "tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g=="; // Production Secret Key    //"your secretKey";
        $data                   = [];
        $data['Uid']            = $myuuid;
        $data['KeyId']          = "d891441f-33c6-46e2-a392-ccdeb9ea2986";             // Production Key ID
        $data['Amount']         = "20";                          //"Amount";
        $data['FirstName']      = "Reem";                       //"FirstName";
        $data['LastName']       = "Shwky";                      //"LastName";
        $data['Phone']          = "201020189717";              //"Phone";
        $data['Email']          = "eng.reem.shwky@gmail.com";   //Email
        $data['TransactionId']  = null;//"1234567"; 
        $data_string            = json_encode($data);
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
        $response = json_decode($response, true);

        var_dump(implode(",",$response['resultObj']));

        $result = $response['resultObj'];
        $payUrl = $result['payUrl'];

        header('Content-Type: application/json; charset=utf-8');

        //Redirect customer to the payment page
        header("Location:".$payUrl);

        echo $result;
    }
    // return $result;

    exit();


?>

echo "sdsdfsdfsdf";
