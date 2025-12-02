<?php
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_search = "";
// Loading Services

function in_array_course($arr_courses , $id_val){
  foreach($arr_courses as $row){
    if($row->id == $id_val) return true;
  }
  return false;
}
function DrawRow($count , $line , $arr_c , $obj_lg){
  $html_data    = "";
  if(in_array_course($arr_c , $line->course_id)){
    $name         = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-8").'">'.  $name .'</td>';
  
    $obj_course   = returnvalue($arr_c , $line->course_id);
    $course_name  = ($obj_lg->GETLANG() == "en") ? $obj_course->name_en :$obj_course->name_ar;
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $course_name .'</td>';
  
    $txt_active   = ($line->is_active == "0" ) ? "<span class='en alert alert-warning'>Active</span> <span class='ar alert alert-warning'>غير مفعل</span>" : "<span class='en alert alert-success'>Active</span> <span class='ar alert alert-success'>مفعل</span>";
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-11").'">'.  $txt_active .'</td>';
  
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-12").'">'.$line->datecreated.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-13").'">';
    $html_data   .='<a class="btn-more" href="'.$obj_lg->GETLANG().'/lessons-details/'.$line->id.'"><img src="img/view.svg" /></a>';
    $html_data 	 .='<a class="btn-edit" href="'.$obj_lg->GETLANG().'/lessons-edit/'.$line->id.'"><img src="img/edit.svg" /> </a>';
    $html_data 	 .='<a class="btn-del" data-toggle="modal" data-target="#del_Modal" onclick="OnDelete(\''. $line->id .'\');"><img src="img/delete.svg" /></a>';
    $html_data 	 .='</td>';
    $html_data 	 .='</tr>';
  }
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);
		$result_del = $obj_db->delete("lessons",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
  }
}
view::replace("[msg_delete]",$msg_delete);

$res_c        = $obj_db->get('courses',"*",array('team_id',"=",$obj_user->id));
$arr_c        = $res_c->results();

$html_data 	 = "";
$res_        = $obj_db->get('lessons',"*",array('id',">",0));

if($res_->count() > 0){
  $arr_service = array_reverse( $res_->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $html_data 	 .= DrawRow($count , $line , $arr_c , $obj_lg);
    $count ++;
  }

  if($html_data == ""){
    $html_data 	 .='<tr>';
    $html_data 	 .='<td colspan="6" class="notfound">';
    $html_data   .= $obj_lg->get('lessons-14');
    $html_data 	 .='</td>';
    $html_data 	 .='</tr>';
  }
}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="6" class="notfound">';
  $html_data   .= $obj_lg->get('lessons-14');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("lessons",array('name_ar','name_en'),$keywords);
    $msg_search = $obj_lg->get("general-result-search"). " ( " . $getkeywords . " ) ";
    if($result == true){
        $html_data 	 ='';     $count = 1;
        $arr_service = array_reverse( $result );        
        foreach($arr_service as $line)
        {
          $html_data 	 .= DrawRow($count , $line , $arr_c , $obj_lg);
          $count ++;
        }
      }else{
        $html_data 	 ='<tr>';
        $html_data 	 .='<td colspan="6" class="notfound">';
        $html_data   .=  $obj_lg->get('lessons-14');
        $html_data 	 .='</td>';
        $html_data 	 .='</tr>';
      }
  }
}

view::replace("[msg_search]",   $msg_search);
view::replace("[html_data]",    $html_data);

view::replace("[pagename]",    			$pagename);
view::display();
?>
