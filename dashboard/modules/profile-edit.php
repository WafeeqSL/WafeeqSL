<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$obj_user = $_SESSION['userdata_admin'];
$name     = $obj_user->name;
$phone    = $obj_user->phone;
$address  = $obj_user->address;
$email    = $obj_user->email;

$msg = "";
$msg_account = "";
$msg_pass = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['updatedate'] == "save" ){
      $msg      = $obj_lg->get('edit-21');
      $name	      = strip_tags($_POST['name']);
      $email	    = strip_tags($_POST['email']);
      $phone	    = strip_tags($_POST['phone']);
      $address    = strip_tags($_POST['address']);	    
	    
      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "name"         => $name,
        "email"        => $email,
        "phone"         => $phone,
        "address"       => $address,
        "dateupdated"   => $dateupdated,
      ];
      $result_update  = $obj_db->update('admins', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('admins',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata_admin'] = $row;
          $msg = "<p class='p_agree'>" .$obj_lg->get('edit-22')."</p>";
      }else{
          $msg = "<p class='p_err'>" .$obj_lg->get("edi-23")."</p>";
      }
  }
}

if(isset($_POST['saveaccount'])){
  if($_POST['saveaccount'] && $_POST['updateaccount'] == "save" ){
    $msg_account      = $obj_lg->get('edit-21');
    $email	     = strip_tags($_POST['email']);
    $aboutme	   = strip_tags($_POST['aboutme']);
    $dateupdated = date("Y-m-d h:i:s");
    $params = [
      "email"         => $email,
      "aboutme"       => $aboutme,
      "dateupdated"   => $dateupdated,
    ];
    $result_update  = $obj_db->update('users', array("id" => $obj_user->id ) ,$params );
    if($result_update == true){
        $result_get  = $obj_db->get('users',"*",array('id',"=", $obj_user->id));
        $row         = $result_get->first();
        $_SESSION['userdata'] = $row;
        $msg_account = $obj_lg->get('edit-22');
    }else{
        $msg_account = $obj_lg->get("edi-23");
    }
  }
}
if(isset($_POST['savepass'])){
  if($_POST['savepass'] && $_POST['updatepass'] == "save" ){
    $msg_pass           = $obj_lg->get('edit-21');
    $password	          = strip_tags($_POST['password']);
    $newpassword        = strip_tags($_POST['newpassword']);
    $confirmpassword    = strip_tags($_POST['confirmpassword']);

    if(empty($password)){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-24')."</p>";
    } else if(empty($newpassword)){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-25')."</p>";
    } else if(empty($confirmpassword)){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-26')."</p>";
    } else if(md5($password) == md5($newpassword)){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-27')."</p>";
    } else if(md5($password) != $obj_user->password){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-29')."</p>";
    } else if(md5($newpassword) != md5($confirmpassword)){
      $msg_pass = "<p class='p_err'>" . $obj_lg->get('edit-28')."</p>";
    } else{
      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "password"         => md5($newpassword),
        "dateupdated"      => $dateupdated,
      ];
      $result_update  = $obj_db->update('admins', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('admins',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata'] = $row;
          $msg_pass = "<p class='p_agree'>" .  $obj_lg->get('edit-22')."</p>";
      }else{
          $msg_pass = "<p class='p_err'>" . $obj_lg->get("edit-23")."</p>";
      }
  }
}
}
view::replace("[name]",             $name);
view::replace("[phone]",            $phone );
view::replace("[address]",          $address );
view::replace("[email]",            $email );
view::replace("[msg]",              $msg );
view::replace("[msg_account]",      $msg_account );
view::replace("[msg_pass]",         $msg_pass );
view::replace("[pagename]",    			$pagename);

view::display();
?>
