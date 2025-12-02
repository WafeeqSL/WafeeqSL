<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";	$old_image_app	= "";
$img_err		= "";	$img_app_err	= "";
$html_is_active = "";	$old_image_gif	= "";
$html_is_car	= "";	$old_image_gif_en	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id  	= strip_tags($_POST['id']);
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$categories	 	= ( isset( $_POST['categories'] ) ) ? strip_tags($_POST['categories']) : "0";
		$image       	= strip_tags($_POST['old_image']);
		$image_app		= strip_tags($_POST['old_image_app']);
		$is_active	 	= isset( $_POST['is_active']) ? $_POST["is_active"] : "0";
		$is_show_home	= ( isset( $_POST['is_show_home'] )) ? $_POST['is_show_home'] : "0";
		$image_gif		= strip_tags($_POST['old_image_gif']);
		$image_gif_en		= strip_tags($_POST['old_image_gif_en']);

		if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/categories/");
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

		if (! ($_FILES['image-app']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image-app'] , "../uploads/categories/");
			if($path == "error002"){
				$img_app_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_app_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image_app = str_replace("../","",$path) ;
			}
		}
		
		if (! ($_FILES['image-gif']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image-gif'] , "../uploads/categories/");
			if($path == "error002"){
				$img_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image_gif = str_replace("../","",$path) ;
			}
		}

		if (! ($_FILES['image-gif-en']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image-gif-en'] , "../uploads/categories/");
			if($path == "error002"){
				$img_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image_gif_en = str_replace("../","",$path) ;
			}
		}

	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"image"		   		=> $image,
			"icon_app"			=> $image_app,
			"img_gif"			=> $image_gif,			"img_gif_en"	=> $image_gif_en,
			"is_active"	   		=> $is_active,
			"show_home"			=> $is_show_home,
			"parent_id"			=> $categories,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('categories', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('categories-edit-18') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('categories-edit-19') . "</label>";

	}
}


$row    = $obj_db->get('categories',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row         	 = $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $old_image    	= $row->image;
  $old_image_app	= $row->icon_app;
  $old_image_gif	= $row->img_gif;
  $old_image_gif_en	= $row->img_gif_en;
  $parent_id    	= $row->parent_id;
  $show_home    	= $row->show_home;
  $old_parent_id	= $row->parent_id;
  $isactive			= $row->is_active;
  $old_is_active	= $row->is_active;
}

$html_cat 	 = "";
$result_product = $obj_db->get('categories',"*",array('id',">",0));
$html_cat .= "<option value='0'>".$obj_lg->get("categories-edit-11")."</option>";
foreach( $result_product->results() as $line){
	if($line->parent_id== "0"){
		$selected = ($parent_id == $line->id) ? "selected='selected'" : "";
  		$html_cat .= "<option value='".$line->id."' ".$selected."> $line->name_ar </option>";
	}
}


$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",   $request_id);
view::replace("[name_en]",      $name_en);
view::replace("[name_ar]",      $name_ar);
view::replace("[old_image]",    $old_image);


view::replace("[show_home]",		$show_home);
view::replace("[old_show_home]",	$show_home);
view::replace("[html_cat]",			$html_cat);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[old_is_active]",      	$old_is_active);
view::replace("[old_parent_id]",	$old_parent_id);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);
view::replace("[img_app_err]",      	$img_app_err);

view::replace("[old_image_app]",    	$old_image_app);
view::replace("[old_image_gif]",    	$old_image_gif);
view::replace("[old_image_gif_en]",    	$old_image_gif_en);


view::display();
?>
