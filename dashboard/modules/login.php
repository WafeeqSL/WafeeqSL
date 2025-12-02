<?php
view::readfile("login");
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage("login", $obj_lg, 23);


$email 		= "";
$password 	= "";
$msg 		= "";

if(isset($_POST['save'])){
	$msg = "";
	if($_POST['save'] && $_POST['login'] == "save" ){
		
		$email		   = strip_tags($_POST['username']);
		$password 	   = md5(strip_tags($_POST['password']));

		$result_login  = $obj_db->get('admins',"*",array('username',"=",$email));
		if($result_login->count() > 0){
				$row = $result_login->first();
				if($row->password == $password){
					$params 		= [ "lastlogin" => date("Y-m-d h:i:s") ];
					$result_update  = $obj_db->update('admins', array("id" => $row->id ) ,$params );
					if($result_update == true){
						$_SESSION['userdata_admin'] = $row;
						$url_dashboard = URL_HOST_Dashboard;
						header("Location: ".$url_dashboard."ar/home");
						exit();
					}
				}else{
					$msg =  "<p class='err_p' style='color:#ff7272;'>" . $obj_lg->get('login-7') ."</p>";
				}
		}
	}
}
view::replace("[msg]" , 		$msg);
view::replace("[email]" , 		$email);
view::replace("[password]" , 	$password);
view::display();
?>
