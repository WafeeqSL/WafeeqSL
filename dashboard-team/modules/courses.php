<?php

// Start output buffering to prevent header issues
ob_start();

$msg_search = "";
// Loading Services

$html_data  = "";
function DrawRow($count , $line , $obj_lg){
  $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  $desc = ($obj_lg->GETLANG() == "en") ? $line->desc_en : $line->desc_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image        =  "img/no-image.svg";

  $arr_images = json_decode( $line->images );
  if( $arr_images != "" ){
    if(is_array($arr_images) && count($arr_images) > 0)
        $image = "../".$arr_images[0];
    else{
        $image        =  "img/no-image.svg";
    }
  }

  $html_data 	 .='<td data-label="Image"><img class="img-col" src="'. $image .'" /></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-7").'">'.  $name .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-8").'">'.  $desc .'</td>';
  $txt_price    = ($line->price == "0" || $line->price == "") ? " <span class='en'>Free</span> <span class='ar'>مجاني</span>" : $line->price ;
  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-9").'">'.  $txt_price .'</td>';


  $txt_active   = ($line->is_active == "0" ) ? "<span class='en alert alert-warning'>Active</span> <span class='ar alert alert-warning'>غير مفعل</span>" : "<span class='en alert alert-success'>Active</span> <span class='ar alert alert-success'>مفعل</span>";
  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-11").'">'.  $txt_active .'</td>';

  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("courses-13").'">';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/courses-details/'.$line->id.'"><img src="img/view.svg" /></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/courses-edit/'.$line->id.'"><img src="img/edit.svg" /> </a>';
  $html_data 	 .= '<a class="btn-del"  onclick="OnDelete(\''. $line->id .'\');" data-toggle="modal" data-target="#del_Modal"><img src="img/delete.svg" /></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";

// Handle course deletion
if(isset($_POST['save']) && $_POST['save'] && $_POST['deleteing'] == "savedata"){
    // Clean all output buffers first
    while(ob_get_level()) {
        ob_end_clean();
    }

    $id_delete = strip_tags($_POST['id_delete']);
    $lang = $obj_lg->GETLANG();

    try {
        // Check if course belongs to this team
        $check_course = $obj_db->get('courses', '*', array('id', '=', $id_delete));
        if($check_course && $check_course->count() > 0) {
            $course = $check_course->first();
            if($course->team_id == $obj_user->id) {
                $result_del = $obj_db->delete("courses", array('id','=',$id_delete));

                if($result_del == true){
                    try {
                        notification::notification_team_delete_course($obj_user->id, $id_delete);
                    } catch (Exception $e) {
                        // Notification failed but deletion succeeded
                    }
                    $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=1";
                } else {
                    $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=0";
                }
            } else {
                // Permission denied
                $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=0";
            }
        } else {
            // Course not found
            $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=0";
        }

    } catch (Exception $e) {
        $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses?deleted=0";
    }

    header("Location: $redirect_url");
    exit;
}
// Check for deletion messages
if(isset($_GET['deleted'])) {
    if($_GET['deleted'] == '1') {
        $msg_delete = "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>";
    } elseif($_GET['deleted'] == '0') {
        $msg_delete = "<label class='alert alert-danger' style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
    }
}

$html_services 	 = "";
$result_users    = $obj_db->get('courses',"*",array('team_id',"=",$obj_user->id));

if($result_users->count() > 0){
  $arr_service = array_reverse( $result_users->results() );
  $count = 1;
  $html_data = "";
  foreach( $arr_service as $line){
    $html_data 	 .= DrawRow($count , $line , $obj_lg);
    $count ++;
  }
}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="8" class="notfound">';
  $html_data   .= $obj_lg->get('courses-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("courses",array('name_ar','name_en' , "desc_en" , "desc_ar" ,"keywords" ),$keywords);
    $msg_search = $obj_lg->get("general-result-search"). " ( " . $getkeywords . " ) ";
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
        $html_data 	 .='<td colspan="8" class="notfound">';
        $html_data   .= $obj_lg->get('courses-4');
        $html_data 	 .='</td>';
        $html_data 	 .='</tr>';
      }
  }
}

// Initialize view system after all processing is complete
view::readfile($pagename);
view::replace("[language]",  $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
view::replace("[msg_search]",   $msg_search);
view::replace("[msg_delete]",   $msg_delete);
view::replace("[html_data]",    $html_data);
view::replace("[pagename]",    			$pagename);

// Clean output buffer before display
ob_end_clean();
view::display();
?>
