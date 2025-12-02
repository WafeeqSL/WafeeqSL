<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$user_profile           = "img/user-ico.svg";
$user_name              = "";           $user_country_code = "eg";
$last_name              = "";           $user_country      = "eg";
$user_lastdate          = "";           $msg_social        = "";
$course_num             = "0";          $age_id            = "1";
$html_enrolled          = "";
$user_certificates_num  = "0";
$msg                    = "";
if(isset($_SESSION['userdata_web'])){
    $row_usr             = $_SESSION['userdata_web'];
    $user_id             = $row_usr->id;
    $user_name           = $row_usr->name;
    $last_name           = $row_usr->lastname;
    $user_mobile         = $row_usr->mobile;
    $user_email          = $row_usr->email;
    $user_address        = $row_usr->address;
    $user_facebook       = $row_usr->facebook;
    $user_twitter        = $row_usr->twitter;
    $user_instagram      = $row_usr->instagram;
    $user_country_code   = $row_usr->country_code;
    $user_country        = $row_usr->country;
    $user_lastdate       = $row_usr->lastlogin;
    $age_id              = $row_usr->age_id;
    $user_whatsapp       = $row_usr->whatsapp;
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;

    $arr_trans                  = $obj_db->get('user_certification',"*",array('user_id',"=",$row_usr->id ));
    $user_transaction_num       = $arr_trans->count();

    $arr_course         = $obj_db->get('user_course',"*",array('user_id',"=",$row_usr->id ));
    $course_num         = $arr_course->count();
    if($course_num > 0){
    }
    
}else{
    $url_home            = URL_HOST_WEB;
    header("Location: ".$url_home.$obj_lg->GETLANG()."/home");
    exit();
}


if(isset($_POST['save'])){
	if($_POST['save'] && $_POST['edit-profile'] == "save" ){
        
        $user_id		    = strip_tags($_POST['user_id']);
        $name		        = strip_tags($_POST['name']);
        $last_name          = strip_tags($_POST['last_name']);
        $email		        = strip_tags($_POST['email']);
        $mobile	            = strip_tags($_POST['mobile']);
        $address	        = strip_tags($_POST['address']);
        $country_code       = strip_tags($_POST['country_code']);
        $country            = strip_tags($_POST['country']);
        $age_id             = strip_tags($_POST['ages']);


        if(!isset($name))             $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('profile-personal-14') ."</p>";
        else if(!isset($email))       $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('profile-personal-16') ."</p>";
        else if(!isset($mobile))      $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('profile-personal-17') ."</p>";
        else{
            $re_email       = $obj_db->get('users',"*",array('email',"=",$email));
            $count_email    = $re_email->count();
            $user_row_email = $re_email->first();
            if( $count_email > 0  && $user_row_email->id != $user_id){
                $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-20') ."</p>";
            }
            else{
                
                $param = [
                    "name"              => $name,
                    "lastname"          => $last_name,                  'country'   => $country,
                    "country_code"      => $country_code,               "mobile"    => $mobile,
                    "email"             => $email,                      "address"   => $address,
                    "ip"                => $_SERVER['REMOTE_ADDR'],     "age_id"    => $age_id,
                    "lastlogin"         => date("Y-m-d h:i:s")
                ];

                $result = $obj_db->update('users' , array("id" => $user_id ) ,$param);
                if($result == true){
                    $result_login   = $obj_db->get('users',"*",array('id',"=",$user_id));
                    $row            = $result_login->first();
                    $_SESSION['userdata_web'] = $row;
                    $user_name          = $row->name;
                    $last_name          = $row->lastname;
                    $user_mobile        = $row->mobile;
                    $user_country_code  = $row->country_code;
                    $user_country       = $row->country;
                    $msg = "<p class='err_p' style='color:#00b330; text-align:center;'>Saving data in your account</p>"; //" . $obj_lg->get('profile-personal-19') ."
                }
            }
        }
    }
}

if(isset($_POST['save_social'])){
	if($_POST['save_social'] && $_POST['edit-profile-social'] == "save_social" ){
        
      
        $whatsapp	        = strip_tags($_POST['whatsapp']);
        $facebook	        = strip_tags($_POST['facebook']);
        $twitter	        = strip_tags($_POST['twitter']);
        $instagram	        = strip_tags($_POST['instagram']);
        $param = [
            "whatsapp"		    => $whatsapp,
            "facebook"		    => $facebook,
            "twitter"		    => $twitter,
            "instagram"		    => $instagram,
            "lastlogin"         => date("Y-m-d h:i:s")
        ];

                $result = $obj_db->update('users' , array("id" => $user_id ) ,$param);
                if($result == true){
                    $result_login   = $obj_db->get('users',"*",array('id',"=",$user_id));
                    $row            = $result_login->first();
                    $_SESSION['userdata_web'] = $row;
                    $user_facebook      = $row->facebook;
                    $user_twitter       = $row->twitter;
                    $user_instagram     = $row->instagram;
                    $user_whatsapp      = $row->whatsapp;
                    $msg_social = "<p class='err_p' style='color:#00b330; text-align:center;'>Saving data in your account</p>"; //" . $obj_lg->get('profile-personal-19') ."
                }
            
    }
}


$html_ages 	    = "";
$res_ages      = $obj_db->get('ages',"*",array('id',">",0));
foreach( $res_ages->results() as $line){
	$name	  	 =  ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
	$selected 	 =  ($age_id == $line->id) ? "selected='selected'" : "";
  	$html_ages  .=  "<option value='".$line->id."' ".$selected."> $name </option>";
}

view::replace("[user-whatsapp]",            $user_whatsapp );
view::replace("[user-profile]",             $user_profile );
view::replace("[user-name]",                $user_name );
view::replace("[last-name]",                $last_name );
view::replace("[user-mobile]",              $user_mobile );
view::replace("[user-email]",               $user_email );
view::replace("[user-address]",             $user_address );
view::replace("[user-facebook]",            $user_facebook );
view::replace("[user-twitter]",             $user_twitter );
view::replace("[user-instagram]",           $user_instagram );
view::replace("[user-country-code]",        $user_country_code );
view::replace("[user-country]",             $user_country );
view::replace("[msg-social]",               $msg_social );
view::replace("[html_ages]",                $html_ages );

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
