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
	"id"			=> $pagename."-1",
	"is_active"		=> $pagename."-8",
	"name_en"		=> $pagename."-2",
	"name_ar"		=> $pagename."-3",
	"images"		=> $pagename."-6",
	"desc_en"		=> $pagename."-4",
	"desc_ar"		=> $pagename."-5",
	"date"			=> $pagename."-7",
	"status"		=> $pagename."-11",
	"address_en"	=> $pagename."-12",
	"address_ar"	=> $pagename."-13",
	"datecreated"	=> $pagename."-9",
	"dateupdated"	=> $pagename."-10",
	"videos"		=> $pagename."-14",
];
$html_old_images 	= "";
$row    = $obj_db->get('events',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name = ($obj_lg->GETLANG() == "en") ? $row->name_en : $row->name_ar;
  foreach($arr_cols as $k => $v ){

	$col_val = $row->$k;

	if($k  == "category_id"){
		$obj_cat = $obj_db->get('categories',"*",array('id',"=",$row->$k));
		$obj_cat = $obj_cat->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj_cat->name_en : $obj_cat->name_ar;
	}

	else if($k  == "team_id"){
		$obj = $obj_db->get('teams',"*",array('id',"=",$row->$k));
		$obj = $obj->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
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
			
		}
	}

	else if($k  == "videos"){
		if($row->$k != ""){
			$view_videos		= json_decode( $row->videos );
			$col_val  = '';
			if(count($view_videos) > 0 ){
			  foreach($view_videos as $video){
				$col_val = '<video width="320" height="240" controls>';
				$col_val .= '<source src="../'. $video .'" type="video/mp4">';
				$col_val .= '<source src="movie.ogg" type="video/ogg">';
				$col_val .= 'Your browser does not support the video tag.';
				$col_val .= '</video>';
			  }
			}
		}
	}


	$html_more_details .= '<div class="col-md-6">';
	$html_more_details .= '<b>'. $obj_lg->get($v) .'</b>';
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  }
  /*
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
  $keywords			= $row->keywords;
  $short_en			= $row->short_en;
  $short_ar			= $row->short_ar;
  $old_imgcourses	= $row->images;
  $old_image_en     = $row->images;
  $isactive			= $row->is_active;
  $old_video		= $row->video_intro;
  if($row->images != ""){
	$view_images		= json_decode( $row->images );
	if(count($view_images) > 0 ){
	  foreach($view_images as $img){
		  $html_old_images 	.= "<img class='img-output' src='../".$img."' />";
	  }
	}
  }
	*/
  
  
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
