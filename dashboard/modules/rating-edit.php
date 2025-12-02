<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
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
		$rating     = strip_tags($_POST['rating']);
		$user_id     = strip_tags($_POST['users']);
		$course_id     = strip_tags($_POST['courses']);
		$comment     = strip_tags($_POST['comment']);
	
		$is_agree	 = isset( $_POST['is_agree']) ? $_POST["is_agree"] : "0";
	
	    $params = [
        	"user_id"      		=> $user_id,
        	"rating"      		=> $rating,
			"course_id"		    => $course_id,
			"is_agree"	   		=> $is_agree,
			"comment"	   		=> $comment,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('course_rating', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('partners-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('partners-edit-11') . "</label>";

	}
}


$row    = $obj_db->get('course_rating',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          = $row->first();
  $user_id      = $row->user_id;
  $course_id    = $row->course_id;
  $comment      = $row->comment;
  $rating       = $row->rating;
  $is_agree		= $row->is_agree;
  $old_is_agree	= $row->is_agree;
}


$html_is_active  = "";
$unselected 	 = ( $is_agree == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>قابل للنشر</option>";
$html_is_active .= "<option value='0' ".$unselected.">غير قابل للنشر</option>";

$html_courses 	 = "";
$re_c = $obj_db->get('courses',"*",array('id',">",0));
foreach( $re_c->results() as $line){
		$selected = ($course_id == $line->id) ? "selected='selected'" : "";
		$name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_courses .= "<option value='".$line->id."' ".$selected.">". $name ." </option>";
	
}

$html_users 	 = "";
$re_c = $obj_db->get('users',"*",array('id',">",0));
foreach( $re_c->results() as $line){
		$selected = ($user_id == $line->id) ? "selected='selected'" : "";
		$name = $line->name;
  		$html_users .= "<option value='".$line->id."' ".$selected.">". $name ." </option>";
}

$html_rating = '';
for($j = 1; $j <= 5 ; $j++){
	$selected = ($j == $rating) ? "selected='selected'" : "";
	$html_rating = '<option value="' . $j . '" '.$selected.'>'.$j.'</option>';
}

view::replace("[request_id]",        $request_id);
view::replace("[rating]",      		 $rating);
view::replace("[comment]",     	     $comment);
view::replace("[html_courses]",      $html_courses);
view::replace("[html_users]",        $html_users);

view::replace("[html_rating]",		$html_rating);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[old_is_agree]",      	$old_is_agree);


view::display();
?>
