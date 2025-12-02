<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";	$old_file	= "";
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
      	$request_id  		= strip_tags($_POST['id']);
		$name_en     		= strip_tags($_POST['name_en']);
		$name_ar     		= strip_tags($_POST['name_ar']);
		$duration	 		= strip_tags($_POST['duration']);
		$video 		 		= strip_tags($_POST['url']);
		$publish 		 	= strip_tags($_POST['publish']);
		$resonse_disagree 	= (isset($_POST["resonse_disagree"])) ? strip_tags($_POST['resonse_disagree']) : "";
		$course_id	 = ( isset( $_POST['courses'] ) ) ? strip_tags($_POST['courses']) : "0";
		$is_active	 = isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		$arr_files = [];

		// Start with existing files
		$existing_files = $_POST["old_file"];
		if($existing_files && $existing_files != ""){
			$existing_files_array = json_decode($existing_files, true);
			if(is_array($existing_files_array)){
				$arr_files = $existing_files_array;
			}
		}

		// Add new uploaded files
		if(!empty($_FILES['file']['tmp_name'] )){
			$uploaddir = '../uploads/lessons/';
			// Create directory if it doesn't exist
			if (!file_exists($uploaddir)) {
				mkdir($uploaddir, 0755, true);
			}

			foreach($_FILES['file']['name'] as $key => $val ){
				if($_FILES['file']['tmp_name'][$key] != ""){
					$fileimage  = basename($_FILES['file']['name'][$key]);
					$uploadfile = $uploaddir . $fileimage;
					if (move_uploaded_file($_FILES['file']['tmp_name'][$key], $uploadfile)) {
						$arr_files[] = "uploads/lessons/".$fileimage;
					}
				}
			}
		}
		$arr_files = ( count($arr_files) > 0) ? json_encode($arr_files , true) : "";

	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"is_active"	   		=> $is_active,
			"course_id"			=> $course_id,
			"duration"	   		=> $duration,
			"video"		   		=> $video,
			"files"		   		=> $arr_files,
			"is_agree"			=> $publish,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('lessons', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('lessons-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('lessons-edit-11') . "</label>";
		if($publish == "2"){
			$params = [
				"reason"      => $resonse_disagree,
				"lesson_id"   => $request_id,
			];
	
			$result        = $obj_db->insert('lessons_rejected', $params);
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
  $old_file		= $row->files;
  $video		= $row->video;
  $duration		= $row->duration;
  $is_agree		= $row->is_agree;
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
//$video_view_html = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$video."/iframe' style='border: none' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
// $html_publish  	 = "";
$unselected 	 = ( $is_agree == "0") ? "selected='selected'" : "";
$html_publish 	.= "<option value='0' ".$unselected.">".$obj_lg->get("general-waiting")."</option>";

$unselected 	 = ( $is_agree == "1") ? "selected='selected'" : "";
$html_publish 	.= "<option value='1' ".$unselected.">".$obj_lg->get("general-agree")."</option>";

$unselected 	 = ( $is_agree == "2") ? "selected='selected'" : "";
$html_publish 	.= "<option value='2' ".$unselected.">".$obj_lg->get("general-not-agree")."</option>";

// Generate existing files HTML
$existing_files_html = "";
if($old_file && $old_file != ""){
	$files_array = json_decode($old_file, true);
	if(is_array($files_array) && count($files_array) > 0){
		$existing_files_html = "<div style='margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 4px;'>";
		$existing_files_html .= "<strong><span class='en'>Existing Files (".count($files_array)."):</span><span class='ar'>الملفات الموجودة (".count($files_array)."):</span></strong><br>";
		foreach($files_array as $file_path){
			$file_name = basename($file_path);
			// Use secure download system with base64 encoding
			$encoded_path = base64_encode($file_path);
			$file_url = "../../" . ($obj_lg->GETLANG() == "en" ? "en" : "ar") . "/download-file/" . $encoded_path;
			$existing_files_html .= "<div style='padding: 5px 0; border-bottom: 1px solid #eee;'>";
			$existing_files_html .= "📎 <a href='".$file_url."' target='_blank' style='text-decoration: none; color: #007bff;'>".$file_name."</a>";
			$existing_files_html .= " <button type='button' onclick='removeFile(\"".addslashes($file_path)."\")' style='margin-left: 10px; color: red; border: none; background: none; cursor: pointer; font-size: 14px;' title='Remove file'>❌</button>";
			$existing_files_html .= "</div>";
		}
		$existing_files_html .= "</div>";
	}
}

view::replace("[request_id]",   	$request_id);
view::replace("[name_en]",      	$name_en);
view::replace("[name_ar]",      	$name_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[old_file]",    		$old_file);

view::replace("[duration]",    		$duration);
view::replace("[video]",    		$video);
view::replace("[video_view_html]",    		$video_view_html);

view::replace("[html_courses]",		$html_courses);
view::replace("[html_publish]", 	$html_publish);
view::replace("[existing_files_html]", $existing_files_html);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
