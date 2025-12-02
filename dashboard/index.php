<?php

session_start();
ob_start();
require_once("../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../includes/' . $class . '.php' );
});
/*
function __autoload($classname){
	require_once("../includes/".$classname.".php");
}
*/
$obj_lg 		= new language();
$obj_db 		= DB::getInstance();
$obj_user 	= "";

$pagename 	= "home";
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

if($pagename == "login"){
	require_once("modules/$pagename.php");
}
/*
else if(! isset($_SESSION['userdata_admin']) ){
	header("Location: ".$url_dashboard."ar/login");
}
*/
else {
	require_once("modules/head.php");
	$obj_user 	=  $_SESSION['userdata_admin'];
	require_once("modules/header.php");
	require_once("modules/$pagename.php");
	require_once("modules/footer.php");
}
?>
