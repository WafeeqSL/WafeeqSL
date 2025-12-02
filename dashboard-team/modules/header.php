<?php
	view::readfile("header");
	view::replace("[language]", $obj_lg->GETLANG());
	$display_en		= "display:none;";
	$display_ar		= "display:none;";
	$pageurl 		= "";
	$display_chat = "";
	if(isset($_GET["url"])){
		$pageurl = str_replace("en/", "", $_GET["url"]);
		$pageurl = str_replace("ar/", "",$pageurl);
	}
	if( $obj_lg->GETLANG() == "en"){
		$display_en		= "display:none;";
		$display_ar		= "display:block;";
	}else{
		$display_en		= "display:block;";
		$display_ar		= "display:none;";
	}
	$title = $obj_lg->get($pagename."-title") ;
	/*
if($obj_user->is_replay_chat == "1"){
	$display_chat = "display:block;";
}else{
	$display_chat = "display:none;";
}
*/

//Dashboard Team
$is_admin = $obj_lg->get("header-19");
view::replacepage("header",  	$obj_lg, 40);
view::replace("[pageurl]",   	$pageurl);
view::replace("[display_en]",	$display_en);
view::replace("[display_ar]",	$display_ar);

view::replace("[username]",  	__short( $obj_user->name_en , 6 )  );
view::replace("[user_id]", 	 	$obj_user->id);
view::replace("[is-admin]" , 	$is_admin);
view::replace("[display_chat]" , 	$display_chat);
view::replace("[url_team]",  	URL_HOST_Team);
view::replace("[title]" , 	 	$title);


$html_notification = '';
/*
$result_not 		= $obj_db->get('alarm',"*",array('isread',"=","0"));
if($result_not->count() > 0){
	$arr = array_reverse ( $result_not->results() );
	foreach( $arr as $line){
        if($line->teamid == $obj_user->id){
            $html_notification .= '<li>';
			$html_notification .= '<a href="'.$obj_lg->GETLANG()."/".$line->link.'">';
			//$html_notification .= '<div class="notification-icon">';
			//$html_notification .= '<span class="adminpro-icon adminpro-checked-pro"></span>';
			//$html_notification .= '</div>';
			$html_notification .= '<div class="notification-content">';
			$html_notification .= '<span class="notification-date">'.$line->datecreated.'</span>';
			$html_notification .= '<h2>'.$line->title.'</h2>';
			$para = str_replace("<br/>","",$line->message);
			$html_notification .= '<p>'.$para.'</p>';
			$html_notification .= '</div>';
			$html_notification .= '</a>';
			$html_notification .= '</li>';
			
        }
	}
}
view::replace("[count_notification]",$result_not->count());
*/
view::replace("[html_notification]",$html_notification);
view::replace("[URL_LOADNTEAMNOT]" ,URL_LOADNTEAMNOT);

view::display();
?>
