<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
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

$html_courses 	 = "";
$res_ = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_courses .= "<option value='".$line->id."'> $course_name </option>";
	}
}
$html_zoom 	 = "";
$res_ = $obj_db->get('zoom',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_zoom .= "<option value='".$line->id."'> $course_name </option>";
	}
}
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$course_id     	= strip_tags($_POST['courses']);
		$zoom_id     	= strip_tags($_POST['zoom']);
		

	    $params = [
        	"course_id"      => $course_id,
        	"zoom_id"     	 => $zoom_id,
			"is_active"	  	 => "1",
	    ];
		$res_      			= $obj_db->get('course_zoom',"*",array('id',">",0));
		$course_list		= $res_->results();
		if( ! checkFound($course_list, $course_id , $zoom_id) ){
			$result     = $obj_db->insert('course_zoom', $params);
			$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('course-zoom-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('course-zoom-11') ."</label>";
		}else{
			$msg  	    = '<label class="alert alert-danger"><span class="en">Already linked</span><span class="ar">تم الربط مسبقا</span></label>';
		}
		
	}
}

view::replace("[name_en]",     $name_en);
view::replace("[name_ar]",     $name_ar);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[html_zoom]",    $html_zoom);
view::replace("[html_courses]",    $html_courses);
view::replace("[pagename]",    $pagename);
view::display();
?>
