<?php
// Handle certificate deletion FIRST before any output
if(isset($_POST['save']) && $_POST['deleteing'] == "savedata"){
    $id_delete = strip_tags($_POST['id_delete']);

    try {
        // Check if certificate belongs to this team
        $check_cert = $obj_db->get('team_certification', '*', array('id', '=', $id_delete));
        if($check_cert && $check_cert->count() > 0) {
            $cert = $check_cert->first();
            if($cert->team_id == $obj_user->id) {
                $result_del = $obj_db->delete("team_certification", array('id','=',$id_delete));

                if($result_del == true){
                    try {
                        notification::notification_team_delete_certification($obj_user->id, $id_delete);
                    } catch (Exception $e) {
                        // Notification failed but deletion succeeded
                    }
                    $redirect_url = "https://wafeeq.com/dashboard-team/{$obj_lg->GETLANG()}/certification?deleted=1";
                } else {
                    $redirect_url = "https://wafeeq.com/dashboard-team/{$obj_lg->GETLANG()}/certification?deleted=0";
                }
            } else {
                // Permission denied
                $redirect_url = "https://wafeeq.com/dashboard-team/{$obj_lg->GETLANG()}/certification?deleted=0";
            }
        } else {
            // Certificate not found
            $redirect_url = "https://wafeeq.com/dashboard-team/{$obj_lg->GETLANG()}/certification?deleted=0";
        }

    } catch (Exception $e) {
        $redirect_url = "https://wafeeq.com/dashboard-team/{$obj_lg->GETLANG()}/certification?deleted=0";
    }

    header("Location: $redirect_url");
    exit;
}

// Start output buffering to prevent header issues
ob_start();

$msg_search = "";
$msg_delete = "";

// Check for deletion messages
if(isset($_GET['deleted'])) {
    if($_GET['deleted'] == '1') {
        $msg_delete = "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>";
    } elseif($_GET['deleted'] == '0') {
        $msg_delete = "<label class='alert alert-danger' style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
    }
}

// Loading Services

$html_data  = "";
function DrawRow($count , $line , $obj_lg){
  $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image        =  "img/no-image.svg";

  if( $line->image != "" ){
    $image = "../".$line->image;
  }else{
    $image        =  "img/no-image.svg";
  }

  $html_data 	 .='<td data-label="Image"><img class="img-col" src="'.      $image .'" /></td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("certification-7").'">'.  $name .'</td>';
  

  $txt_active   = ($line->is_active == "0" ) ? "<span class='en alert alert-warning'>Active</span> <span class='ar alert alert-warning'>غير مفعل</span>" : "<span class='en alert alert-success'>Active</span> <span class='ar alert alert-success'>مفعل</span>";
  $html_data 	 .='<td data-label="'.$obj_lg->get("certification-11").'">'.  $txt_active .'</td>';

  $html_data 	 .='<td data-label="'.$obj_lg->get("certification-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("certification-13").'">';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/certification-details/'.$line->id.'"><img src="img/view.svg" /></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/certification-edit/'.$line->id.'"><img src="img/edit.svg" /> </a>';
  $html_data 	 .= '<a class="btn-del" onclick="OnDelete(\''. $line->id .'\');" data-toggle="modal" data-target="#del_Modal"><img src="img/delete.svg" /></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$html_cities = "";

$html_services 	 = "";
$result_users    = $obj_db->get('team_certification',"*",array('team_id',"=",$obj_user->id));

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
  $html_data 	 .='<td colspan="6" class="notfound">';
  $html_data   .= $obj_lg->get('certification-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("team_certification",array('name_ar','name_en' , "desc_en" , "desc_ar" ,"keywords" ),$keywords);
    $msg_search = $obj_lg->get("general-result-search"). "( " . $getkeywords . " ) ";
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
        $html_data   .= $obj_lg->get('certification-4');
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
view::replace("[pagename]",    	$pagename);

// Clean output buffer before display
ob_end_clean();
view::display();
?>
