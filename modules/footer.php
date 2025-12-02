<?php
//$footer_logo = $obj_image->no_resize('img/Wafeeq.png');
$footer_logo 	= ($obj_lg->GETLANG() == "en") ? "img/wafeeq-en.svg" : "img/wafeeq-ar.svg";
view::readfile("footer");
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage("footer",     $obj_lg, 23);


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
view::replace("[lang]",                 $obj_lg->GETLANG());
view::replace("[pagename]",             $pagename);
view::replace("[setting-email]",        $email);
view::replace("[setting-phone1]",       $phone_1);
view::replace("[setting-address]",      $address);
view::replace("[footer_logo]",      $footer_logo);
view::replace("[setting-facebook]",     $facebook);
view::replace("[setting-twitter]",      $twitter);
view::replace("[setting-linkedin]",     $linkedin);
view::replace("[setting-instagram]",    $instagram);
view::replace("[setting-youtube]",      $youtube);
view::replace("[setting-snapchat]",     $snapchat);
view::replace("[setting-tiktok]",       $tiktok);
view::replace("[setting-whatsapp]",     $whatsapp);
view::display();
?>
