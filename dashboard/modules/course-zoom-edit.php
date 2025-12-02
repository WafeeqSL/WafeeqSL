<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 				= "";		$zoom_id		= "0";
$name_en 			= "";		$name_ar 		= "";
$img_err			= "";		$course_id		= "0";
$html_courses 	 	= "";		$old_is_active	= "";
$html_zoom 		 	= "";		$html_is_active = "";
$params 			= explode("/" , $_GET["url"]);
$request_id 		= $params[count($params) - 1];



if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$request_id  	= strip_tags($_POST['id']);
		$course_id     	= strip_tags($_POST['courses']);
		$zoom_id     	= strip_tags($_POST['zoom']);
		$is_active	 	= isset( $_POST['is_active']) ? $_POST["is_active"] : "0";

	    $params = [
        	"course_id"      	=> $course_id,
        	"zoom_id"     	 	=> $zoom_id,
			"is_active"	   		=> $is_active,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result     = $obj_db->update('course_zoom' , array("id" => $request_id ) , $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('course-zoom-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('course-zoom-11') ."</label>";
	
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}



$row    = $obj_db->get('course_zoom',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $course_id      	= $row->course_id;
  $zoom_id      	= $row->zoom_id;
  $isactive			= $row->is_active;
  $old_is_active	= $row->is_active;
}

$html_courses 	 = "";
$res_ = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   	= ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 	 	= ($course_id == $line->id) ? "selected='selected'" : "";
  		$html_courses .= "<option value='".$line->id."' ".$selected."> $course_name </option>";
	}
}
$html_zoom 	 = "";
$res_ = $obj_db->get('zoom',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 	 = ($zoom_id == $line->id) ? "selected='selected'" : "";
  		$html_zoom .= "<option value='".$line->id."' ".$selected."> $course_name </option>";
	}
}


view::replace("[request_id]",     		$request_id);
view::replace("[name_en]",     			$name_en);
view::replace("[name_ar]",    			$name_ar);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[html_zoom]",    		$html_zoom);
view::replace("[html_courses]",    		$html_courses);
view::replace("[old_is_active]",      	$old_is_active);
view::replace("[pagename]",    			$pagename);
view::display();
?>
