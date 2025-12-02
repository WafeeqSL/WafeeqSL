<?php
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
// Loading Services
$html_services 	 = "";
$params = ($obj_user->group_id == "1") ? array('manager_team_id',"=",$obj_user->id) :array('team_id',"=",$obj_user->id);
$result_services = $obj_db->get('request_unregister',"*", $params);
if($result_services->count() > 0){
  $arr_service = $result_services->results();
  $count = 0;
  $arr_service = array_reverse( $arr_service );
  foreach( $arr_service as $line){
    if($line->status == "working" || $line->status == "finished" || $line->status == "finished_team"){
      $html_services 	 .='<tr>';
      $html_services 	 .='<td data-label="Num">'. $line->id.'</td>';
      $html_services 	 .='<td data-label="Name">'.  $line->service_name .'</td>';
      $html_services 	 .='<td data-label="Type">'.   returnservice_name(  $obj_services , $line->service_id , $obj_lg->GETLANG() ).'</td>';
      $html_services 	 .='<td data-label="Status">'. $line->status .'</td>';
      $html_services 	 .='<td data-label="DataCreated">'.$line->datecreated.'</td>';
      $html_services 	 .='<td data-label="link">';

      if($obj_user->group_id == "1"){
        $html_services   .='<a class="lnk_chat" href="'.$obj_lg->GETLANG().'/chat-view/'.$line->id.'" >'. $obj_lg->get('chat-17') .'</a>';
      }else{
        $html_services   .='<a class="lnk_chat" href="'.$obj_lg->GETLANG().'/request-chat/'.$line->id.'" >'. $obj_lg->get('requests-16') .'</a>';
      }
      $html_services 	 .='</td>';
      $html_services 	 .='</tr>';
      $count ++;
    }
  }

  if($count == 0){
    $html_services 	 .='<tr>';
    $html_services 	 .='<td colspan="6">';
    $html_services   .= $obj_lg->get('requests-4');
    $html_services 	 .='</td>';
    $html_services 	 .='</tr>';
  }
}else{
$html_services 	 .='<tr>';
$html_services 	 .='<td colspan="6">';
$html_services   .= $obj_lg->get('requests-4');
$html_services 	 .='</td>';
$html_services 	 .='</tr>';
}

view::replace("[html_services]",$html_services);
view::display();
?>
