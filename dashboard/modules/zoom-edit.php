<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$metting_id	= "";	$metting_password = "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$metting_id   	= strip_tags($_POST['metting_id']);
		$metting_password   	= strip_tags($_POST['metting_password']);
		/*
		$image      	= "";

		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/zoom/");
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
		*/

	    $params = [
        	"name_en"      			=> $name_en,
        	"name_ar"      			=> $name_ar,
			"metting_id"	  	 	=> $metting_id,
			"metting_password"		=> $metting_password,
	    ];

		$result     = $obj_db->update('zoom' , array("id" => $request_id ) , $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('zoom-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('zoom-add-11') ."</label>";
		$msg_loading  	 = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('general-5').$obj_lg->get('zoom-add-10').$obj_lg->get("general-6") ."</label>" : '<label class="alert alert-danger">' .$obj_lg->get('zoom-add-11') ."</label>";
		
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}

$row    = $obj_db->get('zoom',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $metting_id      	= $row->metting_id;
  $metting_password      	= $row->metting_password;
  $isactive			= $row->is_active;
}

$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";



view::replace("[name_en]",     		$name_en);
view::replace("[name_ar]",     		$name_ar);
view::replace("[metting_id]",     	$metting_id);
view::replace("[metting_password]",     $metting_password);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[msg]",         		$msg);
view::replace("[img_err]",     		$img_err);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::display();
?>
