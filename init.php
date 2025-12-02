<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
ob_start();
header("cache-control: no-cache");
header('Access-Control-Allow-Origin: *');
require_once("includes/SendMessage.php");
require_once("includes/setting.php");
require_once("includes/DB.php");
require_once("includes/Search.php");
require_once("includes/email.php");
?>
