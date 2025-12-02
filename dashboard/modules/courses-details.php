<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, 		$obj_lg , 100);
view::replacepage("lessson-add", 	$obj_lg , 100);

$msg 			= "";

$html_more_details = '';
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$arr_cols = [
	"id"			=> "courses-details-1",
	"category_id"	=> "courses-details-8",
	"name_en"		=> "courses-details-2",
	"name_ar"		=> "courses-details-3",
	"desc_en"		=> "courses-details-4",
	"desc_ar"		=> "courses-details-5",
	"short_en"		=> "courses-details-10",
	"short_ar"		=> "courses-details-9",
	"includes_en"		=> "courses-details-18",
	"includes_ar"		=> "courses-details-19",
	"condition_en"		=> "courses-details-20",
	"condition_ar"		=> "courses-details-21",
	"price"			=> "courses-details-11",
	"team_id"		=> "courses-details-12",
	"keywords"		=> "courses-details-13",
	"status"		=> "courses-details-14",
	"images"		=> "courses-details-15",
	"images_en"		=> "courses-details-16",
	"video_intro"	=> "courses-details-17",
	
	"is_active"		=> "courses-details-24",
	"max_num_student"	=> "courses-details-25",
	"datecreated"	=> "courses-details-22",
	"dateupdated"	=> "courses-details-23",
	
];
$html_old_images 	= "";
$row    = $obj_db->get('courses',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name = ($obj_lg->GETLANG() == "en") ? $row->name_en : $row->name_ar;
  foreach($arr_cols as $k => $v ){

	$col_val = $row->$k;

	if($k  == "category_id"){
		$obj_cat = $obj_db->get('categories',"*",array('id',"=",$row->$k));
		$obj_cat = $obj_cat->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj_cat->name_en : $obj_cat->name_ar;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/categories-details/".$row->$k."' >" .$col_val ."</a>";
	}

	else if($k  == "team_id"){
		$obj = $obj_db->get('teams',"*",array('id',"=",$row->$k));
		$obj = $obj->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/teams-details/".$row->$k."' >" .$col_val ."</a>";
	}
	else if($k  == "is_active"){
		if($row->$k== "1" ){
			$col_val = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
		}else{
			$col_val = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
		}
	}

	else if($k  == "images"){
		if($row->$k != ""){
			$view_images		= json_decode( $row->images );
			$col_val  = '';
			if(count($view_images) > 0 ){
			  foreach($view_images as $img){
				  $col_val 	.= "<img class='img-output' src='../".$img."' />";
			  }
			}
		}
	}

	else if($k  == "images_en"){
		if($row->$k != ""){
			$view_images		= json_decode( $row->images );
			$col_val  = '';
			if(count($view_images) > 0 ){
			  foreach($view_images as $img){
				  $col_val 	.= "<img class='img-output' src='../".$img."' />";
			  }
			}
		}
	}

	else if($k  == "image"){
		if($row->$k != ""){
			$col_val = "<img class='img-output' src='../".$row->$k."' />";
		}
	}

	else if($k  == "video_intro"){
		if($row->$k != ""){
			$col_val = '<video width="320" height="240" controls>';
			$col_val .= '<source src="../'.$row->$k.'" type="video/mp4">';
			$col_val .= '<source src="movie.ogg" type="video/ogg">';
			$col_val .= 'Your browser does not support the video tag.';
			$col_val .= '</video>';
		}
	}

	


	$html_more_details .= '<div class="col-md-6">';
	$html_more_details .= '<b>'. $obj_lg->get($v) .'</b>';
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  }  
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

function DrawRating($count , $line , $arr_student , $obj_lg){
    $html_data    = "";
	$obj_user = returnvalue($arr_student , $line->user_id);
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-11").'">'. $obj_user->name .'</td>';
    
	$html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $line->rating .'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $line->comment .'</td>';

	if($line->is_agree == "1" ){
		$txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Publish</span><span class="ar">منشور</span></span>';
	}else {
		$txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">Not Publish</span><span class="ar">غير منشور</span></span>';
	}

	$html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $txt_active .'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-12").'">'.    $line->datecreated.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-13").'">';
	$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/rating-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
	$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/rating-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
	$html_data 	 .='</td>';
    $html_data 	 .='</tr>';
    return $html_data;
}

$re_users 	    = $obj_db->get('users',"*",array('id',">","0"));
$arr_student 		= $re_users->results();

$html_rating 	 = "";
$re_teams = $obj_db->get('course_rating',"*",array('course_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_rating   .= DrawRating($count , $line , $arr_student , $obj_lg);
      $count ++;
    }
}else{
	$html_rating 	  ='<tr>';
	$html_rating 	 .='<td colspan="7" class="notfound">';
	$html_rating   	 .= "( 0 ) عدد التعليقــات الخاصه بهذه الدوره التدربية ";
	$html_rating 	 .='</td>';
	$html_rating 	 .='</tr>';
}

$html_questions  = "";
function DrawRowQuestions($count , $line , $arr_courses , $obj_lg){
  $obj_course   = returnvalue($arr_courses , $line->course_id);

  $name         = ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
  $row_course   = ($obj_lg->GETLANG() == "en") ? $obj_course->name_en : $obj_course->name_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image        =  ($line->image == "") ? "img/no-image.svg" : $line->image ;

  $html_data 	 .='<td data-label="Image"><img class="img-col" src="'.  $image .'" /></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-8").'">'.  $name .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-9").'">'.  $row_course .'</td>';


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
  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$res_c    = $obj_db->get('courses',"*",array('id',">",0));
$arr_c    = $res_c->results();
$res_     = $obj_db->get('questions',"*",array('course_id',"=",$request_id));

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
  $html_questions 	 .='<td colspan="7" class="notfound">';
  $html_questions   .= $obj_lg->get('questions-4');
  $html_questions 	 .='</td>';
  $html_questions 	 .='</tr>';
}
//Draw Student
function DrawRowStudent($count , $line , $arr_student , $obj_lg){
	$obj_student    = returnvalue($arr_student,$line->user_id);

	$student_name   = ($obj_lg->GETLANG() == "en") ? $obj_student->name  : $obj_student->name;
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
	$html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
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
$html_users      .= $obj_lg->get('course-student-4');
$html_users 	 .='</td>';
$html_users 	 .='</tr>';
}



function DrawRowTranscations($count , $line , $arr_student, $obj_lg){
	$obj_student   = returnvalue($arr_student , $line->user_id);
	$user_name  =  $obj_student->name . " " . $obj_student->lastname;
	
	$html_data    = "";
	$html_data 	 .='<tr>';
	$html_data 	 .='<td data-label="#">'.$count.'</td>';
	$image       = ( $obj_student->image != "") ? "../".$obj_student->image : "img/no-image.svg";
	
	$html_data 	 .='<td data-label="Image"><img class="img-col" src="'.    $image .'" /></td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("transaction-8").'">'.  $user_name .'</td>';
  
	$txt_active   = "";
	if($line->status == "1" ){
	  $txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Paid</span><span class="ar">مدفوعه</span></span>';
	}else{
	  $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Paid</span><span class="ar">غير مدفوعه</span></span>';
	}
	$html_data 	 .='<td data-label="'.$obj_lg->get("transaction-11").'">'.  $txt_active .'</td>';
  
	$html_data 	 .='<td data-label="'.$obj_lg->get("transaction-12").'">'.$line->amount.'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("transaction-12").'">'.$line->datecreated.'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("transaction-13").'">';
	$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/transaction-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
	//$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/transaction-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
	$html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
	$html_data 	 .='</td>';
	$html_data 	 .='</tr>';
	return $html_data;
}

$res_    = $obj_db->get('transaction',"*", array('course_id',"=",$request_id));
$html_transcations = "";
if($res_->count() > 0){
  $arr_data    = array_reverse( $res_->results() );
  $count = 1;
 
  foreach( $arr_data as $line){
    $html_transcations 	 .= DrawRowTranscations($count ,  $line  , $arr_student , $obj_lg);
    $count ++;
  }
}else{
  $html_transcations 	 .='<tr>';
  $html_transcations 	 .='<td colspan="7" class="notfound">';
  $html_transcations   	 .= $obj_lg->get('transaction-4');
  $html_transcations 	 .='</td>';
  $html_transcations 	 .='</tr>';
}

function DrawRowZoom($count , $line , $arr_zoom , $obj_lg){
	$obj_zoom     = returnvalue($arr_zoom,$line->zoom_id);
	$zoom_name     = ($obj_lg->GETLANG() == "en") ? $obj_zoom->name_en  : $obj_zoom->name_ar;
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
	$html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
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

  
view::replace("[request_id]",       	$request_id);
view::replace("[html_more_details]",    $html_more_details);
view::replace("[html_lesson]",          $html_lesson);
view::replace("[html_rating]",          $html_rating);
view::replace("[html_questions]",       $html_questions);
view::replace("[html_users]",         	$html_users);
view::replace("[html_transcations]",    $html_transcations);
view::replace("[html_zoom]",      		$html_zoom);
/*

view::replace("[includes_ar]",      $includes_ar);
view::replace("[condition_en]",     $condition_en);
view::replace("[condition_ar]",     $condition_ar);

view::replace("[date_start]",      	$date_start);
view::replace("[date_end]",      	$date_end);
view::replace("[status]",      	   	$status);
view::replace("[team_id]",      	$team_id);
view::replace("[price]",      	   	$price);
view::replace("[keywords]",      	$keywords);

view::replace("[old_image_en]",         $old_image_en);
view::replace("[old_imgcourses]",       $old_imgcourses);
view::replace("[html_old_images]",      $html_old_images);

//
view::replace("[html_categories]",	$html_categories);
view::replace("[html_teams]",		$html_teams);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[old_video]", 		$old_video);

*/

view::replace("[name]",      	$name);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);



view::display();
?>
