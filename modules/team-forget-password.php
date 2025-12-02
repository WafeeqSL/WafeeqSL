<?php
view::readfile("team-forget-password");
view::replace("[language]", 	$obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage("team-forget-password",  	$obj_lg, 20);

$lang       = $obj_lg->GETLANG();
$msg        = "";
$email      = "";
$password   = "";
$style_language  = ($lang == "en") ? ".txt_en{display:inline-block;} .txt_ar{ display: none;}" :  ".txt_en{display:none;} .txt_ar{ display: inline-block;}";
if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['login'] == "save" ){
		
		$email		   = strip_tags($_POST['email']);

        $result_login  = $obj_db->get('teams',"*",array('email',"=",$email));
		if($result_login->count() > 0){
			$row       = $result_login->first();

            $firstname      = $row->name_en;
            $newpassword = random(8);
            $params = [
              "password"			 => md5($newpassword),
            ];
            $result  = $obj_db->update('teams', array("email" => $email ) ,$params);
            if($result == true){
                
                $r_email = email::forgetpasswordTeam($firstname,
					$email,
                    $newpassword,
					"Forget Password" , URL_HOST_WEB.$obj_lg->GETLANG()."/team-login/");
                
                    $msg   = "<p class='p_agree'>";
                    $msg  .= "<span class='txt_en'>A new password has been sent to your email.</span>";
                    $msg  .= "<span class='txt_ar'>تم ارسال كلمه مرور جديد علي البريد الالكتروني الخاص بك</span>";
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
            $msg =  "<p class='p_err' style='color:#cb1d4d;'>" . $obj_lg->get('login-14') ."</p>";
        }
    }
}

view::replace("[msg]", 	         $msg);
view::replace("[email]", 	     $email);
view::replace("[password]", 	 $password);
view::replace("[lang]", 	     $lang);
view::replace("[style_language]", 	     $style_language);

view::display();
?>
