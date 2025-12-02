<?php
//print_r($isset($_SESSION['userdata_admin']);
$name = "";
if( !isset($_SESSION['userdata_admin']) ){
	$url_dashboard 	= URL_HOST_Dashboard;
	header("Location: ".$url_dashboard."en/login");
	//header("Location: "."http://$_SERVER[HTTP_HOST]/buybeeb/dashboard/login");
}

view::readfile("header");
view::replace("[language]", 	$obj_lg->GETLANG());
view::replace("[lang]", 		$obj_lg->GETLANG());
view::replacepage("header",  	$obj_lg, 40);
view::replace("[url_web]", 	 	URL_HOST_Dashboard );

$margin_auto = "me-auto";
if( $obj_lg->GETLANG() == "en" ){
	$margin_auto = "ms-auto";
}
$pageurl 			= "";
if(isset($_GET["url"])){
	$pageurl = str_replace("en/", "", $_GET["url"]);
	$pageurl = str_replace("ar/", "",$pageurl);
}

$obj_SESSION 		= ($_SESSION['userdata_admin']);
$name				= $obj_SESSION->name;
$image_profile		= (isset($obj_SESSION->profile)) ? $obj_SESSION->profile : "img/user.svg";

$re_teams        = $obj_db->get('teams',"*",array('id',">","0"));
$arr_teams       = $re_teams->results();
/*
$re_course       = $obj_db->get('courses',"*",array('id',">","0"));
$arr_course      = $re_course->results();
*/

$html_notification	= '';
$re_notify      	= $obj_db->get('notification_admins',"*",array('is_read',"=","1"));
if($re_notify->count() > 0 ){
    foreach ( $re_notify->results() as $row){
		$html_notification	.= '<li class="dropdown-item item-notification">';
		//$html_notification	.= '<a class="dropdown-item item-notification" href="'.$obj_lg->GETLANG().'/profile-edit">';
		$html_notification	.= '<img src="img/users.svg" class="ico-header" />';
		$html_notification  .= '<span class="align-middle">';
		$html_notification  .= ( $obj_lg->GETLANG() == "ar" ) ? 'لقد قام ' : " He did ";
		$action_name = "";
		if($row->action_by_type == "team"){
			$obj_team    = returnvalue($arr_teams , $row->action_by_id);
			if($obj_team != null && $obj_team != ""){
				$name = ( $obj_lg->GETLANG() == "en" ) ? $obj_team->name_en : $obj_team->name_ar;
				$action_name = "<a href='".$obj_lg->GETLANG()."/teams-details/".$obj_team->id."'>". $name ."</a>";
			}
		}
		$html_notification  .= ' [ ' . $action_name . ' ] ';

		if($row->action == "ADD"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'اضافه ' : "ADD";
		}else if($row->action == "DELETE"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'حذف ' : "DELETE ";
		}else if($row->action == "EDIT"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'تعديل ' : "EDIT ";
		}

		if($row->object_type == "courses"){
			//$obj_course      	= returnvalue($arr_course , $row->object_id);
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? ' دوره تدريبية ' : "Courses";
		}else if($row->object_type == "certification"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'شهاده  ' : "Certification";
		}else if($row->object_type == "lessons"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'درس  ' : "Lesson";
		}else if($row->object_type == "question"){
			$html_notification .= ( $obj_lg->GETLANG() == "ar" ) ? 'اختبار  ' : "Question";
		}

		$html_notification  .= '</span>';
		$html_notification  .= '</a>';
		$html_notification  .= '</li>';
	}
}
view::replace("[admin-name]",  	   $name);
view::replace("[admin-image]",     $image_profile);

view::replace("[pageurl]",   			$pageurl	);
view::replace("[html_notification]",    $html_notification			);
view::replace("[lang]", 				$obj_lg->GETLANG());
view::replace("[username]",  			$name		);
view::replace("[user-profile]",  		$image_profile		);
view::replace("[url_client]", 			URL_HOST_Client );
view::replace("[margin_auto]", 			$margin_auto );
//
$request_id 		= "";
if(isset($_GET["url"])){
	$params 			= explode("/" , $_GET["url"]);
	if( $params[count($params) - 1] != $pagename){
		$request_id 		= "/".$params[count($params) - 1];
	}
}

view::replace("[pagename]",    $pagename.$request_id);
view::display();
?>
