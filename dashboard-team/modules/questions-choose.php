<?php
// Handle deletion FIRST before view initialization
$msg_delete = "";
if(isset($_POST['save']) && $_POST['save'] && $_POST['deleteing'] == "savedata"){
    $id_delete = isset($_POST['id_delete']) ? strip_tags($_POST['id_delete']) : '';

    // Debug logging
    error_log("CHOICE DELETE DEBUG: id_delete = '" . $id_delete . "'");
    error_log("CHOICE DELETE DEBUG: POST data = " . print_r($_POST, true));

    // Basic validation - ensure we have an ID to delete
    if(empty($id_delete)) {
        $msg_delete = "<label class='alert alert-danger' style='display:block;'>Error: No choice selected for deletion. ID received: '{$id_delete}'</label>";
    } else {
        try {
            // Simple delete process like the main dashboard
            $result_del = $obj_db->delete("questions_choose", array('id','=',$id_delete));
            if($result_del == true) {
                $msg_delete = "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>";
            } else {
                $msg_delete = "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
            }
        } catch (Exception $e) {
            $msg_delete = "<label class='alert alert-danger' style='display:block;'>Delete error: " . $e->getMessage() . "</label>";
        }
    }
}

// Now initialize view system
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_search = "";
// Loading Services

$html_data  = "";
function DrawRow($count , $line , $arr_questions , $obj_lg){
  $obj_question   = returnvalue($arr_questions , $line->question_id);

  $name         = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  $row_question = ($obj_lg->GETLANG() == "en") ? $obj_question->title_en : $obj_question->title_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  
  // Build column content - show text and image if available
  $col_um = "";
  
  // Add text if available
  if(!empty($name)) {
    $col_um = "<div style='margin-bottom: 5px; font-weight: bold;'>".$name."</div>";
  }
  
  // Add image preview if available
  if(!empty($line->image)) {
    // Try different possible paths
    $possible_paths = [
        "../".$line->image,                    // Original path
        "../uploads/questions/".$line->image,  // Direct in questions dir  
        "../".$line->image,                    // If already has full path
    ];
    
    $image_path = $possible_paths[0]; // Use first as default
    
    $image_html = "<div style='margin: 5px 0;'>
      <img class='img-col' src='".$image_path."' 
           style='max-width: 120px; max-height: 80px; border: 1px solid #ddd; padding: 2px; cursor: pointer; border-radius: 4px; background: #f8f9fa;' 
           onclick='showImagePreview(\"".$image_path."\")' 
           title='Click to view full size'
           onerror='this.style.display=\"none\"; this.nextSibling.style.display=\"block\";' />
      <div style='display:none; text-align:center; padding:10px; color:#999; border:1px dashed #ddd; border-radius:4px; font-size:11px;'>
        Image: ".$line->image."
      </div>
    </div>";
    $col_um .= $image_html;
  }
  
  // Show placeholder if nothing available
  if(empty($col_um)) {
    $col_um = "<div style='text-align: center; color: #999; font-style: italic; padding: 10px;'>No content</div>";
  }
 
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-9").'">'.  $col_um .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-10").'">'.  $row_question .'</td>';


  $txt_correct  = ($line->is_correct == "1") ? 
                   (($obj_lg->GETLANG() == "en") ? "Correct Answer" : "اجابه صحيحه") : 
                   (($obj_lg->GETLANG() == "en") ? "Wrong Answer" : "اجابه خطأ");
  $txt_active   = '<span class="badge '.($line->is_correct == "1" ? 'bg-success' : 'bg-danger').'">'.$txt_correct.'</span>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-11").'">'.  $txt_active .'</td>';

  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-13").'">';
  
  //$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-choose/'.$line->id.'"><i class="bx bx-category-alt"></i></a>';
  //$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-choose-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/questions-choose-edit/'.$line->id.'"><img src="img/edit.svg" /> </a>';
  $html_data 	 .= '<a class="btn-del" data-toggle="modal" data-target="#del_Modal" onclick="OnDelete(\''. $line->id .'\');"><img src="img/delete.svg" /></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$html_cities = "";

$html_services 	  = "";
$team_id          = $obj_user->id;

// Get only questions that belong to this team
$res_c            = $obj_db->query("
    SELECT q.* 
    FROM questions q 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE c.team_id = ?
", array($team_id));
$arr_c            = $res_c->results();

$params 		  = explode("/" , $_GET["url"]);
$question_id 	= $params[count($params) - 1];

// Verify that this question belongs to the instructor's team
$question_check = $obj_db->query("
    SELECT q.id 
    FROM questions q 
    INNER JOIN courses c ON q.course_id = c.id 
    WHERE q.id = ? AND c.team_id = ?
", array($question_id, $team_id));

if($question_check->count() == 0) {
    // Redirect if trying to access a question that doesn't belong to this team
    header("Location: " . $obj_lg->GETLANG() . "/questions");
    exit;
}

$result_users     = $obj_db->get('questions_choose',"*",array('question_id',"=",$question_id));
if($result_users->count() > 0){
  $arr_service = array_reverse( $result_users->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $html_data 	 .= DrawRow($count , $line , $arr_c , $obj_lg);
    $count ++;
  }
}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="6" class="notfound">';
  $html_data   .= $obj_lg->get('questions-choose-14');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("questions_choose",array('name_ar','name_en'),$keywords);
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
        $html_data   .= $obj_lg->get('questions-choose-14');
        $html_data 	 .='</td>';
        $html_data 	 .='</tr>';
      }
  }
}

view::replace("[msg_search]",     $msg_search);
view::replace("[msg_delete]",     $msg_delete);
view::replace("[html_data]",      $html_data);
view::replace("[question_id]",    $question_id);
view::replace("[pagename]",    			$pagename);
view::display();
?>
