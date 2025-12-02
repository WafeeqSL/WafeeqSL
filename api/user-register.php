<?php
header("Content-Type: text/html; charset=utf-8");
require_once '../init.php';
require_once '../SendMessage.php';

$db 				= DB::getInstance();
$print_data 		= "";
$print_message 		= "success";
$isDone 			= false;
$isverify 			= "0";
$phone 				= "";
$platform 			= "ios";
$email				= "";
$codeactivation	 	= "";

function faTOen($string) {
    return strtr($string, array('۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4', '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9', '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4', '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9'));
}

if(isset($_POST["token"])){
	$requested_token 	= $_POST["token"];
	if($requested_token == "REEMSHWKY"){
		$fname			 	= $_POST["fname"];	
		$lname			 	= $_POST["lname"];	
		$email				= faTOen(strtolower($_POST["email"]));
		$password			= ($_POST["password"] != "") ? md5($_POST["password"]) : "";
		$mobile				= faTOen($_POST['mobile']);
		$ipaddress			= $_SERVER['REMOTE_ADDR'];
		$lang				= $_POST['lang'];
		$codeactivation		= Setting::RandomNumeric(4);
		//$country_id			= $_POST['country_id'];
		//$city_id			= $_POST['city_id'];
		//$area_id			= $_POST['area_id'];
		$gmail_auth_id		= $_POST['gmail_auth_id'];
		$twitter_auth_id	 	= $_POST['twitter_auth_id'];
		$apple_userid	 	= $_POST['apple_userid'];
		$platform			= $_POST['platform'];
		$isactive	 		= $_POST['isactive'];
		$usertype 			= $_POST['usertype'];
		$loginwith			= $_POST['loginwith'];
		$fb_userid			= $_POST["fb_userid"];
		
		// Checked Found Gmail berfore
		$userdata = $db->get('users',"*",array('gmail_auth_id',"=",$gmail_auth_id));
		if($userdata != null && $print_data == "" ){
			if($userdata->count() > 0 && !empty($gmail_auth_id)){
				$print_message 	=  "ERR00000010";		// Gmail account is found Before
				$row = $userdata->first();
				$print_data = Users::getUser($row);
			}
		}
		// Checked Found Twitter berfore
		$userdata = $db->get('users',"*",array('twitter_auth_id',"=",$twitter_auth_id));
		if($userdata != null && $print_data == ""){
			if($userdata->count() > 0 && !empty($twitter_auth_id)){
				$print_message 	=  "ERR00000011";		// Twitter account is found Before
				$row = $userdata->first();
				$print_data = Users::getUser($row);
			}
		}
		/*
		// Checked Found Apple berfore
		$userdata = $db->get('users',"*",array('apple_userid',"=",$apple_userid));
		if($userdata != null && $print_data == ""){
			if($userdata->count() > 0 && !empty($apple_userid)){
				$print_message 	=  "ERR00000012";		// Apple account is found Before
				$row = $userdata->first();
				$print_data = Users::getUser($row);
			}
		}

		// Checked Found Facebook 
		$userdata = $db->get('users',"*",array('fb_userid',"=",$fb_userid));
		if($userdata != null && $print_data == ""){
			if($userdata->count() > 0 && !empty($fb_userid)){
				$print_message 	=  "ERR00000013"; // facebook account is found before
				$row = $userdata->first();
				$print_data = Users::getUser($row);
			}
		}
		*/

		// Checked Found Number found berfore
		$userdata = $db->get('users',"*",array('mobile',"=",$mobile));
		if($userdata != null && $print_data == ""){
			if($userdata->count() > 0 && !empty($mobile)){
				$row = $userdata->first();
				if($row->is_active == 0){
					$print_message 	=  "ERR00000008";		// This phone if found and not active
				}else{
					$print_message 	=  "ERR00000009";		// phone is found Before						
				}
				$print_data = Users::getUser($row);
			}
		}
		
		// First Check if Email found or not
		$userdata = $db->get('users',"*",array('email',"=",$email));
		if($userdata != null && $print_data == ""){
			if($userdata->count() > 0 && !empty($email)){
				$row = $userdata->first();
				if($row->is_active == 0){
					$print_message 	=  "ERR00000007";		// This users if found and not active
				}else{
					$print_message 	=  "ERR00000006";		// Email is found Before
				}
				$print_data 	= Users::getUser($row);
			}
		}

		if($print_data == ""){
			$image = "uploads/users/profile.png";
			if(!empty($_FILES['imgprofile']['tmp_name'] )){
				$uploaddir = '../uploads/users/';
				$fileimage  = basename($_FILES['imgprofile']['name']);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['imgprofile']['tmp_name'], $uploadfile)) {
				$image = "uploads/users/".$fileimage;
			  }
			}
				// Insert Data
				$params = [
					"name"              => $fname,
                    "lastname"          => $lname,
                    "mobile"            => "",
                    "email"             => $email,
                    "address"           => '',
                    "ip"                => $_SERVER['REMOTE_ADDR'],
                    "password"          => md5($password),
                    'image'			    => 'uploads/user/no-image.png',
                    "codeactivation"	=> $codeactivation,
                    "is_active" 	    => $isactive,
                    "lang"				=> $lang,
                    "gmail_auth_id"	    => $gmail_auth_id,
                    "twitter_auth_id"   => $twitter_auth_id,
					"whatsapp"			=> "",
                    "facebook"		    => "",
                    "twitter"		    => "",
                    "instagram"		    => "",
				];
				//print_r($params);
				
				$result = $db->insert('users',$params);
				if($result){
					$userdata 		= $db->get('users',"*",array('codeactivation',"=",$codeactivation));
					$row 			= $userdata->last();
					$print_data 	= Users::getUser($row);
					$print_message 	= "success";
				}else{
					$print_message = "ERR00000014";
				}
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
/*
function sendSMS($safasmsusername,$safasmspassword,$messageContent,$mobileNumber,$senderName)
{
	$user 		= $safasmsusername;
	$password 	= $safasmspassword;
	$sendername = $senderName;
	$text 		= urlencode( $messageContent);
	$to 		= $mobileNumber;
	$url 		= "https://www.safa-sms.com/api/sendsms.php?username=$user&password=$password&numbers=966$to&message=$text&sender=$sendername&unicode=E&return=full";
	$ret 	= file_get_contents($url);
	nl2br($ret);
}*/
if( ($isDone == false) ){
	$subject    = " تطبيق We Fix Cars ";
	$message  ="";
	$message .='<html>';
	$message .='<head>';
	$message .='<title>مرحبا كود التفعيل</title>';
	$message .='</head>';
	$message .='<body style="text-align:center; background-color: #f9f9f9;">';
	$message .='<table style="width: 80%; margin: auto; direction:rtl;">';
    $message .='<tr>';
    $message .='<td>';
    $message .='<div style="background-color: #FFFBF8; text-align: center; padding-top: 20px; padding-bottom: 20px;">';
    $message .='<img src="https://we-fixcars.online/apps/logo.jpeg" style="width: 200px; margin: auto;" />';
    $message .='</div>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
    $message .='<td>';
    $message .='<table style="border-left:5px solid #f7f7f7; border-right:5px solid #f7f7f7; width:100%; padding-top:10px; padding-bottom:10px; margin:auto; background-color:#FFF; padding:20px">';
    $message .='<tr>';
	$message .='<td>';
	$message .='<h1 style="color: #146794; text-align: center; font-size: 25px; margin-top: 10px;">لتفعيل الحساب الخاص بيك</h1>';
	$message .='</td>';
	$message .='</tr>';
	$message .='<tr>';
    $message .='<td>';
    $message .='<h2>مرحبا ,'. $fname . " " . $lname .'</h2>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
    $message .='<td>';
    $message .='<p>  شكرا ليك لتسجيل فى تطبيق We Fix Cars  </p>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
	$message .='<td style="padding-top:10px;">كود التفعيل : <b style="color:#146794;">'.$codeactivation.'</b> </td>';
	$message .='</tr>';
	$message .='<tr>';
	$message .='<td>';
	$message .="<p style='padding-top:80px; font-size:16px;'>إذا واجهت أي مشاكل في حسابك ، فلا تتردد في الاتصال بنا عن طريق الرد على هذه الرسالة الإلكترونية</p>";
	$message .='<p>شكرا !</p>';
    $message .='</td>';
    $message .='</tr>';
    $message .='</table>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
    $message .='<td style="background-color: #f5f5f5; text-align: center; background-color:#1e1e1e;">';
    $message .='<p style="width: 80%; margin: auto;  padding-top: 20px; padding-bottom: 20px; color:#FFF; font-size:14px; line-height:20px;">';
    $message .="أنت تتلقى هذا البريد الإلكتروني لأن لديك حسابًا في <b> We Fix Cars  </b> ، إذا لم تكن متأكدًا من سبب تلقي هذا ، فيرجى";
    $message .='</p>';
    $message .='</td>';
    $message .='</tr>';
	$message .='</table>';
	$message .='</body>';
	$message .='</html>';
	
	SendAMail( "", $email , $subject , $message);
	/*
	$to 		= $email;
	$from 		= "noreply@we-fixcars.online";
		//$headers = 'From: '.$from ;
	$headers  = "Content-type: text/html; charset=utf-8 \r\n"; 
    $headers .= "From: we-fixcars <noreply@we-fixcars.online>\r\n";
	if (mail($email, $subject, $message, $headers))
	{
			//echo "SendMessage";
	}
	*/
}

?>
