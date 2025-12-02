<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$lang = $obj_lg->GETLANG();
$html_       = '';
$work_count  = 0;
$res_        = $obj_db->get('works',"*",array('id',">",0));
$work_count = $res_->count();
foreach($res_->results() as $row_work)
{
    $i = 0;
    $name 		     = ($obj_lg->GETLANG() == "en") ? $row_work->name_en : $row_work->name_ar;
    $desc 		     = ($obj_lg->GETLANG() == "en") ? $row_work->desc_en : $row_work->desc_ar;
    $image           = json_decode( $row_work->images );
    
    $image        = "img/no-image.svg";

    $arr_images = json_decode( $row_work->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    $html_     .='<div class=" col-md-4 flex-column justify-content-between cols-card">';
    $html_     .='<div class="work-item">';
    $html_     .='<a   href="'.$lang.'/work-details/'.$row_work->id.'" class="d-block">';
    $html_     .='<img class="card-img" src="'.$image.'" alt="'.$name.'">';
    $html_     .='</a>';
    $html_     .='<div class="card-body">';
    $html_     .='<a href="'.$lang.'/work-details/'.$row_work->id.'"><h5 class="card-title">  '.__short( $name , 85 ) .'</h5></a>';
    $html_     .='<p class="card-text">'. __short( $desc , 180 ).'</p>';
    $html_     .='</div>';
    $html_     .='<div class="card-footer">';
    $html_     .='<a href="'.$lang.'/work-details/'.$row_work->id.'" class="lnk"><small>'.$obj_lg->get("works-6") .' <img src="img/arrow-left-sm.svg" /></small></a>';
    $html_     .='</div>';
    $html_     .='</div>';
    $html_     .='</div>';
    
    $i ++;
}    

view::replace("[pagename]",         $pagename);
view::replace("[html_]",       $html_ );
view::replace("[work-count]",       $work_count );
view::display();
?>
