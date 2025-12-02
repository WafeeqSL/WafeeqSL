<?php

require_once 'SendMessage.php';

Class email{

	public static function activationCode($name , $email , $codeaactive , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Activation Email</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="https://wafeeq.com/img/email/user-subscribe.png" width="600" alt="" border="0" style="width:100%; max-width:600px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h2 class="text" style="color:#000000; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:28px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:36px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Hi "' .$name. '"';
		$html .= '</h2>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Verify Your Email Account';
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-left:20px;padding-right:20px;" class="containtTable ui-sortable">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableDescription">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:20px;" class="description">	';
		$html .= '<p class="text" style="color:#666666; font-family:\'Open Sans\', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; font-style:normal; letter-spacing:normal; line-height:22px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Thanks for registeration in wafeeq website. Please click confirm button for accept to start receiving our emails.';
		$html .= '</p>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableButton">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-top:20px;padding-bottom:20px;">';
		$html .= '<table align="center" border="0" cellpadding="0" cellspacing="0">';
		$html .= '<tbody>';
		$html .= '<tr>><td>';
		$html .= 'Code Activation <br />'. $codeaactive . "<br /><br /><br />"; 
		$html .= '</td></tr>';
		$html .= '<tr>';
		$html .= '<td align="center" class="ctaButton" style="background: linear-gradient(90deg, rgba(97,201,248,1) 0%, rgba(0,212,255,1) 100%); padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block;">';
		$html .= '	Activation Now';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';

		$to 		= $email;
		$from 		= "info@wafeeq.com";
		$headers  = "Content-type: text/html; charset=utf-8 \r\n";
    	$headers .= "From: Wafeeq <info@wafeeq.com>\r\n";
		if (mail($email, $subject, $html, $headers))
		{
          	var_dump('working');
			return true;
		}else{
			return false;
		}
	}

	public static function activationSuccess($name , $email , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Activaction Account</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="'. IMAGE_LOGO .'" width="200" alt="" border="0" style="width:100%; max-width:200px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= "Welcome," .$name;
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
	
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		
		$html .= '<b>Congratulations! </b> Your account has been successfully registered and activated on Wafeeq website..';
		
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
	
		$html .= '<tr>';
		$html .= '<td align="center" class="ctaButton" style="background-color: #ef8022; padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px; max-width:200px;">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block; max-width:100px !important;">';
		$html .= ' Browse Course ';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
	
	
	
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';
	
		$to 		= "eng.reem.shwky@gmail.com";
		$from 		= "info@redolearning.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers 	.= "From: RedoLearning <info@redolearning.com>\r\n";
	
		SendAMail( "", $email , $subject , $html);
	
	}
	//

	public static function forgetpassword($name , $email , $password , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Recovery Your Password</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="https://wafeeq.com/img/email/user-welcome.png" width="600" alt="" border="0" style="width:100%; max-width:600px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h2 class="text" style="color:#000000; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:28px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:36px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Hi "' .$name. '"';
		$html .= '</h2>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Thanks for add a request for services. and we are created a new user in our website.';
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-left:20px;padding-right:20px;" class="containtTable ui-sortable">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableDescription">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:20px;" class="description">	';
		$html .= '<p class="text" style="color:#666666; font-family:\'Open Sans\', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; font-style:normal; letter-spacing:normal; line-height:22px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Your have a new password .';
		$html .= '</p>';
		$html .= "<p><b> New Password :- </b> ".$password."</p>";
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableButton">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-top:20px;padding-bottom:20px;">';
		$html .= '<table align="center" border="0" cellpadding="0" cellspacing="0">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" class="ctaButton" style="background-color: #ef8022; padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block;">';
		$html .= ' LOGIN NOW ';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';

		$to 		= $email;
		$from 		= "info@wafeeq.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers .= "From: Wafeeq <info@wafeeq.com>\r\n";

		SendAMail( "", $email , $subject , $html);
	}

	public static function subscribeCourse($name , $email , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Subscribe Course</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="'. IMAGE_LOGO .'" width="200" alt="" border="0" style="width:100%; max-width:200px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= "Welcome," .$name;
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
	
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		
		$html .= '<b>Congratulations! </b> Your course has been successfully subscribed and you can now enjoy the benefits of the training course.';
		
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
	
		$html .= '<tr>';
		$html .= '<td align="center" class="ctaButton" style="background-color: #ef8022; padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block; max-width:160px;">';
		$html .= ' Browse Course ';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
	
	
	
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';
	
		$to 		= "eng.reem.shwky@gmail.com";
		$from 		= "info@redolearning.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers 	.= "From: RedoLearning <info@redolearning.com>\r\n";
	
		SendAMail( "", $email , $subject , $html);
	
	}

	public static function completePayCourse($name , $email , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Subscribe Course</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="'. IMAGE_LOGO .'" width="200" alt="" border="0" style="width:100%; max-width:200px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= "Welcome," .$name;
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
	
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		
		$html .= '<b>Congratulations! </b> Your course has been successfully paid.';
		
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
	
		$html .= '<tr>';
		$html .= '<td align="center" class="ctaButton" style="">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block; max-width:160px; background-color: #ef8022; padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px">';
		$html .= ' Browse Transcations ';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
	
	
	
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';
	
		$to 		= "eng.reem.shwky@gmail.com";
		$from 		= "info@redolearning.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers 	.= "From: RedoLearning <info@redolearning.com>\r\n";
	
		SendAMail( "", $email , $subject , $html);
	
	}

	public static function forgetpasswordTeam($name , $email , $password , $subject , $link ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Recovery Your Password</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="https://wafeeq.com/img/email/user-welcome.png" width="600" alt="" border="0" style="width:100%; max-width:600px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h2 class="text" style="color:#000000; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:28px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:36px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Hi "' .$name. '"';
		$html .= '</h2>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= '<h4 class="text" style="color:#999999; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:24px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Thanks for add a request for services. and we are created a new user in our website.';
		$html .= '</h4>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-left:20px;padding-right:20px;" class="containtTable ui-sortable">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableDescription">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:20px;" class="description">	';
		$html .= '<p class="text" style="color:#666666; font-family:\'Open Sans\', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; font-style:normal; letter-spacing:normal; line-height:22px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Your have a new password .';
		$html .= '</p>';
		$html .= "<p><b> New Password :- </b> ".$password."</p>";
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableButton">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-top:20px;padding-bottom:20px;">';
		$html .= '<table align="center" border="0" cellpadding="0" cellspacing="0">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" class="ctaButton" style="background-color: #ef8022; padding-top:12px;padding-bottom:12px;padding-left:35px;padding-right:35px;border-radius:50px">';
		$html .= '<a class="text" href="'.$link.'" target="_blank" style="color:#FFFFFF; font-family:\'Poppins\', Helvetica, Arial, sans-serif; font-size:13px; font-weight:600; font-style:normal;letter-spacing:1px; line-height:20px; text-transform:uppercase; text-decoration:none; display:block;">';
		$html .= ' LOGIN NOW ';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td height="20" style="font-size:1px;line-height:1px;">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr><td align="center" valign="middle" style="padding-bottom:40px" class="emailRegards">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img mc:edit="signature" src="'. IMAGE_LOGO .'" alt="" width="150" border="0" style="width:100%; max-width:150px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';

		$to 		= $email;
		$from 		= "info@wafeeq.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers .= "From: Wafeeq <info@wafeeq.com>\r\n";

		SendAMail( "", $email , $subject , $html);
	}

	public static function sendMessageStudent($name , $email , $message , $subject ){
		$html = '';
		$html .='<html>';
		$html .='<head>';
		$html .='<title>Recovery Your Password</title>';
		$html .='</head>';
		$html .='<body style="text-align:center; background-color: #f9f9f9;">';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF;border-color:#E5E5E5; border-style:solid; border-width:0 1px 1px 1px;" width="100%" class="tableCard">';
		$html .= '<tbody><tr>';
		$html .= '<td height="3" style="background-color:#003CE5;font-size:1px;line-height:3px;" class="topBorder">&nbsp;</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom: 20px;" class="imgHero">';
		$html .= '<a href="'. URL_HOST_WEB .'" target="_blank" style="text-decoration:none;">';
		$html .= '<img src="https://wafeeq.com/img/email/user-welcome.png" width="600" alt="" border="0" style="width:100%; max-width:600px; height:auto; display:block;">';
		$html .= '</a>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:5px;padding-left:20px;padding-right:20px;" class="mainTitle">';
		$html .= '<h2 class="text" style="color:#000000; font-family:Poppins, Helvetica, Arial, sans-serif; font-size:28px; font-weight:500; font-style:normal; letter-spacing:normal; line-height:36px; text-transform:none; text-align:center; padding:0; margin:0">';
		$html .= 'Hi "' .$name. '"';
		$html .= '</h2>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td align="center" valign="top" style="padding-bottom:30px;padding-left:20px;padding-right:20px;" class="subTitle">';
		$html .= $message;
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '<table border="0" cellpadding="0" cellspacing="0" width="100%" class="tableButton">';
		$html .= '<tbody><tr>';
		$html .= '<td align="center" valign="top" style="padding-top:20px;padding-bottom:20px;">';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</tbody></table>';
		$html .='</body>';
		$html .='</html>';

		$to 		= $email;
		$from 		= "info@wafeeq.com";
		$headers  	= "Content-type: text/html; charset=utf-8 \r\n";
		$headers 	.= "From: Wafeeq <info@wafeeq.com>\r\n";

		SendAMail( "", $email , $subject , $html);
	}
	
}
?>
