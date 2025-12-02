<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$lang        = $obj_lg->GETLANG();
$res_        = $obj_db->get('zoom',"*",array('id',">",0));
$row_metting = $res_->last();

$metting_name           = ($obj_lg->GETLANG() == "en") ? $row_metting->name_en : $row_metting->name_ar;
$metting_id             =  $row_metting->metting_id;
$metting_password       =  $row_metting->metting_password;
$metting_id             = preg_replace('/\s+/', '', $metting_id);

$url_meeting        = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB . "en/zoom-details?" : URL_HOST_WEB."en/zoom-details?";
$url_meeting_index  = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB."en/zoom" : URL_HOST_WEB."en/zoom";

view::replace("[metting_name]",         $metting_name );
view::replace("[metting_id]",           $metting_id );
view::replace("[metting_password]",     $metting_password );
view::replace("[url-meeting]", 			$url_meeting 			);
view::replace("[url-meeting-index]", 			$url_meeting_index 			);
view::replace("[pagename]",         $pagename);
view::display();
?>
