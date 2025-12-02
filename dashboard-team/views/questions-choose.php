<?php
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
  
  // Build column content - show text, image, and video if available
  $col_um = "";
  
  // Add text if available
  if(!empty($name)) {
    $col_um = "<div style='margin-bottom: 5px; font-weight: bold;'>".$name."</div>";
  }
  
  // Add image preview if available
  if(!empty($line->image)) {
    $image_html = "<div style='margin: 5px 0;'>
      <img class='img-col' src='../".$line->image."' 
           style='max-width: 120px; max-height: 80px; border: 1px solid #ddd; padding: 2px; cursor: pointer;' 
           onclick='showImagePreview(\"../".$line->image."\")' 
           title='Click to view full size' />
    </div>";
    $col_um .= $image_html;
  }
  
  // Add video preview if available
  if(!empty($line->video)) {
    $video_html = "<div style='margin: 5px 0;'>
      <iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$line->video."/iframe' 
              style='border: none; width: 120px; height: 68px; cursor: pointer;' 
              allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' 
              allowfullscreen='true'
              title='Video preview'></iframe>
    </div>";
    $col_um .= $video_html;
  }
  
  // Show placeholder if nothing available
  if(empty($col_um)) {
    $col_um = "<img class='img-col' src='img/no-image.svg' style='opacity: 0.5;' />";
  }
 
  $html_data 	 .='<td data-label="Content">'.  $col_um .'</td>';
  //$html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-8").'"></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("questions-choose-9").'">'.  $row_question .'</td>';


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

$html_cities 	 = "";
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);

		$result_del = $obj_db->delete("questions_choose",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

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
view::replace("[html_data]",      $html_data);
view::replace("[question_id]",    $question_id);
view::replace("[pagename]",    			$pagename);
view::display();
?>
