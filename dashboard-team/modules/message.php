<?php
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);
		$result_del = $obj_db->delete("message_team",array('id','=',$id_delete));
	  $msg_delete = ($result_del == true) ? "<label class='label label-success' style='display:block;'><h5> Success Deleteing Row </h5></label>" : "<label class='label label-danger'  style='display:block;'><h5> Fail Deleting Row </h5></label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

// Loading Services
$html_msg 	 = "";
$result_msg  = $obj_db->get('message_team',"*",array('team_id',"=",$obj_user->id));
if($result_msg->count() > 0){
    $arr_msg = $result_msg->results();
    $count = 1;
  	foreach( $arr_msg as $line){
      $html_msg 	 .='<tr>';
      $html_msg 	 .='<td data-label="#">'.$count.'</td>';
      $html_msg 	 .='<td data-label="'.$obj_lg->get("message-8").'">'.   $line->title .'</td>';
      $html_msg 	 .='<td data-label="'.$obj_lg->get("message-9").'">'. $line->message .'</td>';
      $html_msg 	 .='<td data-label="'.$obj_lg->get("message-10").'">'. $line->isread .'</td>';
      $html_msg 	 .='<td data-label="'.$obj_lg->get("message-11").'">'.$line->datecreated.'</td>';
      $html_msg 	 .='<td data-label="'.$obj_lg->get("message-12").'"> <a class="lnk_details" href="'.$obj_lg->GETLANG().'/message-details/'.$line->id.'" >'. $obj_lg->get('message-13') .'</a>';
      $html_msg    .='<a class="lnk_cancel" onclick="OpenModelDelete('. $line->id .');" data-toggle="modal" data-target="#DeleteModal">'. $obj_lg->get('message-14') .'</a>';
      $html_msg 	 .='</td>';
      $html_msg 	 .='</tr>';
      $count ++;
    }
}else{
  $html_msg 	 .='<tr>';
  $html_msg 	 .='<td colspan="6">';
  $html_msg    .= $obj_lg->get('message-4');
  $html_msg    .= '</td>';
  $html_msg    .='</tr>';
}
view::replace("[html_message]",$html_msg);
view::display();
?>
