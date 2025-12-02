<?php
$params  = [ "lastlogin" => date("Y-m-d h:i:s") , "isonline" => "0"];
$result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
if($result_update == true){
	session_start();
	session_destroy();
	unset($_SESSION["userdata_team"]);
	header("Location: "."../../home");
	exit();
}
?>
