<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id  = strip_tags($_POST['id']);
		$key     	 = strip_tags($_POST['key']);
		$image_en    = strip_tags($_POST['old_image_en']);
		$image_ar    = strip_tags ( $_POST['old_image_ar']);
 		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		

		if(!empty($_FILES['image_en']['tmp_name'] )){
			$uploaddir = '../uploads/tooltips/';
			$fileimage  = $key."-en.gif"; //basename($_FILES['image_en']['name']);
			$uploadfile = $uploaddir .$fileimage;
			if (move_uploaded_file($_FILES['image_en']['tmp_name'], $uploadfile)) {
				$image_en = "uploads/tooltips/".$fileimage;
			}
		}

		if(!empty($_FILES['image_ar']['tmp_name'] )){
			$uploaddir = '../uploads/tooltips/';
			$fileimage  = $key."-ar.gif";
			$uploadfile = $uploaddir .$fileimage;
			if (move_uploaded_file($_FILES['image_ar']['tmp_name'], $uploadfile)) {
				$image_ar = "uploads/tooltips/".$fileimage;
			}
		}

	    $params = [
			"image_en"		   	=> $image_en,
			"image_ar"		   	=> $image_ar,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('sign_language', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('sign-language-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('sign-language-edit-11') . "</label>";

	}
}


$row    = $obj_db->get('sign_language',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $key      		= $row->key;
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $old_image_en    	= $row->image_en;
  $old_image_ar    	= $row->image_ar;
}

view::replace("[request_id]",   $request_id);
view::replace("[key]",      	$key);
view::replace("[old_image_ar]", $old_image_ar);
view::replace("[old_video_ar]", $old_image_ar);
view::replace("[old_video_en]", $old_image_en);
view::replace("[old_image_en]", $old_image_en);
view::replace("[name_en]",		$name_en);
view::replace("[name_ar]", 		$name_ar);
view::replace("[pagename]", 	$pagename."/".$request_id);
view::replace("[msg]",          $msg);
view::replace("[img_err]",      $img_err);


view::display();
?>
