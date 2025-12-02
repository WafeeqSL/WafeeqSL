<?php
view::readfile("login");
view::replace("[language]", 	$obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage("login",  	$obj_lg, 20);

$lang       = $obj_lg->GETLANG();
$msg        = "";
$email      = "";
$password   = "";
var_dump($_POST);

if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['login'] == "save" ){
		
		$email		   = strip_tags($_POST['email']);
		$password 	   = md5(strip_tags($_POST['password']));

        $result_login  = $obj_db->get('users',"*",array('email',"=",$email));
		if($result_login->count() > 0){
			$row = $result_login->first();

            if($row->password == $password){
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
                $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('login-14') ."</p>";
            }
        }else{
            $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('login-14') ."</p>";
        }
    }
}

if(isset($_POST['save_gmail']) && $_POST['login_gmail'] == "save_gmail") {
    
    // === CORRECT GOOGLE FIELD NAMES ===
    $gmail_auth_id = trim(strip_tags($_POST['auth_id'] ?? ''));           // THIS IS THE REAL GOOGLE ID
    $name          = trim(strip_tags($_POST['given_name'] ?? $_POST['name'] ?? 'User'));
    $email         = trim(strtolower(strip_tags($_POST['gmail_email'] ?? '')));
    $gmail_profile = trim(strip_tags($_POST['picture'] ?? 'uploads/user/no-image.png'));

    // Debug: remove this after testing
    // error_log("GOOGLE LOGIN DATA: " . print_r($_POST, true));

    if(empty($gmail_auth_id) || empty($email)) {
        $msg = "<p class='err_p' style='color:#cb1d4d;'>Google login failed: missing data.</p>";
    } else {

        // 1. Try login by gmail_auth_id (sub)
        $user = $obj_db->get('users', "*", ['gmail_auth_id', '=', $gmail_auth_id]);
        
        if($user->count() > 0) {
            // Existing Google user → login
            $row = $user->first();
        } else {
            // 2. Not found by Google ID → check by email (link account)
            $user_by_email = $obj_db->get('users', "*", ['email', '=', $email]);
            if($user_by_email->count() > 0) {
                // Link Google to existing account
                $row = $user_by_email->first();
                $obj_db->update('users', ['id' => $row->id], [
                    'gmail_auth_id' => $gmail_auth_id,
                    'image' => $gmail_profile
                ]);
            } else {
                // 3. Brand new user → create
                $random_pass = Setting::RandomNumeric(8);
                $param = [
                    "name"           => $name,
                    "lastname"       => "",
                    "mobile"         => "",
                    "email"          => $email,
                    "address"        => '',
                    "ip"             => $_SERVER['REMOTE_ADDR'],
                    "password"       => md5($random_pass),
                    'image'          => $gmail_profile,
                    'codeactivation' => Setting::RandomNumeric(6),
                    "is_active"      => "1",
                    "lang"           => $obj_lg->GETLANG(),
                    "gmail_auth_id"  => $gmail_auth_id,
                    "twitter_auth_id"=> "",
                    "facebook"       => "", "whatsapp" => "",
                    "twitter"        => "", "instagram" => ""
                ];
                $insert_result = $obj_db->insert('users', $param);
                if(!$insert_result) {
                    error_log("Google insert failed: " . print_r($obj_db->error(), true));
                    $msg = "<p class='err_p' style='color:#cb1d4d;'>Registration failed. Try again.</p>";
                    view::replace("[msg]", $msg);
                    view::display();
                    exit();
                }
            }
            // Re-fetch the user after insert or link
            $user = $obj_db->get('users', "*", ['gmail_auth_id', '=', $gmail_auth_id]);
            $row = $user->first();
        }

        // === FINAL LOGIN ===
        $obj_db->update('users', ['id' => $row->id], ['lastlogin' => date("Y-m-d H:i:s")]);
        $_SESSION['userdata_web'] = $row;

        $redirect = $_SESSION['perv_lnk_login'] ?? URL_HOST_WEB . $obj_lg->GETLANG() . "/home";
        unset($_SESSION['perv_lnk_login']);
        header("Location: $redirect");
        exit();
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
                "lastname"          => "",
                "email"             => $email,
                "address"           => '',
                "ip"                => $_SERVER['REMOTE_ADDR'],
                "password"          => Setting::RandomNumeric(6),
                'image'			    => $twitter_profile,
                'codeactivation'    => Setting::RandomNumeric(6),
                "is_active" 	    => "1",
                "lang" 			    => $obj_lg->GETLANG(),
                "twitter_auth_id"	=> $twitter_auth_id,
                "gmail_auth_id"     => "",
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
view::replace("[msg]", 	         $msg);
view::replace("[email]", 	     $email);
view::replace("[password]", 	 $password);
view::replace("[lang]", 	     $lang);
/*



view::replace("[html_data_article]", 	  $html_data_article);
view::replace("[count_data_service]", 	$count_data);
*/
view::display();
?>
