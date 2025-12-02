<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$name_en    = $obj_user->name_en;
$name_ar    = $obj_user->name_ar;
$mobile     = $obj_user->mobile;
$address    = $obj_user->address;
$email      = $obj_user->email;
$old_image  = $obj_user->image;

$msg = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['updatedate'] == "save" ){
      $name_en	   = strip_tags($_POST['name_en']);
      $name_ar	   = strip_tags($_POST['name_ar']);
      $mobile	     = strip_tags($_POST['mobile']);
      $address     = strip_tags($_POST['address']);
      $ip          = getIPAddress();
			$lang        = $obj_lg->GETLANG();
			$brower      = $_SERVER['HTTP_USER_AGENT'];
			$platform    = "web";
      $image       = strip_tags($_POST['old_image']);

      $dateupdated = date("Y-m-d h:i:s");
      if($mobile != $obj_user->mobile){
        $result_mobile  = $obj_db->get('teams',"*",array('mobile',"=", $mobile));
        $msg = ($result_mobile->count() > 0 ) ? $obj_lg->get("edit-30") : "";       
      }
      if($msg == ""){

        if (! ($_FILES['image']['name'] == "")){
          $path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/teams/");
          if($path == "error002"){
            $img_err = "The image you try to upload is too large try another one. err002";
            $path = "";
          }
          elseif($path == "error001"){
            $img_err = "The image you try to upload is not valid,try another one. err001";
            $path = "";
          }else{
            $image = str_replace("../","",$path) ;
          }
        }

          $params = [
            "name_en"       => $name_en,
            "name_ar"       => $name_ar,
            "mobile"         => $mobile,
            "address"       => $address,
            "image"		   		=> $image,
            //"ipaddress"     => $ip,
            //"platform"      => $platform,
            //"platform_info"   => $brower,
            "dateupdated"   => $dateupdated,
          ];
          $result_update  = $obj_db->update('teams', array("id" => $obj_user->id ) ,$params );
          if($result_update == true){
              $result_get  = $obj_db->get('teams',"*",array('id',"=", $obj_user->id));
              $row         = $result_get->first();
              $_SESSION['userdata_team'] = $row;
              $obj_user 		             = $_SESSION['userdata_team'];
              $msg = "<p class='p_agree'> ". $obj_lg->get('edit-22') ."</p>";
          }else{
              $msg = "<p class='err_p'> ". $obj_lg->get("edi-23") ."</p>";
          }
      }
  }
}


view::replace("[name_en]",  $name_en);
view::replace("[name_ar]",  $name_ar );
view::replace("[mobile]",   $mobile );
view::replace("[address]",  $address );
view::replace("[email]",    $email );
view::replace("[old_image]",    $old_image );
view::replace("[pagename]",    			$pagename);
view::replace("[msg]",      $msg );
view::display();
?>
