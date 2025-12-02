<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 100);
$msg 				= "";
$name_en 			= "";	$name_ar 	= "";
$is_parent			= "";	$is_car		= "";
$old_image  		= "";	$old_video	= "";
$img_err			= "";	$old_image_en  = "";
$html_is_active 	= "";
$html_teams			= "";
$language_course 	= "";	$level_course = "";
$html_old_images 	= "";	$html_old_images_en = "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";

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
  $keywords			= $row->keywords;
  $short_en			= $row->short_en;
  $short_ar			= $row->short_ar;
  $level_course		= $row->level;
  $language_course		= $row->language;
  $old_imgcourses	= $row->images;
  $old_image_en     	= $row->images_en;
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

  if($row->images_en != ""){
	$view_images		= json_decode( $row->images_en );
	if(count($view_images) > 0 ){
	  foreach($view_images as $img){
		  $html_old_images_en 	.= "<img class='img-output' src='../".$img."' />";
	  }
	}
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
view::replace("[keywords]",      	$keywords);

view::replace("[old_image_en]",         	$old_image_en);
view::replace("[old_imgcourses]",       	$old_imgcourses);
view::replace("[html_old_images]",      	$html_old_images);
view::replace("[html_old_images_en]",      	$html_old_images_en);
view::replace("[html_teams]",				$html_teams);
view::replace("[html_is_active]", 			$html_is_active);
view::replace("[old_video]", 				$old_video);

view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
