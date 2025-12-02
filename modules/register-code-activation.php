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
        
        $codeactiviation		   = strip_tags($_POST['codeactiviation']);

        $result_login  = $obj_db->get('users',"*",array('codeactivation',"=",$codeactiviation));
		if($result_login->count() > 0){
			$row       = $result_login->first();

            $firstname = $row->name;
            $lastname  = $row->lastname;
            $email     = $row->email;
            $params = [
              "is_active"			 => "1",
            ];
            $result  = $obj_db->update('users', array("codeactivation" => $codeactiviation ) ,$params);
            if($result == true){
                $_SESSION['userdata_web'] = $row;
                $r_email = email::activationSuccess($firstname." ".$lastname,
					$email,
					"Activation Success" , URL_HOST_WEB.$obj_lg->GETLANG()."/home/");
                    header("Location: ".   URL_HOST_WEB.$obj_lg->GETLANG()."/register-data");
                    exit();
            }else{
                $msg   = "<p class='p_err'>";
                $msg  .= "<span class='txt_en'>The email not correct</span>";
                $msg  .= "<span class='txt_ar'>البريد الالكتروني غير صحيح</span>";
                $msg  .= "</p>";
            }
        }else{
            $msg =  "<p class='err_p' style='color:#cb1d4d;'><span class='en'>Code activation is not correct</span><span class='ar'>الكود غير صحيح</span></p>";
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
