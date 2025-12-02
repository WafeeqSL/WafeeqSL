<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$img_err	= "";
$html_courses 	 = "";
$html_zoom 	 = "";
$params 		= explode("/" , $_GET["url"]);

function checkFound($arr , $course_id , $zoom_id){
	foreach($arr as $row){
		if($course_id == $row->course_id && $zoom_id == $row->zoom_id) return true;
	}
	return false;
}


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);
		

	    $params = [
        	"title_en"     	 => $title_en,
        	"title_ar"     	 => $title_ar,
	    ];
		$result     = $obj_db->insert('ages', $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get($pagename.'-sucess') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get($pagename.'-error') ."</label>";
		
	}
}

view::replace("[title_en]",     $title_en);
view::replace("[title_ar]",     $title_ar);
view::replace("[msg]",         	$msg);
view::replace("[img_err]",     	$img_err);
view::replace("[pagename]",   	$pagename);
view::display();
?>
