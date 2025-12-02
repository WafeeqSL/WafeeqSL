<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$desc_en     	= strip_tags($_POST['desc_en']);
		$desc_ar     	= strip_tags($_POST['desc_ar']);
		$date			= strip_tags($_POST['date']);
		$status			= strip_tags($_POST['status']);
		$image      	= "";

		
		$arr_imgevent = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/works/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgevent[] = "uploads/works/".$fileimage;
				}
				else {
					$fileimage = "uploads/works/ic_pickimage.png";
				}
			}
		}
		

	    $params = [
        	"name_en"       => $name_en,
        	"name_ar"       => $name_ar,
        	"desc_en"      	=> $desc_en,
			"desc_ar"		=> $desc_ar,
        	"date"      	=> $date,
			"status"		=> $status,
			"images"		=> json_encode($arr_imgevent , true),
	    ];

		$result     	= $obj_db->insert('works', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('works-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('works-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('works-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('works-add-11') ."</label>";
		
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
view::replace("[pagename]",    $pagename);
view::display();
?>
