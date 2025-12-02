<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 100);
view::replacepage("lessons-add",		$obj_lg , 100);
view::replacepage("questions-add",	 	$obj_lg , 100);
view::replacepage("teams-details",	 	$obj_lg , 50);
view::replacepage("course-zoom",	 	$obj_lg , 50);


$msg 				= "";
$name_en 			= "";	$name_ar 			= "";
$is_parent			= "";	$is_car				= "";
$old_image  		= "";	$old_video			= "";
$img_err			= "";	$old_image_en  		= "";
$html_is_active 	= "";	$old_is_active		= "";
$html_teams			= "";	$max_num_student	= "";
$language_course 	= "";	$level_course 		= "";
$html_old_images 	= "";	$html_old_images_en = "";
$duration			= "";	$html_questions		= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id 	= strip_tags($_POST['id']);
		$name_en     	= strip_tags($_POST['name_en']);		$name_ar     	= strip_tags($_POST['name_ar']);
		$date_start     = strip_tags($_POST['date_start']);
		$date_end     	= strip_tags($_POST['date_end']);
		$price     		= strip_tags($_POST['price']);
		$condition_en	= strip_tags($_POST['condition_en']);	$condition_ar	= strip_tags($_POST['condition_ar']);
		$includes_en	= strip_tags($_POST['includes_en']);	$includes_ar	= strip_tags($_POST['includes_ar']);
		$short_en		= strip_tags($_POST['short_en']);		$short_ar		= strip_tags($_POST['short_ar']);
		$desc_ar		= strip_tags($_POST['desc_ar']);		$desc_en		= strip_tags($_POST['desc_en']);
		$status			= strip_tags($_POST['status']);
		$max_num_student		= strip_tags($_POST['max_num_student']);
		$language_course	= strip_tags($_POST['language_course']);
		$level_course		= strip_tags($_POST['level_course']);
		$category_id		= isset($_POST['categories']) ? $_POST['categories'] : "0";
		$team_id			= isset($_POST['teams']) ? $_POST['teams'] : "0";
		$is_active	 		= isset( $_POST['is_active']) ? $_POST["is_active"] : "0";
		$duration			= isset( $_POST['duration']) ? $_POST["duration"] : "00:00:00";
		$old_imgcourses  	= $_POST["old_imgcourses"];
		$arr_imgcourse 	 	= [];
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

		$courses_images = ( count($arr_imgcourse) > 0) ? json_encode($arr_imgcourse , true) : $old_imgcourses;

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
		$courses_images_en = ( count($arr_imgcourse_en) > 0) ? json_encode($arr_imgcourse_en , true) : $_POST["old_imgcourses_en"];

		$video = strip_tags( $_POST['old_video'] );
		if ($_FILES['image']['name'] != "") {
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
			"category_id"		=> $category_id,			"team_id"	=> $team_id,
        	"name_en"      		=> $name_en,				"max_num_student"	=> $max_num_student,
        	"name_ar"      		=> $name_ar,
			"desc_en"      		=> $desc_en,
			"desc_ar"			=> $desc_ar,
			"short_ar"			=> $short_ar,
			"short_en"			=> $short_en,
			"condition_en"		=> $condition_en,
			"condition_ar"		=> $condition_ar,
			"includes_en"		=> $includes_en,
			"includes_ar"		=> $includes_ar,
			"price"      		=> $price,					"duration"	=> $duration,
			"images"			=> $courses_images,
			"images_en"			=> $courses_images_en,
        	"status"      		=> $status,
			"language"			=> $language_course,
			"level"				=> $level_course,
			"date_start"		=> $date_start,
			"date_end"			=> $date_end,
			"video_intro"		=> $video,
			"is_active"	   		=> $is_active,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('courses', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-edit-18') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('courses-edit-19') . "</label>";

	}
}


$row    = $obj_db->get('courses',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $desc_ar      	= $row->desc_ar;
  $desc_en      	= $row->desc_en;
  $condition_en     = $row->condition_en;
  $condition_ar     = $row->condition_ar;
  $includes_en      = $row->includes_en;
  $includes_ar      = $row->includes_ar;
  $date_start    	= $row->date_start;
  $date_end      	= $row->date_end;
  $status      		= $row->status;
  $team_id      	= $row->team_id;
  $category_id		= $row->category_id;
  $price			= $row->price;
  $duration					= $row->duration;
  $keywords			= $row->keywords;
  $short_en			= $row->short_en;
  $short_ar			= $row->short_ar;
  $max_num_student	= $row->max_num_student;
  $level_course		= $row->level;
  $language_course		= $row->language;
  $old_imgcourses		= $row->images;
  $old_image_en     	= $row->images_en;
  $isactive			= $row->is_active;
  $old_is_active	= $row->is_active;
  $old_video		= $row->video_intro;
  if($row->images != ""){
	$view_images		= json_decode( $row->images );
	if(count($view_images) > 0 ){
	  foreach($view_images as $img){
		  $html_old_images 	.= "<img class='img-output' src='../".$img."' />";
	  }
	}
  }

  if($row->images_en != ""){
	$view_images		= json_decode( $row->images_en );
	if(count($view_images) > 0 ){
	  foreach($view_images as $img){
		  $html_old_images_en 	.= "<img class='img-output' src='../".$img."' />";
	  }
	}
  }
  
  
}

$html_teams 	 = "";
$res_teams = $obj_db->get('teams',"*",array('id',">",0));
foreach( $res_teams->results() as $line){
	if($line->is_active == "1"){
		$name	  	 =  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 	 = ($team_id == $line->id) ? "selected='selected'" : "";
  		$html_teams .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}

$html_categories 	 = "";
$re_category = $obj_db->get('categories',"*",array('id',">",0));
foreach( $re_category->results() as $line){
	if($line->is_active == "1"){
		$name	  = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected = ($category_id == $line->id) ? "selected='selected'" : "";
  		$html_categories .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}

$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


$html_language = '';
$arr_language  = ($obj_lg->GETLANG() == "en") ? $Setting["list_language"]["en"] :  $Setting["list_language"]["ar"];
$j= 0;
foreach( $arr_language as $row){
	$name	  	 =  $row;
	$selected = ($j == $language_course) ? "selected='selected'" : "";
  	$html_language .= "<option value='".$j."' ".$selected."> $name </option>";
	$j++;
}

$html_level_course = '';
$arr_level  = ($obj_lg->GETLANG() == "en") ? $Setting["list_level"]["en"] :  $Setting["list_level"]["ar"];
$j= 0;
foreach( $arr_level as $row){
	$name	  	 =  $row;
	$selected = ($j == $level_course) ? "selected='selected'" : "";
  	$html_level_course .= "<option value='".$j."'  ".$selected."> $name </option>";
	$j++;
}

function DrawLessons($count , $line , $obj_lg){
    $html_data    = "";
	$name_lesson = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-11").'">'.  	$name_lesson .'</td>';
    if($line->is_agree == "1" ){
	   $txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Agree</span><span class="ar">منشور</span></span>';
	}else if($line->is_agree == "2" ){
	   $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">Disagree</span><span class="ar">غير موافق</span></span>';
	}else{
	   $txt_active = '<span class="badge bg-warning me-1"><span class="en">Waiting</span><span class="ar">قيد المراجعه</span></span>';
	}
	
	$html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $txt_active .'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-12").'">'.    $line->datecreated.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-13").'">';
	$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/lessons-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
	$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/lessons-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
	$html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteLesson" onclick="OnDeleteLesson(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
	$html_data 	 .='</td>';
    $html_data 	 .='</tr>';
    return $html_data;
}

$html_lesson 	 = "";
$re_teams = $obj_db->get('lessons',"*",array('course_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_lesson   .= DrawLessons($count , $line , $obj_lg);
      $count ++;
    }
}else{
	$html_lesson 	  ='<tr>';
	$html_lesson 	 .='<td colspan="5" class="notfound">';
	$html_lesson   	 .= "( 0 ) عدد الدروس الخاصه بهذه الدوره التدربية ";
	$html_lesson 	 .='</td>';
	$html_lesson 	 .='</tr>';
}

// Generate lessons dropdown for question modal
$html_lessons = '<option value="">Course-level question (no specific lesson)</option>';
$re_lessons = $obj_db->get('lessons',"*",array('course_id',"=",$request_id));
if($re_lessons->count() > 0){
    foreach($re_lessons->results() as $lesson){
        if($lesson->is_active == "1"){
            $lesson_name = ($obj_lg->GETLANG() == "en") ? $lesson->name_en : $lesson->name_ar;
            $html_lessons .= '<option value="'.$lesson->id.'">'.$lesson_name.'</option>';
        }
    }
}
// Draw Questions
$html_questions  = "";
function DrawRowQuestions($count , $line , $arr_courses , $obj_lg){
  $name         = ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
 
  $html_data      = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image          =  ($line->image == "") ? "img/no-image.svg" : "../" . $line->image ;
  $html_data 	 .='<td data-label="Image"><img class="img-col" src="'.  $image .'" /></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-8").'">'.  $name .'</td>';

  // Add lesson column
  $lesson_name = "";
  if($line->lesson_name_en || $line->lesson_name_ar) {
    $lesson_name = ($obj_lg->GETLANG() == "en") ? $line->lesson_name_en : $line->lesson_name_ar;
  } else {
    $lesson_name = '<span class="text-muted"><span class="en">Course Level</span><span class="ar">مستوى الدورة</span></span>';
  }
  $html_data 	 .='<td data-label="الدرس">'.  $lesson_name .'</td>';

  $txt_active   = "";
  if($line->is_active == "1" ){
    $txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
  }else{
    $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
  }
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-11").'">'.  $txt_active .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-13").'">';
  
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-choose/'.$line->id.'"><i class="bx bx-category-alt"></i></a>';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/questions-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteQuestion" onclick="OnDeleteQuestion(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$res_c    = $obj_db->get('courses',"*",array('id',">",0));
$arr_c    = $res_c->results();
// Get questions with lesson information
$res_     = $obj_db->query("
    SELECT q.*, l.name_en as lesson_name_en, l.name_ar as lesson_name_ar
    FROM questions q
    LEFT JOIN lessons l ON q.lesson_id = l.id
    WHERE q.course_id = ?
    ORDER BY q.datecreated DESC
", [$request_id]);

if($res_->count() > 0){
  $arr_data =   array_reverse(  $res_->results() );
  
  $count = 1;
  $html_questions = "";
  foreach( $arr_data as $line){
    $html_questions 	 .= DrawRowQuestions($count , $line , $arr_c , $obj_lg);
    $count ++;
  }
}else{
  $html_questions 	 .='<tr>';
  $html_questions 	 .='<td colspan="8" class="notfound">';
  $html_questions   .= $obj_lg->get('questions-4');
  $html_questions 	 .='</td>';
  $html_questions 	 .='</tr>';
}

//Draw Student
function DrawRowStudent($count , $line , $arr_student , $obj_lg){
	  $obj_student    = returnvalue($arr_student,$line->user_id);

	  $student_name   = $obj_student->name. " ".$obj_student->lastname ;
	  $html_data      = "";
	  $html_data 	 .='<tr>';
	  $html_data 	 .='<td data-label="#">'.$count.'</td>';
	  $image          = ( $obj_student->image != "") ? "../".$obj_student->image : "img/no-image.svg";
	  
	  $html_data    .= '<td data-label="'.$obj_lg->get("course-student-2").'">'. '<img class="card-img-top " src="' . $image . '" alt="' . $student_name . '">'.'</td>';
	  $html_data 	 .='<td data-label="'.$obj_lg->get("course-student-2").'"><a href="'.$obj_lg->GETLANG().'/users-details/'.$line->id.'">'.  $student_name  .'</a></td>';
	  $html_data 	 .='<td data-label="'.$obj_lg->get("course-student-2").'">'.  $obj_student->email  .'</td>';
	  $html_data 	 .='<td data-label="'.$obj_lg->get("course-student-2").'">'.  $obj_student->mobile  .'</td>';
	 
	  
	  $html_data 	 .='<td data-label="'.$obj_lg->get("course-student-12").'">'.$line->datecreated.'</td>';
	  $html_data 	 .='<td data-label="'.$obj_lg->get("course-student-13").'">';
	  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteUser" onclick="OnDeleteStudent(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
	  $html_data 	 .='</td>';
	  $html_data 	 .='</tr>';
	  return $html_data;
}

$html_users = "";
$res_student     = $obj_db->get('users',"*",array('id',">",0));
$arr_student     = $res_student->results();
$res_    		 = $obj_db->get('user_course',"*",array("course_id" , "=" , $request_id) );
if($res_->count() > 0){
  $arr_data =  array_reverse(  $res_->results() );
  $count 	= 1;
  
  foreach( $arr_data as $line){
    $html_users 	 .= DrawRowStudent($count ,  $line , $arr_student, $obj_lg);
    $count ++;
  }
}else{
  $html_users 	 .='<tr>';
  $html_users 	 .='<td colspan="7" class="notfound">';
  $html_users   .= $obj_lg->get('course-student-4');
  $html_users 	 .='</td>';
  $html_users 	 .='</tr>';
}

function DrawRowZoom($count , $line , $arr_zoom , $obj_lg){
	$obj_zoom     = returnvalue($arr_zoom,$line->zoom_id);
	$zoom_name    = ($obj_lg->GETLANG() == "en") ? $obj_zoom->name_en  : $obj_zoom->name_ar;
	$html_data    = "";
	$html_data 	 .='<tr>';
	$html_data 	 .='<td data-label="#">'.$count.'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("course-zoom-2").'">'.  $zoom_name  .'</td>'; //
	$txt_active   = "";
	if($line->is_active == "1" ){
	  $txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
	}else{
	  $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
	}
	$html_data 	 .='<td data-label="'.$obj_lg->get("course-zoom-11").'">'.  $txt_active .'</td>';
  
	$html_data 	 .='<td data-label="'.$obj_lg->get("course-zoom-12").'">'.$line->datecreated.'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("course-zoom-13").'">';
	$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/course-zoom-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
	$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/course-zoom-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
	$html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalDeleteZoom" onclick="OnDeleteZoom(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
	$html_data 	 .='</td>';
	$html_data 	 .='</tr>';
	return $html_data;
}

$html_zoom    = '';
$res_zoom     = $obj_db->get('zoom',"*",array('id',">",0));
$arr_zoom     = $res_zoom->results();
  
$res_    = $obj_db->get('course_zoom',"*",array("course_id" , "=" , $request_id) );
if($res_->count() > 0){
	$arr_data =  array_reverse( $res_->results() );
  
	$count = 1;
	foreach( $arr_data as $line){
	  $html_zoom 	 .= DrawRowZoom($count ,  $line , $arr_zoom, $obj_lg);
	  $count ++;
	}
}else{
	$html_zoom 	 .='<tr>';
	$html_zoom 	 .='<td colspan="7" class="notfound">';
	$html_zoom   .= $obj_lg->get('course-zoom-4');
	$html_zoom 	 .='</td>';
	$html_zoom 	 .='</tr>';
}

$html_zoom_select 	 = "";
$res_ = $obj_db->get('zoom',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$zoom_name   = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_zoom_select .= "<option value='".$line->id."'> $zoom_name </option>";
	}
}



$html_student_select 	 = "";
$res_ = $obj_db->get('users',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$user_name   =  $line->name. " ". $line->lastname;
  		$html_student_select .= "<option value='".$line->id."'> $user_name </option>";
	}
}

view::replace("[request_id]",       $request_id);
view::replace("[name_en]",          $name_en);
view::replace("[name_ar]",          $name_ar);
view::replace("[desc_ar]",          $desc_ar);
view::replace("[desc_en]",          $desc_en);
view::replace("[short_en]",         $short_en);
view::replace("[short_ar]",         $short_ar);

view::replace("[includes_en]",      $includes_en);
view::replace("[includes_ar]",      $includes_ar);
view::replace("[condition_en]",     $condition_en);
view::replace("[condition_ar]",     $condition_ar);

view::replace("[date_start]",      	$date_start);
view::replace("[date_end]",      	$date_end);
view::replace("[status]",      	   	$status);
view::replace("[team_id]",      	$team_id);
view::replace("[price]",      	   	$price);
view::replace("[duration]",      	  	$duration);

view::replace("[keywords]",      		$keywords);

view::replace("[old_image_en]",         $old_image_en);
view::replace("[old_imgcourses]",       $old_imgcourses);
view::replace("[html_old_images]",      $html_old_images);
view::replace("[html_old_images_en]",   $html_old_images_en);
view::replace("[html_language]",		$html_language);
view::replace("[html_level_course]",	$html_level_course);

view::replace("[html_categories]",		$html_categories);
view::replace("[html_teams]",			$html_teams);
view::replace("[html_is_active]", 		$html_is_active);
view::replace("[old_is_active]",      	$old_is_active);
view::replace("[old_video]", 			$old_video);
view::replace("[max_num_student]", 		$max_num_student);
view::replace("[html_lesson]", 			$html_lesson);
view::replace("[html_lessons]", 		$html_lessons);
view::replace("[html_questions]", 		$html_questions);
view::replace("[html_users]", 			$html_users);
view::replace("[html_zoom]", 			$html_zoom);
view::replace("[html_zoom_select]", 			$html_zoom_select);
view::replace("[html_student_select]", 			$html_student_select);

view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
