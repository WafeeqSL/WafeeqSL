<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$user_profile           = "img/user-ico.svg";
$user_name              = "";
$user_lastdate          = "";
$course_num             = "0";
$html_enrolled          = "";
$user_certificates_num  = "0";
$msg                    = "";
if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    $user_id            = $row_usr->id;
    $user_name          = $row_usr->name;
    $user_mobile        = $row_usr->mobile;
    $user_email         = $row_usr->email;
    $user_address       = $row_usr->address;
    $user_facebook      = $row_usr->facebook;
    $user_twitter       = $row_usr->twitter;
    $user_instagram     = $row_usr->instagram;
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;

    $user_lastdate      = $row_usr->lastlogin;

    $arr_trans                  = $obj_db->get('user_certification',"*",array('user_id',"=",$row_usr->id ));
    $user_transaction_num       = $arr_trans->count();

    $arr_course         = $obj_db->get('user_course',"*",array('user_id',"=",$row_usr->id ));
    $course_num         = $arr_course->count();
}else{
    $url_home            = URL_HOST_WEB;
    header("Location: ".$url_home.$obj_lg->GETLANG()."/home");
    exit();
}


if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['edit-profile'] == "save" ){
        $row_usr            = $_SESSION['userdata_web'];

        $user_id		    = $row_usr->id;
        $old_password		= strip_tags($_POST['old_password']);
        $new_password		= strip_tags($_POST['new_password']);
        $confirm_password	= strip_tags($_POST['confirm_password']);

        if(empty($old_password))               $msg =  "<p class='p_err'>"  .   $obj_lg->get('profile-change-password-18') ."</p>";
        else if(empty($new_password))          $msg =  "<p class='p_err'>"  .   $obj_lg->get('profile-change-password-19') ."</p>";
        else if(empty($confirm_password))      $msg =  "<p class='p_err' >" .   $obj_lg->get('profile-change-password-20') ."</p>";
        else if(md5( $old_password  ) != $row_usr->password)        $msg =  "<p class='p_err' >" . $obj_lg->get('profile-change-password-21') ."</p>";
        else if($new_password != $confirm_password)  $msg =  "<p class='p_err' >" . $obj_lg->get('profile-change-password-22') ."</p>";
        else{

                $param = [
                    "password"              => md5($new_password),
                    "lastlogin" => date("Y-m-d h:i:s")
                ];

                $result = $obj_db->update('users' , array("id" => $user_id ) ,$param);
                if($result == true){
                    $result_login   = $obj_db->get('users',"*",array('id',"=",$user_id));
                    $row            = $result_login->first();
                    $_SESSION['userdata_web'] = $row;
                    $msg = "<p class='p_err' style='color:#00b330; text-align:center;'>Saving data in your account</p>"; //" . $obj_lg->get('profile-change-password-19') ."
                }
        }
    }
}

view::replace("[user-profile]",             $user_profile );
view::replace("[user-name]",                $user_name );
view::replace("[user-mobile]",              $user_mobile );
view::replace("[user-email]",               $user_email );
view::replace("[user-address]",             $user_address );
view::replace("[user-facebook]",            $user_facebook );
view::replace("[user-twitter]",             $user_twitter );
view::replace("[user-instagram]",           $user_instagram );

view::replace("[user-last-date]",           $user_lastdate );
view::replace("[user-course-num]",          $course_num );
view::replace("[user-certificates-num]",    $user_certificates_num );
view::replace("[user-transaction-num]" ,    $user_transaction_num);
view::replace("[html_enrolled]",            $html_enrolled );
view::replace("[user-id]",                  $user_id );
view::replace("[msg]",                      $msg );
view::replace("[pagename]",                 $pagename);
//
view::display();
?>
