<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     = strip_tags($_POST['name_en']);
		$name_ar     = strip_tags($_POST['name_ar']);
		$duration	 = strip_tags($_POST['duration']);
		$video 		 = strip_tags($_POST['url']);
		$course_id	 = ( isset( $_POST['courses'] ) ) ? strip_tags($_POST['courses']) : "0";
		
	    $arr_files = [];
		if(!empty($_FILES['file']['tmp_name'] )){
			$uploaddir = '../uploads/lessons/';
			foreach($_FILES['file']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['file']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['file']['tmp_name'][$key], $uploadfile)) {
					$arr_files[] = "uploads/lessons/".$fileimage;
				}
			}
		}
		$arr_files = ( count($arr_files) > 0) ? json_encode($arr_files , true) : "";

	    $params = [
        	"name_en"      => $name_en,
        	"name_ar"      => $name_ar,
			"course_id"	   => $course_id,
			"duration"	   => $duration,
			"files"		   => $arr_files,
			"video"		   => $video,
	    ];

		$result        = $obj_db->insert('lessons', $params);
		$msg  	       = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('lessons-add-12') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('lessons-add-13') ."</label>";
		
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

$html_courses 	 = "";
$res_courses 	 = $obj_db->get('courses',"*",array('team_id',"=",$obj_user->id));
foreach( $res_courses->results() as $row_c){
	if($row_c->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en")  ? $row_c->name_en : $row_c->name_ar;
  		$html_courses  .= "<option value='".$row_c->id."' > $name </option>";
	}
}

view::replace("[name_en]",     	$name_en);
view::replace("[name_ar]",     	$name_ar);
view::replace("[msg]",         	$msg);
view::replace("[img_err]",     	$img_err);
view::replace("[html_courses]", $html_courses);
view::replace("[pagename]",    	$pagename);
view::display();
?>
