<?php
error_reporting(E_ALL);

view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 100);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err		= "";
$includes_ar	= "";		$includes_en	= "";
$condition_en	= "";		$condition_ar	= "";
$max_num_student ="";
$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 		= $obj_lg->get('request-16');
		$name_en     		= strip_tags($_POST['name_en']);
		$name_ar     		= strip_tags($_POST['name_ar']);
		$desc_en     		= strip_tags($_POST['desc_en']);
		$desc_ar     		= strip_tags($_POST['desc_ar']);
		$price				= strip_tags($_POST['price']);
		$team_id			= strip_tags($_POST['teams']);
		$category_id		= strip_tags($_POST['categories']);
		$keywords			= strip_tags($_POST['keywords']);
		$status				= strip_tags($_POST['status']);
		$date_start			= strip_tags($_POST['date_start']);
		$date_end			= strip_tags($_POST['date_end']);
		$condition_en		= strip_tags($_POST['condition_en']);
		$condition_ar		= strip_tags($_POST['condition_ar']);
		$includes_en		= strip_tags($_POST['includes_en']);
		$includes_ar		= strip_tags($_POST['includes_ar']);
		$short_en			= strip_tags($_POST['short_en']);
		$short_ar			= strip_tags($_POST['short_ar']);
		$language_course	= strip_tags($_POST['language_course']);
		$level_course		= strip_tags($_POST['level_course']);
		$max_num_student	= strip_tags($_POST['max_num_student']);
		$duration			= strip_tags($_POST['duration']);
		//
		$status			= ( isset($_POST['status'] ) )  ? strip_tags($_POST['status']) : "finished";
		$image      	= "";

		
		$arr_imgcourse = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/courses/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgcourse[] = "uploads/courses/".$fileimage;
				}
			}
		}

		$arr_imgcourse_en = [];
		if(!empty($_FILES['images_en']['tmp_name'] )){
			$uploaddir = '../uploads/courses/';
			$i = 1;
			foreach($_FILES['images_en']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['images_en']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['images_en']['tmp_name'][$key], $uploadfile)) {
					$arr_imgcourse_en[] = "uploads/courses/".$fileimage;
				}
			}
		}

		$video = "";
		if ($_FILES['video']['name'] != "") {
			$path_video  =  upload::UploadVedioPath( $_FILES['video'] , "../uploads/courses/video/");
			if($path_video == "error002"){
				$img_err = "The video you try to upload is too large try another one. err002";
				$path_video = "";
			}
			elseif($path_video == "error001"){
				$img_err = "The video you try to upload is not valid,try another one. err001";
				$path_video = "";
			}else{
			  $video = str_replace("../","",$path_video) ;
			}
		}
		

	    $params = [
        	"name_en"       => $name_en,		"name_ar"       => $name_ar,
        	"desc_en"      	=> $desc_en,		"desc_ar"		=> $desc_ar,
			"condition_en"	=> $condition_en,	"condition_ar"	=> $condition_ar,
			"includes_en"	=> $includes_en,	"includes_ar"	=> $includes_ar,
			"short_ar"		=> $short_ar,		"short_en"		=> $short_en,
        	"date_start"    => $date_start,		"date_end"      => $date_end,
        	"keywords"      => $keywords,		"max_num_student"	=> $max_num_student,
        	"price"      	=> $price,			"duration"		=> $duration,
			"category_id"	=> $category_id,
        	"team_id"      	=> $team_id,
			"video_intro"	=> $video,
			"language"		=> $language_course,
			"level"			=> $level_course,
			"status"		=> $status,
			"images"		=> json_encode($arr_imgcourse 		, true),
			"images_en"		=> json_encode($arr_imgcourse_en 	, true),
	    ];

		$result     	= $obj_db->insert('courses', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-18') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-19') ."</label>";

		if($result == true){
			$name_ar 			= "";			$name_en 		= "";
			$short_en			= "";			$short_ar		= "";
			$includes_en		= "";			$includes_ar	= "";
			$condition_en		= "";			$condition_ar	= "";
			$max_num_student	= "0";			$duration		= "";
		}
	}
}

$html_categories 	 = "";
$res_category = $obj_db->get('categories',	"*",	array('id',">","0"));
foreach( $res_category->results() as $line){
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

$html_language = '';
$arr_language  = ($obj_lg->GETLANG() == "en") ? $Setting["list_language"]["en"] :  $Setting["list_language"]["ar"];
$j= 0;
foreach( $arr_language as $row){
	$name	  	 =  $row;
  	$html_language .= "<option value='".$j."' > $name </option>";
	$j++;
}

$html_level_course = '';
$arr_level  = ($obj_lg->GETLANG() == "en") ? $Setting["list_level"]["en"] :  $Setting["list_level"]["ar"];
$j= 0;
foreach( $arr_level as $row){
	$name	  	 =  $row;
  	$html_level_course .= "<option value='".$j."' > $name </option>";
	$j++;
}

view::replace("[name_en]",     			$name_en);
view::replace("[name_ar]",     			$name_ar);
view::replace("[html_categories]",     	$html_categories);
view::replace("[html_teams]",     		$html_teams);
view::replace("[includes_ar]",     		$includes_ar);
view::replace("[includes_en]",     		$includes_en);
view::replace("[condition_en]",     	$condition_en);
view::replace("[condition_ar]",     	$condition_ar);
view::replace("[html_language]",		$html_language);
view::replace("[html_level_course]",	$html_level_course);
view::replace("[max_num_student]",		$max_num_student);

view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename);
view::display();
?>
