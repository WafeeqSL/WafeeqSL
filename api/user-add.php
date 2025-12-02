<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

function faTOen($string) {
    return strtr($string, array('۰'=>'0', '۱'=>'1', '۲'=>'2', '۳'=>'3', '۴'=>'4', '۵'=>'5', '۶'=>'6', '۷'=>'7', '۸'=>'8', '۹'=>'9', '٠'=>'0', '١'=>'1', '٢'=>'2', '٣'=>'3', '٤'=>'4', '٥'=>'5', '٦'=>'6', '٧'=>'7', '٨'=>'8', '٩'=>'9'));
}

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$admin_id		 = isset( $_POST["admin_id"] ) ? $_POST["admin_id"] : "0";
			$fname	     	 = $_POST["fname"];
			$lname	     	 = $_POST["lname"];
			$mobile	 	 	 = isset( $_POST["mobile"] ) ? $_POST["mobile"] : "";
			$address		 = isset( $_POST["address"] ) ? $_POST["address"] : "";
			$email		 	 = faTOen(strtolower($_POST["email"]));
			$password		 = $_POST["password"];
			$facebook		 = isset( $_POST["facebook"] ) 	? $_POST["facebook"] 	: "";
			$twitter		 = isset( $_POST["twitter"] )  	? $_POST["twitter"] 	: "";
			$whatapp		 = isset( $_POST["whatapp"] )  	? $_POST["whatapp"] 	: "";
			$lang		 	 = isset( $_POST["lang"] )  	? $_POST["lang"] 		: "ar";
			$codeactivation	= Setting::RandomNumeric(4);
			$gmail_auth_id	= isset( $_POST["gmail_auth_id"] )  ? $_POST["gmail_auth_id"] : "";

			$image = "uploads/user/no-image.png";
			if(!empty($_FILES['image']['tmp_name'] )){
				$uploaddir = '../uploads/user/';
				$fileimage  = basename($_FILES['image']['name']);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadfile)) {
				$image = "uploads/user/".$fileimage;
			  }
			}
			
			$params = [
				"fname" 			=> $fname,		"lname"	=> $lname,
				"mobile"			=> $mobile,
				"email" 			=> $email,
				"address" 			=> $address,
				"password" 			=> $password,
				"codeactivation"	=> $codeactivation,
				'image'			    => 'uploads/user/no-image.png',
				"ip" 				=> $_SERVER['REMOTE_ADDR'],
				"is_active" 		=> "0",
				"lang" 				=> $lang,
				'image'				=> $image,
				"gmail_auth_id"		=> $gmail_auth_id,
				"twitter_auth_id"	=> "",
				"facebook"		=> "",
				"twitter"		=> "",
				"instagram"		=> "",
			];
			
			$result = $db->insert('users',$params);
			$print_message = ($result == true) ? "success" : "ERR00000008";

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
