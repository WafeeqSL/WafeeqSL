<?php
require_once '../init.php';
require_once '../SendMessage.php';

$db             = DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

$isDone 	   = false;
$generate_pass = "";
$name		   = "";
$email		   = "";
if($_POST["token"]){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$email		  	= $_POST["email"];
			//create Code Activation
			$codeactivation		= Setting::RandomNumeric(4);

			$userdata = $db->get('users',"*",array('email',"=",$email)); 
			if($userdata->count() > 0 ){
				$row  		= $userdata->first();
					$params = [
					    "password"          => "",
						"codeactivation"	=> $codeactivation,
						"is_active"			=> "0",
					];
					
					$result 	= $db->update('users',array('id'  =>  $row->id),$params);
					if($result == true){
						$isDone 		= true;
						$name			= $row->name;
						$email		    = $row->email;
						$userdata 		= $db->get('users',"*",array('email',"=",$email));
						$row 			= $userdata->first();
						$print_data 	= Users::getUser($row);
						$print_message 	= "success";
					}else{
						$print_message = "ERR00000011";
					}
			}else{
				$print_message = "ERR00000013";       // Not Found User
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

if( ($isDone == true) ){ //$platform == "ios" &&
	//echo "Send";
	
	$subject    = "تطبيق We Fix Cars";
	$message  ="";
	$message .='<html>';
	$message .='<head>';
	$message .='<title>مرحبا كود تاكيد كلمه المرور</title>';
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
	$message .='<h1 style="color: #146794; text-align: center; font-size: 25px; margin-top: 10px;">لتغير كلمه المرور الخاصه بك </h1>';
	$message .='</td>';
	$message .='</tr>';
	$message .='<tr>';
    $message .='<td>';
    $message .='<h2>مرحبا ,'. $name.'</h2>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
    $message .='<td>';
    $message .='<p>  شكرا ليك لتسجيل فى تطبيق We Fix Cars  </p>';
    $message .='</td>';
    $message .='</tr>';
    $message .='<tr>';
	$message .='<td style="padding-top:10px;">كود استرجاع كلمه المرور الجديده : <b style="color:#146794;">'. $codeactivation .'</b> </td>';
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
    $message .="أنت تتلقى هذا البريد الإلكتروني لأن لديك حسابًا في <b> We Fix Cars </b> ، إذا لم تكن متأكدًا من سبب تلقي هذا ، فيرجى";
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

