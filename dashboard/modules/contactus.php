<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_search = "";
// Loading Services


function DrawRow($count , $line , $obj_lg){
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-8").'">'.  $line->name .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-9").'">'.  $line->subject .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-10").'">'. $line->message .'</td>';


  $txt_read   = ($line->is_read == "0" ) ? " غير مقروء " : " مقروء ";
  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-11").'">'.  $txt_read .'</td>';

  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("contactus-13").'">';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/contactus-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  //$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/contactus-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);

		$result_del = $obj_db->delete("contact_us",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	 = "";
$res_    = $obj_db->get('contact_us',"*",array('id',">",0));

if($res_->count() > 0){
  $arr_service = array_reverse( $res_->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $html_data 	 .= DrawRow($count , $line , $obj_lg);
    $count ++;
  }
}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="6" class="notfound">';
  $html_data   .= $obj_lg->get('contactus-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("contact_us",array('name', 'subject' , 'message' , 'ipaddress'),$keywords);
    $msg_search = $obj_lg->get("general-search") ." ( " . $getkeywords . " ) ";
    if($result == true){
        $html_data 	 ='';     $count = 1;
        $arr_service = array_reverse( $result );        
        foreach($arr_service as $line)
        {
          $html_data 	 .= DrawRow($count , $line , $obj_lg);
          $count ++;
        }
      }else{
        $html_data 	 ='<tr>';
        $html_data 	 .='<td colspan="7" class="notfound">';
        $html_data   .= "عفوا لا توجد نتائج";
        $html_data 	 .='</td>';
        $html_data 	 .='</tr>';
      }
  }
}

view::replace("[msg_search]",   $msg_search);
view::replace("[html_data]",    $html_data);
view::replace("[pagename]",     $pagename);

view::display();
?>
