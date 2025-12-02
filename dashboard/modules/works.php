<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_search = "";
$html_data  = "";       $html_grid  = "";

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
  $html_data 	 .='<td data-label="'.$obj_lg->get("works-8").'">'.  $name .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("works-8").'">'.  $desc .'</td>';


  $txt_active   = ($line->is_active == "0" ) ? " غير مفعل " : " مفعل ";
  $html_data 	 .='<td data-label="'.$obj_lg->get("works-11").'">'.  $txt_active .'</td>';

  $html_data 	 .='<td data-label="'.$obj_lg->get("works-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("works-13").'">';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/works-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/works-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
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

		$result_del = $obj_db->delete("works",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	 = "";
$result_users    = $obj_db->get('works',"*",array('id',">",0));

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
  $html_data   .= $obj_lg->get('works-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("works",array('name_ar','name_en' , "desc_en" , "desc_ar" ,"type" ),$keywords);
    $msg_search = "عرض نتائج البحث عن طريق ( " . $getkeywords . " ) ";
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
        $html_data 	 .='<td colspan="6" class="notfound">';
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
