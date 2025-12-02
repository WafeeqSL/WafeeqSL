<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
ob_start();

require_once("includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "includes/".$class_name.".php"; 
});
$obj_log = new Log();
$obj_lg 		= new language();
$obj_browser = new Browser();
$obj_db 		= DB::getInstance();
$obj_user 		= "";
$obj_image = new Image();
$is_coming_soon = "0";

if(!isset($_SESSION['wafeeq_setting'])){
	$re_setting  				= $obj_db->get('setting',"*",array('id',">","0"));
	$_SESSION['wafeeq_setting'] = $re_setting->results();
	$row_coming					= $obj_db->get('setting',"*",array('id',"=","17"));
	$row 						= $row_coming->first();
	$is_coming_soon 			= $row->content;
}
if(!isset($_SESSION['wafeeq_list'])){
	$_SESSION['wafeeq_list'] = array(
		"arr_courses"		=> [],
		"arr_teams"			=> [],
		"arr_users"			=> [],
	);
	$arr_course = $obj_db->get('courses',"*",array('id',">","0"));
	$_SESSION['wafeeq_list']["arr_courses"] = $arr_course->results();

	$arr_teams = $obj_db->get('teams',"*",array('id',">","0"));
	$_SESSION['wafeeq_list']["arr_teams"] = $arr_teams->results();

	$arr_users = $obj_db->get('users',"*",array('id',">","0"));
	$_SESSION['wafeeq_list']["arr_users"] = $arr_users->results();
}

$pagename = ($is_coming_soon == "1") ? "coming-soon": "home";
if(isset($_GET["url"])  ){
	$params = explode("/" , $_GET["url"]);
	if(count($params) == 2){
	  if( ($params[0] == "en" || $params[0] == "ar" ) && $params[1] == ""){
			$pagename = "home";
		}else{
			$pagename = $params[1];
		}
	}else if(count($params) > 2){
		$pagename = $params[1];
	}
	else{
		$pagename = $params[0];
	}
}


if($pagename == "dashboard"){
	header("Location: ".URL_HOST_Dashboard .$obj_lg->GETLANG()."/login");
}
else if($pagename == "team-login" || $pagename == "team-register" || $pagename == "team-forget-password"){
	require_once("modules/header-forms.php");
	require_once("modules/".$pagename.".php");
}
else if($pagename == "coming-soon" || $pagename == "coming-soon "){
	require_once("modules/head.php");
	require_once("modules/".$pagename.".php"); // ".$pagename."
}else{
	require_once("modules/head.php");
	require_once("modules/header.php");
	require_once("modules/".$pagename.".php"); // ".$pagename."
	require_once("modules/footer.php");
}

?>
