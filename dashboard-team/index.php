<?php
session_start();
ob_start();

if($_SESSION['userdata_team'] == ""){
	header("Location: "."http://$_SERVER[HTTP_HOST]/wafeeq/team-login");
	exit();
}

require_once("../includes/setting.php");
spl_autoload_register(function ($class_name) {
    include "../includes/".$class_name.".php"; 
});

$adminid_val  		= "1";
$financialid_val	= "6";
$obj_lg 			= new language();
$obj_db 			= DB::getInstance();
$obj_user 			= $_SESSION['userdata_team'];

$re_ser 		  	= $obj_db->get('categories',"*",array('id',">",0));
$obj_categories 	= $re_ser->results();

$pagename = "home";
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

// Validate page name to prevent loading non-PHP files
// Also block static asset requests that shouldn't be processed by PHP
if(!preg_match('/^[a-zA-Z0-9_-]+$/', $pagename) ||
   !file_exists("modules/$pagename.php") ||
   preg_match('/\.(png|jpg|jpeg|gif|css|js|map|svg|ico|woff|ttf)$/i', $pagename)) {
	error_log("ROUTER DEBUG: Invalid pagename requested: $pagename");
	$pagename = "home";
} else {
	error_log("ROUTER DEBUG: Loading valid page: $pagename");
}

require_once("modules/header.php");
require_once("modules/$pagename.php");
require_once("modules/footer.php");
?>
