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

  $html_data    = "";
  $html_data 	  .='<tr>';
  $html_data 	  .='<td data-label="#">'.$count.'</td>';
  $image_ar     = ($line->image_ar == "")  ? '<img class="img-col" src="../img/no-image.svg" />' :  '<img class="img-col" src="../'.$line->image_ar.'" />';
  $image_en     = ($line->image_en == "")  ? '<img class="img-col" src="../img/no-image.svg" />' :  '<img class="img-col" src="../'.$line->image_en.'" />';

  $html_data 	 .='<td data-label="'.$obj_lg->get("sign-language-8").'">'.  $name .'</td>';
  $html_data 	 .='<td data-label="Image"> '.$image_ar .'</td>';
  $html_data 	 .='<td data-label="Image">'. $image_en .'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("sign-language-12").'">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="'.$obj_lg->get("sign-language-13").'">';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/sign-language-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
 
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

$html_cities 	 = "";
$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);

		$result_del = $obj_db->delete("sign_language",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	 = "";
$result_users    = $obj_db->get("sign_language","*",array('id',">",0));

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
  $html_data   .= $obj_lg->get('sign-language-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("sign-language",array('name_ar','name_en' , "key" ),$keywords);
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
