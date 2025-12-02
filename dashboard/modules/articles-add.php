<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$img_err	= "";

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
		$data_publish		= strip_tags($_POST['data_publish']);
		$image      	= "";

		
		$arr_imgarticles = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/articles/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgarticles[$i] = "uploads/articles/".$fileimage;
					$i ++;
				}
				else {
					$fileimage = "uploads/articles/ic_pickimage.png";
				}
			}
		}
		

	    $params = [
        	"title_en"       => $title_en,
        	"title_ar"       => $title_ar,
        	"desc_en"      	=> $desc_en,
			"desc_ar"		=> $desc_ar,
        	//"data_publish"    => $data_publish,
			"status"		=> $status,
			"images"		=> json_encode($arr_imgarticles , true),
	    ];

		$result     	= $obj_db->insert('articles', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('courses-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}


view::replace("[title_en]",     $title_en);
view::replace("[title_ar]",     $title_ar);
view::replace("[msg]",         	$msg);
view::replace("[img_err]",     	$img_err);
view::replace("[pagename]",    	$pagename);
view::display();
?>
