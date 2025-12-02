<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 				= "";		$zoom_id		= "0";
$title_en 			= "";		$title_ar 		= "";
$img_err			= "";		$course_id		= "0";
$html_courses 	 	= "";		$old_is_active	= "";
$html_zoom 		 	= "";		$html_is_active = "";
$params 			= explode("/" , $_GET["url"]);
$request_id 		= $params[count($params) - 1];



if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$request_id  	= strip_tags($_POST['id']);
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);

	    $params = [
        	"title_en"      	=> $title_en,
        	"title_ar"     	 	=> $title_ar,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result     = $obj_db->update('ages' , array("id" => $request_id ) , $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get($pagename.'-sucess') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get($pagename.'-error') ."</label>";
	
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}



$row    = $obj_db->get('ages',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $title_en      	= $row->title_en;
  $title_ar      	= $row->title_ar;
}


view::replace("[request_id]",     		$request_id);
view::replace("[title_en]",     			$title_en);
view::replace("[title_ar]",    			$title_ar);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[old_is_active]",      	$old_is_active);
view::replace("[pagename]",    			$pagename);
view::display();
?>
