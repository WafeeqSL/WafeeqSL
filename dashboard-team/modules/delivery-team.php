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
  $count = 1;
  	foreach( $arr_service as $line){
      if($line->status == "finished_team"){
        $arr_delivery = $obj_db->get('request_finished_team',"*", array('request_id',"=",$line->id));
        $arr_delivery = $arr_delivery->results();
          foreach( $arr_delivery as $row){
            $html_services 	 .='<tr>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-15").'">'.$line->id.'</td>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-8").'">'.$line->service_name .'</td>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-9").'">'.returnservice_name(  $obj_services , $line->service_id , $obj_lg->GETLANG() ).'</td>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-10").'">'. $row->status .'</td>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-12").'">'.$row->datecreated.'</td>';
            $html_services 	 .='<td data-label="'.$obj_lg->get("delivery-team-13").'">';
            $html_services   .='<a class="lnk_delivery_team" href="'.$obj_lg->GETLANG().'/request-team/'.$line->id.'" >'. $obj_lg->get('requests-17') .'</a>';
            $html_services 	 .='</td>';
            $html_services 	 .='</tr>';
            $count ++;
          }
    }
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
