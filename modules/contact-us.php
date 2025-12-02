<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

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
view::replace("[pagename]",         $pagename);
view::replace("[contact-address]",      $address);
view::replace("[contact-email]",        $email);
view::replace("[contact-phone1]",       $phone_1);
view::replace("[contact-phone2]",       $phone_2);

view::display();
?>
