<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$title_en 		= "";	$title_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id  = strip_tags($_POST['id']);
		$title_en    = strip_tags($_POST['title_en']);
		$title_ar    = strip_tags($_POST['title_ar']);
		$course_id	 = strip_tags($_POST['courses']);
		$lesson_id   = isset($_POST['lessons']) ? strip_tags($_POST['lessons']) : NULL;
		$image       = strip_tags($_POST['old_image']);
		$video       = strip_tags($_POST['url']); 		//old_video
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
		
		if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/questions/");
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
        	"title_en"      	=> $title_en,
        	"title_ar"      	=> $title_ar,
			"image"		   		=> $image,
			"video"		    	=> $video,
			"course_id"			=> $course_id,
			"lesson_id"			=> $lesson_id,
			"is_active"	   		=> $is_active,
			//"chooses"			=> "",
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('questions', array("id" => $request_id ) ,$params);

		if($result == true) {
			// Redirect to prevent blank page and show success message
			header("Location: " . $obj_lg->GETLANG() . "/questions-edit/" . $request_id . "?success=1");
			exit();
		} else {
			$msg = '<label class="alert alert-danger">' .$obj_lg->get('questions-edit-11') . "</label>";
		}

	}
}

// Check for success message
if(isset($_GET['success']) && $_GET['success'] == '1') {
  $msg = '<label class="alert alert-success">' . $obj_lg->get('questions-edit-10') . "</label>";
}

$row    = $obj_db->get('questions',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $title_en      	= $row->title_en;
  $title_ar      	= $row->title_ar;
  $course_id	 	= $row->course_id;
  $lesson_id	 	= $row->lesson_id;
  $old_image    	= $row->image;
  $old_video		= $row->video;
  $isactive			= $row->is_active;
}

$html_courses 	 = "";
$res_courses 	 = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_courses->results() as $line){
	if($line->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 		= ($course_id == $line->id) ? "selected='selected'" : "";
		$html_courses  .= "<option value='".$line->id."' ".$selected."> $name </option>";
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
		$selected = (isset($lesson_id) && $lesson_id == $lesson->id) ? 'selected="selected"' : '';
		$html_lessons .= '<option value="'.$lesson->id.'" data-course="'.$lesson->course_id.'" '.$selected.'>'.$lesson_name.'</option>';
	}
	if($current_course != "") $html_lessons .= '</optgroup>';
}
if(isset($old_video) && !empty($old_video)){
	//$video_view_html= "<video id='my-video-start' class='video-js' controls='true' preload ='auto' width= '100%' height= 'auto'><source src='".$video."' type='video/mp4'/></video>";
	$video_view_html = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$old_video."/iframe' style='border: none' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
}else{
	$video_view_html='';
}
$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";

// Toggle values
$is_active_checked = ($isactive == "1") ? "checked" : "";
$is_active_value = $isactive;

// Image preview
$image_preview_html = "";
if(isset($old_image) && !empty($old_image)) {
    $image_preview_html = '<img src="../' . $old_image . '" style="max-width: 100%; max-height: 200px; border-radius: 4px;" />';
} else {
    $image_preview_html = '<span style="color: #999;">Image preview will appear here</span>';
}


view::replace("[request_id]",   	$request_id);
view::replace("[title_en]",      	$title_en);
view::replace("[title_ar]",      	$title_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[old_video]",    	$old_video);

view::replace("[html_courses]",		$html_courses);
view::replace("[html_lessons]",		$html_lessons);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[video_view_html]",    		$video_view_html);
view::replace("[is_active_checked]",	$is_active_checked);
view::replace("[is_active_value]",		$is_active_value);
view::replace("[image_preview_html]",	$image_preview_html);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
