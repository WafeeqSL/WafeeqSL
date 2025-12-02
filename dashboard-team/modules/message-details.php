<?php
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$request_id = "";
$date_created   = "";
$title   = "";      $message = "";

$params 						 = explode("/" , $_GET["url"]);
$request_id 		     = $params[count($params) - 1];
$html_services 	     = "";
$result_request      = $obj_db->get('message_team',"*",array('id',"=",$request_id));
if($result_request->count() > 0){
  $row_request    = $result_request->first();
  $date_created   = $row_request->datecreated;
  $title          = $row_request->title;
  $message        = $row_request->message;
}else{
  $html_services = $obj_lg->get('services-4');
}

view::replace("[request_id]",   $request_id);
view::replace("[title]",        $title);
view::replace("[message]",      $message);
view::replace("[datecreated]",  $date_created);
view::display();
?>
