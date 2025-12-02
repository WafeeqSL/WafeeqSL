<?php
view::readfile("header");
view::replace("[language]",  $obj_lg->GETLANG());
view::replace("[lang]",  	 $obj_lg->GETLANG());
view::replacepage("header",  $obj_lg, 40);
view::replace("[url_web]", 	 URL_HOST_WEB );
$pageurl 			= "";
if(isset($_GET["url"])){
	$pageurl = str_replace("en/", "", $_GET["url"]);
	$pageurl = str_replace("ar/", "", $pageurl);
}

$div_notlogin = "display:none";
$div_login 	  = "display:none";
if(isset($_SESSION['userdata_web'])){
	$div_login 	  = "display:inline-block";
}else{
	$div_notlogin 	  = "display:inline-block";
}
/*
$obj_SESSION 	= ($_SESSION['userdata_web']);
$name			= $obj_SESSION->name;
*/
$html_cat		= '';
$res_cat        = $obj_db->get('categories',"*",array('id',">",0));
foreach($res_cat->results() as $row_cat)
{
	$name 		= ($obj_lg->GETLANG() == "en") ? $row_cat->name_en : $row_cat->name_ar;
	$html_cat	.= '<li><a class="dropdown-item" href="'.$obj_lg->GETLANG().'/courses/'.$row_cat->id .'">'.$name.'</a></li>';
}

$auto 		= ($obj_lg->GETLANG() == "en") ? "ml-auto" : "mr-auto";
$img_logo 	= ($obj_lg->GETLANG() == "en") ? "img/wafeeq-en.svg" : "img/wafeeq-ar.svg";

$lang        = $obj_lg->GETLANG();
$res_        = $obj_db->get('zoom',"*",array('id',">",0));
$row_metting = $res_->last();

$metting_name           = ($obj_lg->GETLANG() == "en") ? $row_metting->name_en : $row_metting->name_ar;
$metting_id             =  $row_metting->metting_id;
$metting_password       =  $row_metting->metting_password;
$metting_id             = preg_replace('/\s+/', '', $metting_id);

$url_meeting = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB . "en/zoom-details?" : URL_HOST_WEB."ar/zoom-details?";
$url_meeting_index = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB."en/zoom" : URL_HOST_WEB."ar/zoom";

$username = "";
if(isset($_SESSION['userdata_web'])){
    $row_usr         = $_SESSION['userdata_web'];
    $username        = $row_usr->name;
}
if(!isset($pagename)){
	$pagename = '';
}
view::replace("[page-class-name]",     $pagename );
view::replace("[metting_name]",         $metting_name 		);
view::replace("[metting_id]",           $metting_id 		);
view::replace("[metting_password]",     $metting_password 	);
view::replace("[auto]", 	    		$auto 				);

view::replace("[html_cat]",   			$html_cat			);
view::replace("[pageurl]",   			$pageurl			);
view::replace("[username]",  			$username			);
view::replace("[url_client]", 			URL_HOST_Client 	);
view::replace("[div_notlogin]", 		$div_notlogin 		);
view::replace("[div_login]", 			$div_login 			);
view::replace("[url-meeting]", 			$url_meeting 			);
view::replace("[url-meeting-index]", 	$url_meeting_index 			);
view::replace("[logo-image]", 			$img_logo 			);

$request_id 		= "";
if(isset( $_GET["url"])){
	$params 			= explode("/" , $_GET["url"]);
	if( $params[count($params) - 1] != $pagename){
		$request_id 		= "/".$params[count($params) - 1];
	}
	view::replace("[pagename]",    $pagename.$request_id);
}else{
	view::replace("[pagename]",    $pagename);
}
if($obj_lg->GETLANG() == "en"){
	$lang_url = 'ar';
	$lang_title = 'عربي';
}else{
	$lang_url = 'en';
	$lang_title = 'English';
}
view::replace("[lang_url]", 			$lang_url 			);
view::replace("[lang_title]", 			$lang_title 			);
view::display();
?>
