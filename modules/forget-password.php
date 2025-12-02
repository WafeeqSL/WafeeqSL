<?php
view::readfile("forget-password");
view::replace("[language]", 	$obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage("forget-password",  	$obj_lg, 20);

$lang       = $obj_lg->GETLANG();
$msg        = "";
$email      = "";
$password   = "";
if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['login'] == "save" ){
		
		$email		   = strip_tags($_POST['email']);

        $result_login  = $obj_db->get('users',"*",array('email',"=",$email));
		if($result_login->count() > 0){
			$row       = $result_login->first();

            $firstname = $row->name;
            $lastname  = $row->lastname;
            $newpassword = random(8);
            $params = [
              "password"			 => md5($newpassword),
            ];
            $result  = $obj_db->update('users', array("email" => $email ) ,$params);
            if($result == true){
                
                $r_email = email::forgetpassword($firstname." ".$lastname,
					$email,
                    $newpassword,
					"Forget Password" , URL_HOST_WEB.$obj_lg->GETLANG()."/login/");
                
                    $msg   = "<p class='p_agree'>";
                    $msg  .= "<span class='en'>A new password has been sent to your email.</span>";
                    $msg  .= "<span class='ar'>تم ارسال كلمه مرور جديد علي البريد الالكتروني الخاص بك</span>";
                    $msg  .= "</p>";
                  
            }else{
                $msg   = "<p class='p_err'>";
                $msg  .= "<span class='txt_en'>The email not correct</span>";
                $msg  .= "<span class='txt_ar'>البريد الالكتروني غير صحيح</span>";
                $msg  .= "</p>";
                //header("Location: ".$url_dashboard.$obj_lg->GETLANG()."/home");
                //exit();
            }
        }else{
            $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('login-14') ."</p>";
        }
    }
}

view::replace("[msg]", 	         $msg);
view::replace("[email]", 	     $email);
view::replace("[password]", 	 $password);
view::replace("[lang]", 	     $lang);
view::display();
?>
