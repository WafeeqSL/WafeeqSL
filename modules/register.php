<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$msg    = "";
$name           = "";           $phone      = "";
$email          = "";           $password   = "";
$gmail_auth_id  = "";           $twitter_auth_id    = "";
if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['register'] == "save" ){
        $name		        = strip_tags($_POST['name']);
        $lastname           = strip_tags($_POST['lastname']);
        $email		        = strip_tags($_POST['email']);
        $password	        = strip_tags($_POST['password']);

        if(!isset($name))               $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-14') ."</p>";
        else if(!isset($email))         $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-16') ."</p>";
        else if(!isset($password))      $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-17') ."</p>";
        else{
            $re_email       = $obj_db->get('users',"*",array('email',"=",$email));
            $count_email    = $re_email->count();
            if( $count_email > 0 ){
                $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-20') ."</p>";
            }
            else{
                $codeactivate =  Setting::RandomNumeric(6);
                $param = [
                    "name"              => $name,
                    "lastname"          => $lastname,
                    "mobile"            => "",
                    "email"             => $email,
                    "address"           => '',
                    "ip"                => $_SERVER['REMOTE_ADDR'],
                    "password"          => md5($password),
                    'image'			    => 'uploads/user/no-image.png',
                    'codeactivation'    => $codeactivate,
                    "is_active" 	    => "0",
                    "lang" 			    => $obj_lg->GETLANG(),
                    "gmail_auth_id"	    => $gmail_auth_id,
                    "twitter_auth_id"   => $twitter_auth_id,
                    "facebook"		    => "",          "whatsapp"          => "",
                    "twitter"		    => "",          "instagram"		    => "",
                ];

                $result = $obj_db->insert('users',$param);
                if($result == true){
                    $msg = "<p class='err_p' style='color:#00b330; text-align:center;'>" . $obj_lg->get('register-19') ."</p>";

                    //$r_email = email::activationCode($firstname." ".$lastname,
                    $r_email = email::activationCode($name." ".$lastname,
					
					$email,$codeactivate,
					"Activation Code" , URL_HOST_WEB.$obj_lg->GETLANG()."/register-code-activation/");
                    //header("Location: ".URL_HOST_WEB.$obj_lg->GETLANG()."/register-code-activation");
                    exit();
                }
            }
        }
    }
}

if(isset($_POST['save_gmail'])){	
	if($_POST['save_gmail'] && $_POST['login_gmail'] == "save_gmail" ){
		
		$name		        = strip_tags($_POST['given_name']);
		$gmail_auth_id 	    = (strip_tags($_POST['auth_id']));
		$email 	            = (strip_tags($_POST['gmail_email']));
		$gmail_profile 	    = (strip_tags($_POST['gmail_profile']));
        
        $result_login  = $obj_db->get('users',"*",array('gmail_auth_id',"=",$gmail_auth_id));
		if($result_login->count() > 0){
			$row = $result_login->first();

            $params 		= [ "lastlogin" => date("Y-m-d h:i:s") ];
            $result_update  = $obj_db->update('users', array("id" => $row->id ) ,$params );
			if($result_update == true){
                    $_SESSION['userdata_web'] = $row;
                    $url_dashboard            = URL_HOST_WEB;

                    if( isset($_SESSION['perv_lnk_login']) ){
                        header("Location: ".$_SESSION['perv_lnk_login']);
					exit();
                    }else{
                        header("Location: ".$url_dashboard.$obj_lg->GETLANG()."/home");
                        exit();
                    }
            }
                
        }else{
            $param = [
                "name"              => $name,
                "mobile"            => "",
                "email"             => $email,
                "address"           => '',
                "ip"                => $_SERVER['REMOTE_ADDR'],
                "password"          => Setting::RandomNumeric(6),
                'image'			    => $gmail_profile,
                'codeactivation'    => Setting::RandomNumeric(6),
                "is_active" 	    => "1",
                "lang" 			    => $obj_lg->GETLANG(),
                "gmail_auth_id"	    => $gmail_auth_id,
                "twitter_auth_id"	=> "",
                "facebook"		    => "",              "whatsapp"  => "",
                "twitter"		    => "",
                "instagram"		    => "",
            ];

            $result = $obj_db->insert('users',$param);
            $result_login  = $obj_db->get('users',"*",array('gmail_auth_id',"=",$gmail_auth_id));
            if($result_login->count() > 0){
                $row = $result_login->first();
                $params 		= [ "lastlogin" => date("Y-m-d h:i:s") ];
                $result_update  = $obj_db->update('users', array("id" => $row->id ) ,$params );
                if($result_update == true){
                    $_SESSION['userdata_web'] = $row;
                    $url_dashboard            = URL_HOST_WEB;

                    if( isset($_SESSION['perv_lnk_login']) ){
                        header("Location: ".$_SESSION['perv_lnk_login']);
                        exit();
                    }else{
                        header("Location: ".$url_dashboard.$obj_lg->GETLANG()."/home");
                        exit();
                    }
                }
            }
            //$msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('login-10') ."</p>";
        }
    }
}


if(isset($_POST['save_twitter'])){	
	if($_POST['save_twitter'] && $_POST['login_twitter'] == "save_twitter" ){
		
		$name		            = strip_tags($_POST['twitter_given_name']);
		$twitter_auth_id 	    = strip_tags($_POST['twitter_auth_id']);
		$email 	                = strip_tags($_POST['twitter_email']);
		$twitter_profile 	    = strip_tags($_POST['twitter_photoURL']);
        
        $result_login  = $obj_db->get('users',"*",array('twitter_auth_id',"=",$twitter_auth_id));
		if($result_login->count() > 0){
			$row = $result_login->first();

            $params 		= [ "lastlogin" => date("Y-m-d h:i:s") ];
            $result_update  = $obj_db->update('users', array("id" => $row->id ) ,$params );
			if($result_update == true){
                    $_SESSION['userdata_web'] = $row;
                    $url_dashboard            = URL_HOST_WEB;
                    
                    if( isset($_SESSION['perv_lnk_login']) ){
                        header("Location: ".$_SESSION['perv_lnk_login']);
					exit();
                    }else{
                        header("Location: ".$url_dashboard.$obj_lg->GETLANG()."/home");
                        exit();
                    }
                    
            }
                
        }else{
            $param = [
                "name"              => $name,
                "mobile"            => "",
                "email"             => $email,
                "address"           => '',
                "ip"                => $_SERVER['REMOTE_ADDR'],
                "password"          => Setting::RandomNumeric(6),
                'image'			    => $twitter_profile,
                'codeactivation'    => Setting::RandomNumeric(6),
                "is_active" 	    => "1",
                "lang" 			    => $obj_lg->GETLANG(),
                "twitter_auth_id"	=> $twitter_auth_id,
                "gmail_auth_id"     => "",          "whatsapp"  => "",
                "facebook"		    => "",
                "twitter"		    => "",
                "instagram"		    => "",
            ];

            $result = $obj_db->insert('users',$param);
            $result_login  = $obj_db->get('users',"*",array('twitter_auth_id',"=",$twitter_auth_id));
            if($result_login->count() > 0){
                $row = $result_login->first();
                $params 		= [ "lastlogin" => date("Y-m-d h:i:s") ];
                $result_update  = $obj_db->update('users', array("id" => $row->id ) ,$params );
                if($result_update == true){
                    $_SESSION['userdata_web'] = $row;
                    $url_dashboard            = URL_HOST_WEB;

                    
                    if( isset($_SESSION['perv_lnk_login']) ){
                        header("Location: ".$_SESSION['perv_lnk_login']);
                        exit();
                    }else{
                        header("Location: ".$url_dashboard.$obj_lg->GETLANG()."/home");
                        exit();
                    }
                    
                }
            }
            //$msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('login-10') ."</p>";
        }
    }
}


view::replace("[msg]", 	        $msg);
view::replace("[name]", 	    $name);
view::replace("[phone]", 	    $phone);
view::replace("[email]", 	    $email);
view::replace("[password]", 	$password);
view::replace("[pagename]",     $pagename);
view::display();
?>
