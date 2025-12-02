<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$ch_en    = ($obj_user->lang == "en") ? "checked" : "";
$ch_ar    = ($obj_user->lang == "ar") ? "checked" : "";


$msg = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['updatelang'] == "save" ){
      if(!empty($_POST['radio_en'])) {
        $lang     = "en";
        $ch_en    = "checked";
        $ch_ar    = "";
      }else if(!empty($_POST['radio_ar'])) {
        $lang     = "ar";
        $ch_en    = "";
        $ch_ar    = "checked";
      }
      else{
        $lang = "en";
      }

      $dateupdated = date("Y-m-d h:i:s");
      $params = [
        "lang"            => $lang,
        "dateupdated"     => $dateupdated,
      ];
      $result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
      if($result_update == true){
          $result_get  = $obj_db->get('teams',"*",array('id',"=", $obj_user->id));
          $row         = $result_get->first();
          $_SESSION['userdata_team'] = $row;
          $msg = "<p class='p_agree'>". $obj_lg->get('setting-language-8')."</p>";
      }else{
          $msg = "<p class='err_p'>".$obj_lg->get("setting-language-9")."</p>";
      }
  }
}


view::replace("[ch_en]",   $ch_en);
view::replace("[ch_ar]",   $ch_ar );
view::replace("[pagename]",    			$pagename);
view::replace("[msg]",     $msg );
view::display();
?>
