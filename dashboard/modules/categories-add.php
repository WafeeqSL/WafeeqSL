<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);

$html_cat 	 = "";
$result_product = $obj_db->get('categories',"*",array('id',">",0));
foreach( $result_product->results() as $line){
	if($line->parent_id == "0"){
  		$html_cat .= "<option value='".$line->id."'> $line->name_ar </option>";
	}
}

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$types_cat   	= strip_tags($_POST['categories']);
		$categories	 	= ($types_cat == "1") ? strip_tags($_POST['categories']) : "0";
		$image      	= "";

		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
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

	    $params = [
        	"name_en"      => $name_en,
        	"name_ar"      => $name_ar,
			"parent_id"	   => $categories,
			"image"		   => $image,
	    ];

		$result     = $obj_db->insert('categories', $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('categories-add-18') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('categories-add-19') ."</label>";
	
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}

view::replace("[name_en]",     $name_en);
view::replace("[name_ar]",     $name_ar);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[html_cat]",    $html_cat);
view::replace("[pagename]",    $pagename);
view::display();
?>
