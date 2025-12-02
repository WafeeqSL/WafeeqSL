<?php
header ('Content-Type: text/html; charset=UTF-8');
//echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

function SendAMail( $name , $email, $subject , $message){
    
$mail = new PHPMailer(true);
try {
$mail->isSMTP();
$mail->SMTPDebug = false;
$mail->Host     = 'smtp.hostinger.com';
$mail->Username = 'info@wafeeq.com';
$mail->Password = 'waqsen-dysror-gYzry2';
$mail->Port = 587; 
$mail->SMTPAuth = true;
$mail->IsSendmail();
$mail->setFrom('info@wafeeq.com',    'Wafeeq Website');
$mail->addReplyTo('info@wafeeq.com', 'Wafeeq Website');
$mail->addAddress($email, '');
//$mail->Subject = $subject;//'Checking if PHPMailer works'; 
$mail->Subject = mb_convert_encoding($subject, "UTF-8", "auto");
$mail->msgHTML(file_get_contents('../contents.html'), __DIR__); 
$mail->Body = $message; //'This is just a plain text message body .........';
//$mail->addCustomHeader("Content-type", "text/html; charset=UTF-8");
$mail->CharSet = 'UTF-8';
 
if (!$mail->send()) {
    echo 'Mailer Error: ' . $mail->ErrorInfo;
    return false;
} else { 
    echo 'The email message was sent! <br/>'; 
    return true;
}
}catch (phpmailerException $e) {
	echo $e->errorMessage();
}
}

?>