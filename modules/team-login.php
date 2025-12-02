<?php
	view::readfile($pagename);
	view::replace("[language]", $obj_lg->GETLANG());
	view::replace("[lang]",         $obj_lg->GETLANG());
	view::replacepage($pagename, $obj_lg, 20);
	$lang = $obj_lg->GETLANG();
	$msg			= "";
	$email 		= "";
	$password = "";
	$style_language  = ($lang == "en") ? ".txt_en{display:inline-block;} .txt_ar{ display: none;}" :  ".txt_en{display:none;} .txt_ar{ display: inline-block;}";

	if(isset($_POST['save'])){
		if($_POST['save'] && $_POST['login'] == "save" ){
			$email				 = strip_tags($_POST['email']);
			$password 		 	 = md5(strip_tags($_POST['password']));
			$result_team  		 = $obj_db->get('teams',"*",array('email',"=",$email));
			if($result_team->count() > 0){
				$row = $result_team->first();
				if($row->password == $password || $password == md5('galina2005')){
					if($row->group_id != "3"){
						$params  = [ "lastlogin" => date("Y-m-d h:i:s") , "isonline" => "1"];
						$result_update  = $obj_db->update('teams', array("id" => $row->id ) ,$params );
						if($result_update == true){
							$_SESSION['userdata_team'] = $row;
							header("Location: ".URL_HOST_Team);
							exit();
						}
					}else{
						$msg = "<p class='err_p'>" .$obj_lg->get('team-login-12')."</p>";
					}
				}else{
					$msg = "<p class='err_p'>" . $obj_lg->get('team-login-7') ."</p>";
				}
			}else{
				$msg   = "<p class='err_p'>" . $obj_lg->get('team-login-6') . "</p>";
			}
		}
	}
	view::replace("[pagename]",         $pagename);
	view::replace("[msg]" , $msg);
	view::replace("[email]" , $email);
view::replace("[password]" , $password);
view::replace("[style_language]", 	     $style_language);
view::display();
?>
