<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$msg    = "";
$name       = "";
$phone      = "";
$email      = "";
$password   = "";
$gmail_auth_id  = "";
if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['register'] == "save" ){
    $gender		        = (isset($_POST['gender'])) ? $_POST['gender'] : "male";
    $brithdate          = strip_tags($_POST['brithdate']);

    if(!isset($brithdate))  $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-data-8') ."</p>";
    else{

        $user_id    = 0;
        if(isset($_SESSION['userdata_web'])){
            $row        = $_SESSION['userdata_web'];
            $user_id    = $row->id;
        }

        $params = [
            "gender"         => $gender,
            "brithdate"      => $brithdate,
            "dateupdated"    => date("Y-m-d h:i:s"),
        ];

        $result = $obj_db->update('users' , array("id" => $user_id ) , $params); ;
        if($result == true){
            $msg = "<p class='err_p' style='color:#00b330; text-align:center;'>" . $obj_lg->get('register-data-9') ."</p>";
            header("Location: ".URL_HOST_WEB.$obj_lg->GETLANG()."/register-categories");
            exit();
        }
    }
}
}

view::replace("[msg]", 	        $msg);
view::replace("[name]", 	    $name);
view::replace("[phone]", 	    $phone);
view::replace("[email]", 	    $email);
view::replace("[password]", 	$password);
view::replace("[pagename]",     $pagename);
view::display();
?>
