<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg_search = "";
$html_data  = "";       $html_grid  = "";

$html_data  = "";
function DrawRowQuestions($count , $line , $arr_courses , $obj_lg){
  $obj_course   = returnvalue($arr_courses , $line->course_id);

  $name         = ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
  $row_course   = ($obj_lg->GETLANG() == "en") ? $obj_course->name_en : $obj_course->name_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  $image        =  ($line->image == "") ? "img/no-image.svg" : "../".$line->image ;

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
  
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-choose/'.$line->id.'"><i class="bx bx-category-alt"></i></a>';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/questions-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/questions-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}
function DrawGrid($count , $line , $arr_courses , $obj_lg){
  $html_grid ='';
  $obj_course   = returnvalue($arr_courses , $line->course_id);

  $name         = ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
  $desc         = ($obj_lg->GETLANG() == "en") ? $obj_course->name_en : $obj_course->name_ar;

  $html_grid .='<div class="col ">';
  $html_grid.='<div class="card card-menu  h-100">';
  $html_grid.='<div class="btn-group">';
  $html_grid.='<button type="button" class="ico-list dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="true">';
  $html_grid.="<i class='bx bx-dots-vertical' ></i>";
  $html_grid.='</button>';
  $html_grid.='<ul class="dropdown-menu" data-popper-placement="bottom-start" style="min-width: 3rem; text-align:center;">';
  $html_grid.='<li><a class="dropdown-item btn-more" href="'.$obj_lg->GETLANG().'/questions-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a></li>';
  $html_grid.='<li><a class="dropdown-item btn-edit" href="'.$obj_lg->GETLANG().'/questions-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i></a></li>';
  $html_grid.='<li><a class="dropdown-item btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a></li>';
  $html_grid.='</ul>';
  $html_grid.='</div>';
  //$html_grid.='<img class="card-img-top " src="' . $image . '" alt="' . $name . '">';
  $html_grid.='<div class="card-body">';
  $html_grid.='<h5 class="card-title">'. __short ( $name , 30 ) .'</h5>';
  $html_grid.='<p class="card-text">'  . __short ( $desc , 100 );
  $html_grid.='</p>';
  $html_grid.='</div>';
  $html_grid.='</div>';
  $html_grid.='</div>';

  return $html_grid;
}

$msg_delete = "";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['deleteing'] == "savedata" ){
		$id_delete  = strip_tags($_POST['id_delete']);

		$result_del = $obj_db->delete("questions",array('id','=',$id_delete));
    $msg_delete = ($result_del == true) ? "<label class='alert alert-success' style='display:block;'> ". $obj_lg->get("general-1") ."</label>" : "<label class='alert alert-danger'  style='display:block;'> ". $obj_lg->get("general-2") ."</label>";
	}
}
view::replace("[msg_delete]",$msg_delete);

$html_services 	  = "";

$res_c            = $obj_db->get('courses',"*",array('id',">",0));
$arr_c            = $res_c->results();

$sort_      = "asc";
$params 		= explode("/" , $_GET["url"]);
$urls 	    = $params[count($params) - 1];
$sql        = array('id',">",0);
if($urls == "not_active") { $sql = array('is_active',"=","0");
  $msg_search = $obj_lg->get("general-search") ." ( " . $obj_lg->get("general-search-not-active") . " ) ";
}
if($urls == "active")     {
  $sql = array('is_active',"=","1");
  $msg_search = $obj_lg->get("general-search") ." ( " . $obj_lg->get("general-search-active") . " ) ";
}
else if($urls == "asc")     $sort_  = "asc";
else if($urls == "desc")    $sort_  = "desc";

$res_     = $obj_db->get('questions',"*",$sql);

if($res_->count() > 0){
  $arr_data =  $res_->results();

  if($sort_ == "desc")
    $arr_data    = array_reverse( $arr_data );
  
  $count = 1;
  $html_data = "";
  foreach( $arr_data as $line){
    $html_data 	 .= DrawRowQuestions($count , $line , $arr_c , $obj_lg);
    $html_grid 	 .= DrawGrid($count , $line , $arr_c , $obj_lg);
    $count ++;
  }
}else{
  $html_data 	 .='<tr>';
  $html_data 	 .='<td colspan="7" class="notfound">';
  $html_data   .= $obj_lg->get('questions-4');
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
}


if(isset($_POST["keywords"])){
  $getkeywords = $_POST["keywords"];
  $keywords 	 = trim($getkeywords);
  if(!empty($keywords)){
    $obj    = new Search();
    $result = $obj->get("questions",array('title_ar','title_en' , "image" , "video" ),$keywords);
    $msg_search = $obj_lg->get("general-search") ." ( " . $getkeywords . " ) ";
    if($result == true){
        $html_data 	 ='';     $count = 1;
        $arr_data = array_reverse( $result );        
        foreach($arr_data as $line)
        {
          $html_data 	 .= DrawRowQuestions($count , $line , $arr_c , $obj_lg);
          $html_grid 	 .= DrawGrid($count , $line , $arr_c , $obj_lg);
          $count ++;
        }
      }else{
        $html_data 	 ='<tr>';
        $html_data 	 .='<td colspan="7" class="notfound">';
        $html_data   .= $obj_lg->get('questions-4');
        $html_data 	 .='</td>';
        $html_data 	 .='</tr>';
      }
  }
}

view::replace("[msg_search]",   $msg_search);
view::replace("[html_data]",    $html_data);
view::replace("[html_grid]",    $html_grid);
view::replace("[pagename]",     $pagename);

view::display();
?>
