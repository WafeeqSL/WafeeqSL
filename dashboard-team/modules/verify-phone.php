<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$phone_number = $obj_user->phone;


$msg = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['updatelang'] == "save" ){
      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "phone_isverify"   => "1",
        "dateupdated"     => $dateupdated,
      ];
      $result_update  = $obj_db->update('users', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('users',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata'] = $row;
          $msg = "<p class='p_agree'>". $obj_lg->get('setting-language-8')."</p>";
      }else{
          $msg = "<p class='err_p'>".$obj_lg->get("setting-language-9")."</p>";
      }
  }
}


view::replace("[phone_number]",   $phone_number);
view::replace("[pagename]",    			$pagename);
view::replace("[msg]",     $msg );
view::display();
?>
