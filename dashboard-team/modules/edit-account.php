<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$email          = $obj_user->email;
$brief_ar = $obj_user->brief_ar;
$brief_en = $obj_user->brief_en;
$msg_account    = "";
$msg_pass       = "";

if(isset($_POST['saveaccount'])){
  if($_POST['saveaccount'] && $_POST['updateaccount'] == "save" ){
    $msg_account      = $obj_lg->get('edit-21');
    $email	          = strip_tags($_POST['email']);
    if( $email != $obj_user->email ){
      $result_email  = $obj_db->get('teams',"*",array('email',"=", $email));
      $msg_account   = ($result_email->count() > 0 ) ? $obj_lg->get("edit-account-30") : "";
      if( $msg_account == "") {
        $params = [
          "email"           => $email,
          "dateupdated"     => date("Y-m-d h:i:s"),
        ];
        $result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
        if($result_update == true){
            $result_get  = $obj_db->get('teams',"*",array('id',"=", $obj_user->id));
            $row         = $result_get->first();
            $_SESSION['userdata_team'] = $row;
            $obj_user 		             = $_SESSION['userdata_team'];
            $msg_account = "<p class='p_agree'>". $obj_lg->get('edit-22')."</p>";
        }else{
            $msg_account = "<p class='p_err'>" . $obj_lg->get("edi-23") ."</p>";
        }
     }
    }else{
      $msg_account      =  "<p class='p_agree'>". $obj_lg->get('edit-22')."</p>";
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
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-24') ."</p>";
    } else if(empty($newpassword)){
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-25') ."</p>";
    } else if(empty($confirmpassword)){
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-26') ."</p>";
    } else if(md5($password) == md5($newpassword)){
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-27') ."</p>";
    } else if(md5($password) != $obj_user->password){
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-29') ."</p>";
    } else if(md5($newpassword) != md5($confirmpassword)){
      $msg_pass = "<p class='p_err'>". $obj_lg->get('edit-28') ."</p>";
    } else{
      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "password"         => md5($newpassword),
        "dateupdated"      => $dateupdated,
      ];
      $result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('teams',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata_team'] = $row;
          $obj_user 		             = $_SESSION['userdata_team'];
          $msg_pass = "<p class='p_agree'>". $obj_lg->get('edit-22')."</p>";
      }else{
          $msg_pass = "<p class='p_err'>". $obj_lg->get("edi-23")."</p>";
      }
  }
}
}

view::replace("[email]",            $email );
view::replace("[brief_ar]",       $brief_ar );
view::replace("[brief_en]",       $brief_en );

view::replace("[msg_account]",      $msg_account );
view::replace("[msg_pass]",         $msg_pass );
view::replace("[pagename]",    			$pagename);

view::display();
?>
