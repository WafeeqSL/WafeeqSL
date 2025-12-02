<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$desc_en 	= "";	$desc_ar 	= "";
$img_err	= "";	$status		= "";
$is_active	= "";
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);
		$desc_en     	= ($_POST['desc_en']);
		$desc_ar     	= ($_POST['desc_ar']);
		$status			= strip_tags($_POST['status']);
		$data_publish	= strip_tags($_POST['data_publish']);
		$image      	= "";

		$old_image    = $_POST["old_image"];
		$arr_imgarticles = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/articles/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgarticles[] = "uploads/articles/".$fileimage;
				}
				else {
					$fileimage = "uploads/articles/ic_pickimage.png";
				}
			}
		}
		$articles_images = ( count($arr_imgarticles) > 0) ? json_encode($arr_imgarticles , true) : $old_image;
	    $params = [
        	"title_en"       => $title_en,
        	"title_ar"       => $title_ar,
			"images"		 => $articles_images,
        	"desc_en"      	 => $desc_en,
			"desc_ar"		 => $desc_ar,
        	//"data_publish"    => $data_publish,
			"status"		 => $status,
			"images"		 => json_encode($arr_imgarticles , true),
			"dateupdated"    => date("Y-m-d h:i:s"),
	    ];

		$result     	= $obj_db->update('articles', array("id" => $request_id ) , $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('courses-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}

$row    = $obj_db->get('articles',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $title_en      	= $row->title_en;
  $title_ar      	= $row->title_ar;
  $desc_en      	= $row->desc_en;
  $desc_ar      	= $row->desc_ar;
  $old_image    	= $row->images;
  $status    		= $row->status;
  $isactive			= $row->is_active;
  $datecreated		= $row->datecreated;
  $dateupdated		= $row->dateupdated;
}

//
view::replace("[request_id]",     $request_id);
view::replace("[title_en]",     $title_en);
view::replace("[title_ar]",     $title_ar);
view::replace("[desc_en]",      $desc_en);
view::replace("[desc_ar]",      $desc_ar);
view::replace("[old_image]",    $old_image);
view::replace("[status]",       $status);
view::replace("[is_active]",    $is_active);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[pagename]",    $pagename."/".$request_id);
view::display();
?>
