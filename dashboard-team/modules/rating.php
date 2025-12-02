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

$html_data  = "";
function DrawRow($count , $line , $arr_users , $arr_courses , $obj_lg){
  $html_data    = "";
  if(in_array_course($arr_courses , $line->course_id)){
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';

    $course_name  = ($obj_lg->GETLANG() == "en") ? returnvalue($arr_courses , $line->course_id)->name_en : returnvalue($arr_courses , $line->course_id)->name_ar;
    $html_data 	 .='<td data-label="'.$obj_lg->get("course_rating-8").'">'.  returnvalue($arr_users , $line->user_id)->name .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("course_rating-9").'">'.  $course_name  .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("course_rating-10").'">'. $line->rating .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("course_rating-11").'">'. $line->comment .'</td>';

    $html_data 	 .='<td data-label="'.$obj_lg->get("course_rating-12").'">'.$line->datecreated.'</td>';
    $html_data 	 .='</tr>';
  }
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);

		$result_del = $obj_db->delete("course_rating",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	 = "";
$res_users       = $obj_db->get('users',"*",array('id',">","0"));
$arr_users       = $res_users->results();

$res_courses       = $obj_db->get('courses',"*",array('team_id',"=",$obj_user->id));
$arr_courses       = $res_courses->results();

$res_rating    = $obj_db->get('course_rating',"*",array('id', ">","0"));
if($res_rating->count() > 0){
  $arr_service = array_reverse( $res_rating->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $html_data 	 .= DrawRow($count , $line , $arr_users , $arr_courses , $obj_lg);
    $count ++;
  }

  if($html_data == ""){
    $html_data 	 .='<tr>';
    $html_data 	 .='<td colspan="6" class="notfound">';
    $html_data   .= $obj_lg->get('rating-13');
    $html_data 	 .='</td>';
    $html_data 	 .='</tr>';
  }

}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="6" class="notfound">';
  $html_data   .= $obj_lg->get('rating-13');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("course_rating",array('comment','rating' , "id" ),$keywords);
    $msg_search = "عرض نتائج البحث عن طريق ( " . $getkeywords . " ) ";
    if($result == true){
        $html_data 	 ='';     $count = 1;
        $arr_service = array_reverse( $result );        
        foreach($arr_service as $line)
        {
          $html_data 	 .= DrawRow($count , $line , $arr_users , $arr_courses , $obj_lg);
          $count ++;
        }
      }else{
        $html_data 	 ='<tr>';
        $html_data 	 .='<td colspan="7" class="notfound">';
        $html_data   .= $obj_lg->get('rating-13');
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
