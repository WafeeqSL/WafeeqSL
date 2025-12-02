<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$ch_notify    = ($obj_user->isnotify_email == "1") ? "checked" : "";


$msg = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['updatelang'] == "save" ){
      if(!empty($_POST['radio_notify'])) {
        $isnotify_email = "1";
        $ch_notify      = "checked";
      }
      else{
        $isnotify_email = "0";
      }

      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "isnotify_email"  => $isnotify_email,
        "dateupdated"     => $dateupdated,
      ];
      $result_update  = $obj_db->update('users', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('users',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata'] = $row;
          $msg = "<p class='p_agree'>". $obj_lg->get('setting-notification-8')."</p>";
      }else{
          $msg = "<p class='err_p'>".$obj_lg->get("setting-notification-9")."</p>";
      }
  }
}


view::replace("[ch_notify]",   $ch_notify);
view::replace("[pagename]",    			$pagename);
view::replace("[msg]",     $msg );
view::display();
?>
