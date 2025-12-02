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
		$course_id     	= strip_tags($_POST['courses']);
		$lesson_id     	= isset($_POST['lessons']) ? strip_tags($_POST['lessons']) : NULL;
		$video			= strip_tags($_POST['url']);
		$image      	= "";
		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/questions/image/");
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
		/*
		if ($_FILES['video']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
			$path  =  upload::UploadVedioPath( $_FILES['video'] , "../uploads/questions/video/");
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
		*/

	    $params = [
        	"title_en"      => $title_en,
        	"title_ar"      => $title_ar,
			"image"		    => $image,
			"video"		    => $video,
			"course_id"		=> $course_id,
			"lesson_id"		=> $lesson_id,
	    ];

		$result     	= $obj_db->insert('questions', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('questions-add-11') ."</label>";
		
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}

$html_courses 	 = "";
$res_courses 	 = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_courses->results() as $line){
	if($line->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_courses  .= "<option value='".$line->id."' > $name </option>";
	}
}

// Get lessons grouped by course
$html_lessons = '<option value="">Course-level question (no specific lesson)</option>';
$res_lessons = $obj_db->query("
    SELECT l.*, c.name_en as course_name_en, c.name_ar as course_name_ar 
    FROM lessons l 
    JOIN courses c ON l.course_id = c.id 
    WHERE l.is_active = 1 
    ORDER BY c.id, l.id
");
if($res_lessons->count() > 0){
	$current_course = "";
	foreach($res_lessons->results() as $lesson){
		$course_name = ($obj_lg->GETLANG() == "en") ? $lesson->course_name_en : $lesson->course_name_ar;
		$lesson_name = ($obj_lg->GETLANG() == "en") ? $lesson->name_en : $lesson->name_ar;
		
		if($current_course != $lesson->course_id){
			if($current_course != "") $html_lessons .= '</optgroup>';
			$html_lessons .= '<optgroup label="'.$course_name.'">';
			$current_course = $lesson->course_id;
		}
		$html_lessons .= '<option value="'.$lesson->id.'" data-course="'.$lesson->course_id.'">'.$lesson_name.'</option>';
	}
	if($current_course != "") $html_lessons .= '</optgroup>';
}

view::replace("[html_courses]",     	$html_courses);
view::replace("[html_lessons]",     	$html_lessons);
view::replace("[title_en]",     		$title_en);
view::replace("[title_ar]",     		$title_ar);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename);
view::display();
?>
