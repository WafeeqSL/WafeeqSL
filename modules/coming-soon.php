<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
view::replace("[url_web]", 	 URL_HOST_WEB );
$pageurl 			= "";
if(isset($_GET["url"])){
	$pageurl = str_replace("en/", "", $_GET["url"]);
	$pageurl = str_replace("ar/", "",$pageurl);
}

$div_notlogin = "display:none";
$div_login 	  = "display:none";
if(isset($_SESSION['userdata_web'])){
	$div_login 	  = "display:inline-block";
}else{
	$div_notlogin 	  = "display:inline-block";
}
$auto = ($obj_lg->GETLANG() == "en") ? "ml-auto" : "mr-auto";


$lang        = $obj_lg->GETLANG();
$res_        = $obj_db->get('zoom',"*",array('id',">",0));
$row_metting = $res_->last();

$metting_name           = ($obj_lg->GETLANG() == "en") ? $row_metting->name_en : $row_metting->name_ar;
$metting_id             =  $row_metting->metting_id;
$metting_password       =  $row_metting->metting_password;
$metting_id             = preg_replace('/\s+/', '', $metting_id);

$url_meeting = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB . "en/zoom-details?" : URL_HOST_WEB."ar/zoom-details?";
$url_meeting_index = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB."en/zoom" : URL_HOST_WEB."ar/zoom";

$setting_arr = $_SESSION['wafeeq_setting'];
//print_r($setting_arr);
//echo "<pre />";

$email      = setting::getKeySetting($setting_arr , "email");
$phone_1    = setting::getKeySetting($setting_arr , "phone_1");
$phone_2    = setting::getKeySetting($setting_arr , "phone_2");
$address    = ($obj_lg->GETLANG() == "en") ? setting::getKeySetting($setting_arr , "address_en") : setting::getKeySetting($setting_arr , "address_ar");
$facebook   = setting::getKeySetting($setting_arr , "facebook");
$twitter    = setting::getKeySetting($setting_arr , "twitter");
$linkedin   = setting::getKeySetting($setting_arr , "linkedin");
$instagram  = setting::getKeySetting($setting_arr , "instagram");
$youtube    = setting::getKeySetting($setting_arr , "youtube");
$snapchat   = setting::getKeySetting($setting_arr , "snapchat");
$tiktok     = setting::getKeySetting($setting_arr , "tiktok");
$whatsapp   = setting::getKeySetting($setting_arr , "whatsapp");

//page_name
view::replace("[page_name]",            $pagename);
view::replace("[setting-email]",        $email);
view::replace("[setting-phone1]",       $phone_1);
view::replace("[setting-address]",      $address);
view::replace("[setting-facebook]",     $facebook);
view::replace("[setting-twitter]",      $twitter);
view::replace("[setting-linkedin]",     $linkedin);
view::replace("[setting-instagram]",    $instagram);
view::replace("[setting-youtube]",      $youtube);
view::replace("[setting-snapchat]",     $snapchat);
view::replace("[setting-tiktok]",       $tiktok);
view::replace("[setting-whatsapp]",     $whatsapp);

view::replace("[metting_name]",         $metting_name 		);
view::replace("[metting_id]",           $metting_id 		);
view::replace("[metting_password]",     $metting_password 	);
view::replace("[auto]", 	    		$auto 				);
view::replace("[pagename]",     		$pagename			);
view::replace("[pageurl]",   			$pageurl			);
view::replace("[url_client]", 			URL_HOST_Client 	);
view::replace("[url-meeting]", 			$url_meeting 			);
view::replace("[url-meeting-index]", 			$url_meeting_index 			);

view::display();
?>
