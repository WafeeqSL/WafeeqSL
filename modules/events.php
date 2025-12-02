<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$lang = $obj_lg->GETLANG();
$html_            = '';
$count_event      = 0;
$res_event        = $obj_db->get('events',"*",array('id',">",0));
$count_event      = $res_event->count();
foreach($res_event->results() as $row_event)
{
    $i = 0;
    $name 		 = ($obj_lg->GETLANG() == "en") ? $row_event->name_en : $row_event->name_ar;
    $desc 		 = ($obj_lg->GETLANG() == "en") ? strip_tags( $row_event->desc_en ):  strip_tags( $row_event->desc_ar );

    $image        = "img/no-image.svg";

    $arr_images = json_decode( $row_event->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    $html_     .='<div class=" col-md-4 flex-column justify-content-between cols-card">';
    $html_     .='<a href="'.$lang.'/event-details/'.$row_event->id.'">';
    $html_     .='<div class="event-item">';
    $html_     .='<img class="card-img" src="'.$image.'" alt="Card image cap">';
    $html_     .='<div class="card-date">'.$row_event->datecreated.'</div>';
    $html_     .='<div class="card-body">';
    $html_     .='<h5 class="card-title">'.$name.'</h5>';
    $html_     .='<p class="card-text">'. __short( $desc , 200 ).'  </p>';
    $html_     .='</div>';
    $html_     .='<div class="card-footer">';
    $html_     .='<a href="'.$lang.'/event-details/'.$row_event->id.'" class="lnk"><small> '.$obj_lg->get("events-6").'<img src="img/arrow-left-sm.svg" /></small></a>';
    $html_     .='</div>';
    $html_     .='</div>';
    $html_     .='</a>';
    $html_     .='</div>';


   
    
    $i ++;
} 


view::replace("[html_]",        $html_ );
view::replace("[count_event]",  $count_event );
view::replace("[pagename]",     $pagename);
view::display();
?>
