<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";

$html_more_details = '';
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$arr_cols = [
	"id"			=> "<span class='en'>ID</span><span class='ar'>الرقم التعريفي</span>",
	"course_id"		=> "<span class='en'>Course ID #</span><span class='ar'>رقم التعدريفي للدوره</span>",
	"course_name"	=> "<span class='en'>Course </span><span class='ar'>الدوره التدربية</span>",
	"user_id"		=> "<span class='en'>User ID</span><span class='ar'>رقم المستخدم التعريفي</span>",
	"user_name"		=> "<span class='en'>User Name</span><span class='ar'> اسم المستخدم</span>",
	"rating"		=> "<span class='en'>Rating</span><span class='ar'>تقيم النجوم</span>",
	"comment"		=> "<span class='en'>Comment</span><span class='ar'>التعليق </span>",
	"is_agree"		=> "<span class='en'>Is Agree</span><span class='ar'>حاله النشر </span>",
	"datecreated"	=> "<span class='en'>Date Created</span><span class='ar'>تاريخ الانشاء</span>",
	"dateupdated"	=> "<span class='en'>Date Updated</span><span class='ar'>تاريخ التعديل</span>",
];
$html_old_images 	= "";
$row    = $obj_db->get('course_rating',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name =  "#".$row->id;
  $course_id = '1';
  $user_id 	 = '1';

  foreach($arr_cols as $k => $v ){
	if ($k == 'course_name') {
		if($k  == "course_name"){
			$obj = $obj_db->get('courses',"*",array('id',"=",$course_id));
			if($obj->count() > 0){
				$obj 	 = $obj->first();
				$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
				$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$course_id."' >" .$col_val ."</a>";
			}else{
				$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
			}
		}
	}
	else if ($k == 'user_name') {
		$obj = $obj_db->get('users',"*",array('id',"=",$user_id));
		if($obj->count() > 0){
		$obj = $obj->first();
		$col_val = $obj->name . " " . $obj->lastname;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/users-details/".$user_id."' >" .$col_val ."</a>";
		}else{
			$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
		}
	}
	else{
	$col_val = $row->$k;
	if($k  == "course_id"){
		$course_id = $row->$k;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$row->$k."' ># " .$row->$k ."</a>";
		
	}
	else if($k  == "user_id"){
		$user_id = $row->$k;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$row->$k."' ># " .$row->$k ."</a>";
	}

	else if($k  == "status"){
		if($row->$k== "1" ){
			$col_val = '<span class="badge bg-label-primary me-1"><span class="en">Paid</span><span class="ar">مدفوع</span></span>';
		}else{
			$col_val = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Paid</span><span class="ar">غير مدفوع</span></span>';
		}
	}

	else if($k  == "files"){
		if($row->$k != ""){
			$view_files		= json_decode( $row->files );
			$col_val  = '';
			if(count($view_files) > 0 ){
			  foreach($view_files as $file){
				  $col_val 	.= "<a href='../".$file."'> Download File </a>";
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
				  $col_val 	.= "<img class='img-output' src='".$img."' />";
			  }
			}
		}
	}

	else if($k  == "image"){
		if($row->$k != ""){
			$col_val = "<img class='img-output' src='../".$row->$k."' />";
		}else{
			$col_val = "<img class='img-output' src='img/no-image.svg' />";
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
}

	$html_more_details .= '<div class="col-md-6">';
	$html_more_details .= '<b>'. $obj_lg->get($v) .'</b>';
	$col_val = ($col_val != "") ? $col_val : "لا يوجد";
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  }
  
  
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


view::replace("[request_id]",       $request_id);
view::replace("[html_more_details]",          $html_more_details);
/*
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
