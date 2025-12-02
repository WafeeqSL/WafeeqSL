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
function DrawRow($count , $line , $arr_courses , $obj_lg){
  $html_data    = "";

  $name         = ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
  $row_course   = ($obj_lg->GETLANG() == "en") ? $line->course_name_en : $line->course_name_ar;
  
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image        =  ($line->image == "") ? "img/no-image.svg" : "../" . $line->image ;

  $html_data 	 .='<td data-label="Image"><img class="img-col" src="'.  $image .'" /></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-8").'">'.  $name .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-9").'">'.  $row_course .'</td>';


  $txt_active   = "";
  if($line->is_active == "1" ){
    $txt_active = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
  }else{
    $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
  }
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-11").'">'.  $txt_active .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-13").'">';
  
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-choose/'.$line->id.'"><img src="img/questions.svg" /></a>';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-details/'.$line->id.'"><img src="img/view.svg" /></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/questions-edit/'.$line->id.'"><img src="img/edit.svg" /> </a>';
  $html_data 	 .= '<a class="btn-del" data-toggle="modal" data-target="#del_Modal" onclick="OnDelete(\''. $line->id .'\');"><img src="img/delete.svg" /></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";

// Check for deletion success message
if(isset($_GET['deleted']) && $_GET['deleted'] == 'success') {
  $msg_delete = "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>";
}
if(isset($_POST['save'])){
  if($_POST['save'] && isset($_POST['deleteing']) && $_POST['deleteing'] == "savedata" ){
    $id_delete = strip_tags($_POST['id_delete']);

    // Delete related question choices first to avoid foreign key issues
    $obj_db->delete("questions_choose", array('question_id', '=', $id_delete));

    // Delete the question
    $result_del = $obj_db->delete("questions", array('id', '=', $id_delete));

    if($result_del == true){
      // Try notification but don't let it break the flow
      try {
        if(class_exists('Notification') && isset($obj_user) && isset($obj_user->id)) {
          Notification::notification_team_delete_question($obj_user->id, $id_delete);
        }
      } catch (Exception $e) {
        // Ignore notification errors
      }

      // Redirect to prevent blank page and show success
      header("Location: " . $obj_lg->GETLANG() . "/questions?deleted=success");
      exit();
    } else {
      $msg_delete = "<label class='alert alert-danger' style='display:block;'> " . $obj_lg->get("general-2") . "</label>";
    }
  }
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	  = "";
$team_id          = $obj_user->id;

$res_c            = $obj_db->get('courses',"*",array('team_id',"=",$team_id));
$arr_c            = $res_c->results();
// Get questions that belong to courses owned by this team, with course names
$result_users     = $obj_db->query("
    SELECT q.*, c.name_en as course_name_en, c.name_ar as course_name_ar 
    FROM questions q 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE c.team_id = ?
    ORDER BY q.id DESC
", array($team_id));

if($result_users->count() > 0){
  $arr_service = array_reverse( $result_users->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $row_html = DrawRow($count , $line , $arr_c , $obj_lg);
    $html_data .= $row_html;
    $count ++;
  }

  if($html_data == ""){
    $html_data 	 .='<tr>';
    $html_data 	 .='<td colspan="7" class="notfound">';
    $html_data   .= $obj_lg->get('questions-14');
    $html_data 	 .='</td>';
    $html_data 	 .='</tr>';
  }

}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="7" class="notfound">';
  $html_data   .= $obj_lg->get('questions-14');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    // Search questions that belong to courses owned by this team
    $search_results = $obj_db->query("
        SELECT q.*, c.name_en as course_name_en, c.name_ar as course_name_ar 
        FROM questions q 
        INNER JOIN courses c ON q.course_id = c.id 
        WHERE c.team_id = ? 
        AND (q.title_ar LIKE ? OR q.title_en LIKE ?)
        ORDER BY q.id DESC
    ", array($team_id, "%$keywords%", "%$keywords%"));
    
    $msg_search = $obj_lg->get("general-result-search"). " ( " . $getkeywords . " ) ";
    if($search_results && $search_results->count() > 0){
        $html_data 	 = '';     
        $count = 1;
        $arr_service = array_reverse($search_results->results());        
        foreach($arr_service as $line)
        {
          $html_data 	 .= DrawRow($count , $line , $arr_c , $obj_lg);
          $count ++;
        }
      }else{
        $html_data 	 ='<tr>';
        $html_data 	 .='<td colspan="7" class="notfound">';
        $html_data   .= $obj_lg->get('questions-14');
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
