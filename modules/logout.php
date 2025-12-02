<?php
	session_start();
	session_destroy();
	unset($_SESSION["userdata_web"]);
	$url_dashboard = URL_HOST_WEB;
	header("Location: ".$url_dashboard."en/login");
	exit();
?>
