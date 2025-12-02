<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 50);
$msg 			= "";

$html_more_details = '';
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$arr_cols = [
	"id"			=> "courses-details-1",
	"category_id"	=> "courses-details-2",
	"name_en"		=> "courses-details-3",
	"name_ar"		=> "courses-details-4",
	"desc_en"		=> "courses-details-5",
	"desc_ar"		=> "courses-details-6",
	"short_en"		=> "courses-details-7",
	"short_ar"		=> "courses-details-8",
	"includes_en"		=> "courses-details-9",
	"includes_ar"		=> "courses-details-10",
	"condition_en"		=> "courses-details-11",
	"condition_ar"		=> "courses-details-12",
	"price"			=> "courses-details-13",
	"team_id"		=> "courses-details-14",
	"keywords"		=> "courses-details-15",
	"status"		=> "courses-details-16",
	"images"		=> "courses-details-17",
	"images_en"		=> "courses-details-18",
	"video_intro"	=> "courses-details-19",
	"is_active"		=> "courses-details-20",
	"datecreated"	=> "courses-details-21",
	"dateupdated"	=> "courses-details-22",
	
];
$html_old_images 	= "";
$row    = $obj_db->get('courses',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name = ($obj_lg->GETLANG() == "en") ? $row->name_en : $row->name_ar;
$i=1;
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
			$col_val = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$row->$k."/iframe' style='border: none; border-radius: 10px;' height='240px' width='320px' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
		}
	}
	if($i == 1){
	$html_more_details .= '<div class="row" style="margin-bottom:25px;">';	
	}
	$html_more_details .= '<div class="col-md-6">';
	$html_more_details .= '<b>'. $obj_lg->get($v) .'</b>';
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
	if($i == 2){
	$html_more_details .= '</div>';
	$i = 1;	
	}else{
		$i++;
	}
  }  
}


function DrawCourses($count , $line , $obj_lg){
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
      $html_lesson   .= DrawCourses($count , $line , $obj_lg);
      $count ++;
    }
}else{
	$html_lesson 	  ='<tr>';
	$html_lesson 	 .='<td colspan="5" class="notfound">';
	$html_lesson   	 .= "( 0 ) عدد الدروس الخاصه بهذه الدوره التدربية ";
	$html_lesson 	 .='</td>';
	$html_lesson 	 .='</tr>';
}

function DrawRating($count , $line , $arr_users , $obj_lg){
    $html_data    = "";
	$obj_user = returnvalue($arr_users , $line->user_id);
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
$arr_users 		= $re_users->results();

$html_rating 	 = "";
$re_teams = $obj_db->get('course_rating',"*",array('course_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_rating   .= DrawRating($count , $line , $arr_users , $obj_lg);
      $count ++;
    }
}else{
	$html_rating 	  ='<tr>';
	$html_rating 	 .='<td colspan="7" class="notfound">';
	$html_rating   	 .= "( 0 ) عدد التعليقــات الخاصه بهذه الدوره التدربية ";
	$html_rating 	 .='</td>';
	$html_rating 	 .='</tr>';
}

/*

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
*/


view::replace("[request_id]",       	$request_id);
view::replace("[html_more_details]",    $html_more_details);
view::replace("[html_lesson]",          $html_lesson);
view::replace("[html_rating]",          $html_rating);

/*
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
