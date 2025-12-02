<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$image       = strip_tags($_POST['old_image']);

		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/images/");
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
			//"key"	   			=> "about",
			"image"	   			=> $image,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result        = $obj_db->update('images' , array("id" => $request_id ) , $params);
		$msg  	       = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('categories-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('categories-add-11') ."</label>";
		$msg_loading   = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('general-5').$obj_lg->get('categories-add-10').$obj_lg->get("general-6") ."</label>" : '<label class="alert alert-danger">' .$obj_lg->get('categories-add-11') ."</label>";
		
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}

$row    = $obj_db->get('images',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          = $row->first();
  $old_image    = $row->image;
  $is_active		= $row->is_active;
}

view::replace("[request_id]",    $request_id);
view::replace("[old_image]",     $old_image);
view::replace("[is_active]",     $is_active);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[pagename]",    $pagename);
view::display();
?>
