<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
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
		$name_en     = strip_tags($_POST['name_en']);
		$name_ar     = strip_tags($_POST['name_ar']);
		$duration	 = strip_tags($_POST['duration']);
		$video 		 = strip_tags($_POST['url']);
		$course_id	 = ( isset( $_POST['courses'] ) ) ? strip_tags($_POST['courses']) : "0";
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"is_active"	   		=> $is_active,
			"course_id"			=> $course_id,
			"duration"	   		=> $duration,
			"video"		   		=> $video,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('lessons', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('lessons-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('lessons-edit-11') . "</label>";
		if($result == true) {
			// Determine the language dynamically
			$lang = $obj_lg->GETLANG();  // Get the current language (either "en" or "ar")
			
			// Construct the redirect URL
			$redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/lessons";
			
			// Redirect to the constructed URL
			header("Location: $redirect_url");
			exit; // Make sure no further code is executed after the redirect
		}
	}
}

$course_id = "0";
$row    = $obj_db->get('lessons',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          = $row->first();
  $name_en      = $row->name_en;
  $name_ar      = $row->name_ar;
  $course_id    = ( $row->course_id == "" ) ? "0" : $row->course_id;
  $isactive		= $row->is_active;
  $video		= $row->video;
  $duration		= $row->duration;
}

$html_courses 	 = "";
$res_course = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_course->results() as $row_c){
	if($row_c->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en")  ? $row_c->name_en : $row_c->name_ar;
		$selected 		=  ($course_id == $row_c->id)    ? "selected='selected'" : "";
  		$html_courses  .= "<option value='".$row_c->id."' ".$selected."> $name </option>";
	}
}
if(isset($video) && !empty($video)){
	//$video_view_html= "<video id='my-video-start' class='video-js' controls='true' preload ='auto' width= '100%' height= 'auto'><source src='".$video."' type='video/mp4'/></video>";
	$video_view_html = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$video."/iframe' style='border: none' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
}else{
	$video_view_html='';
}

$html_is_active  	 = "";
$unselected 	 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active 	.= "<option value='1'>مفعل</option>";
$html_is_active 	.= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",   	$request_id);
view::replace("[name_en]",      	$name_en);
view::replace("[name_ar]",      	$name_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[duration]",    		$duration);
view::replace("[video]",    		$video);
view::replace("[video_view_html]",    		$video_view_html);


view::replace("[html_courses]",		$html_courses);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
