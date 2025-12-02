<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
//$service_id     = $obj_user->service_id;
$job_en         = $obj_user->job_en;
$job_ar         = $obj_user->job_ar;
$brief_en       = $obj_user->brief_en;
$brief_ar       = $obj_user->brief_ar;

/*
$html_categories 	 = "";
$result_categories = $obj_db->get('categories',"*",array('id',">",0));
foreach( $result_categories->results() as $line){
  $name     = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  $selected = ($line->id == $service_id) ? "selected" : "";
  $html_categories .= "<option value='".$line->id."' $selected> $name </option>";
}
*/
$msg = "";
$msg_account = "";
$msg_pass = "";

if(isset($_POST['saveaccount'])){
  if($_POST['saveaccount'] && $_POST['updateaccount'] == "save" ){
    $msg               = $obj_lg->get('edit-21');
    //$service_id    	   = strip_tags($_POST['service']);
    $brief_en	         = strip_tags($_POST['brief_en']);
    $brief_ar	         = strip_tags($_POST['brief_ar']);
    $job_en	           = strip_tags($_POST['job_en']);
    $job_ar	           = strip_tags($_POST['job_ar']);
    $dateupdated       = date("Y-m-d h:i:s");
    $params = [
     // "service_id"           => $service_id,
      "job_en"          => $job_en,
      "job_ar"          => $job_ar,
      "brief_en"       => $brief_en,
      "brief_ar"       => $brief_ar,
      "dateupdated"          => $dateupdated,
    ];
    $result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
    if($result_update == true){
        $result_get  = $obj_db->get('teams',"*",array('id',"=", $obj_user->id));
        $row         = $result_get->first();
        $_SESSION['userdata_team'] = $row;
        $obj_user 		             = $_SESSION['userdata_team'];
        $msg = "<p class='p_agree'>". $obj_lg->get('edit-22'). "</p>";
    }else{
        $msg = "<p class='p_err'>" . $obj_lg->get("edi-23"). "</p>";
    }
  }
}

view::replace("[job_en]",    $job_en );
view::replace("[job_ar]",    $job_ar );
view::replace("[brief_en]", $brief_en);
view::replace("[brief_ar]", $brief_ar);

view::replace("[msg]", $msg );
//view::replace("[html_categories]", $html_categories );
view::replace("[pagename]",    			$pagename);

view::display();
?>
