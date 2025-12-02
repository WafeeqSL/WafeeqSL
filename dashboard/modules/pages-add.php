<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);
		$content_en     	= ($_POST['desc_en']);
		$content_ar     	= ($_POST['desc_ar']);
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
        	"title_en"      => $title_en,
        	"title_ar"      => $title_ar,
        	"content_en"    => $content_en,
			"content_ar"	=> $content_ar,
	    ];

		$result     	= $obj_db->insert('pages', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('courses-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}

$html_categories 	 = "";
$res_teams = $obj_db->get('categories',"*",array('id',">",0));
foreach( $res_teams->results() as $line){
	if($line->is_active == "1"){
		$name	  =  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_categories .= "<option value='".$line->id."' > $name </option>";
	}
}

$html_teams 	 = "";
$res_teams = $obj_db->get('teams',"*",array('id',">",0));
foreach( $res_teams->results() as $line){
	if($line->is_active == "1"){
		$name	  	 =  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_teams .= "<option value='".$line->id."' > $name </option>";
	}
}

//
view::replace("[title_en]",     $title_en);
view::replace("[title_ar]",     $title_ar);
view::replace("[html_categories]",     	$html_categories);
view::replace("[html_teams]",     		$html_teams);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[pagename]",    $pagename);
view::display();
?>
