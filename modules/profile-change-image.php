<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$user_profile           = "img/user-ico.svg";
$user_name              = "";
$last_name              = "";
$user_lastdate          = "";
$course_num             = "0";
$html_enrolled          = "";
$user_certificates_num  = "0";
$msg                    = "";
$old_image  	= "";
if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    $user_id            = $row_usr->id;
    $user_name          = $row_usr->name;
    $last_name          = $row_usr->lastname;
    $user_mobile        = $row_usr->mobile;
    $user_email         = $row_usr->email;
    $user_address       = $row_usr->address;
    $user_facebook      = $row_usr->facebook;
    $user_twitter       = $row_usr->twitter;
    $user_instagram     = $row_usr->instagram;
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;
    $old_image          = $row_usr->image;

    $user_lastdate      = $row_usr->lastlogin;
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
        $user_id		    = $user_id;
        if (isset($_POST['old_image'])) {
            // Basic sanitization for storage
            $raw_image = trim($_POST['old_image']);
            
            // If it's a URL, validate it
            if (filter_var($raw_image, FILTER_VALIDATE_URL)) {
                $image = $raw_image;
            } 
            // If it's a local path, sanitize
            else {
                // Remove directory traversal attempts
                $image = basename($raw_image);
                // Allow only safe characters
                $image = preg_replace('/[^a-zA-Z0-9-_\.]/', '', $image);
            }
        }

        if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "uploads/users/");
			if($path == "error002"){
				$img_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image = str_replace("","",$path) ;
			}
		}    
                $param = [
                    "image"		   		=> $image,
                    "lastlogin" => date("Y-m-d h:i:s")
                ];

                $result = $obj_db->update('users' , array("id" => $user_id ) ,$param);
                if($result == true){
                    $user_profile = $image;
                    $result_login   = $obj_db->get('users',"*",array('id',"=",$user_id));
                    $row            = $result_login->first();
                    $_SESSION['userdata_web'] = $row;
                    $msg = "<p class='err_p' style='color:#00b330; text-align:center;'>Saving data in your account</p>"; //" . $obj_lg->get('profile-personal-19') ."
                }
        }
}
if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    
}


view::replace("[user-profile]",             $user_profile );
view::replace("[user-name]",                $user_name );
view::replace("[last-name]",                $last_name );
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
view::replace("[user-image]",               $old_image );
view::replace("[user-id]",                  $user_id );
view::replace("[msg]",                      $msg );
view::replace("[pagename]",                 $pagename);
//
view::display();
?>
