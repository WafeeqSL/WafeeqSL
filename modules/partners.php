<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$direct     = ($obj_lg->GETLANG() == "en") ? "left" : "right";
$not_direct = ($obj_lg->GETLANG() == "en") ? "right" : "left";

$html_partners = '';
$re_images          = $obj_db->get('partners',"*",array('id',">","0"));
$count_images       = $re_images->count();
$i = 0;
foreach($re_images->results() as $row_image){
    /*
    $html_partners .= '<div class="col-lg-4 mb-4 mb-lg-0 px-2 column-image">';
    $html_partners .= '<a class="lg-item" ';
    $html_partners .= 'data-src="'.$row_image->image.'">';
    $html_partners .= '<img src="'.$row_image->image.'"';
    $html_partners .= 'class="w-100 shadow-1-strong mb-3 img-about" alt="About Wafeeq" />';
    $html_partners .= '</a>';
    $html_partners .= '</div>';
*/
    $html_partners .= '<div class="col-lg-4">';
    $html_partners .= '<a class="lg-item" ';
    $html_partners .= 'data-src="'.$row_image->image.'">';
    $html_partners .='<img src="'.$row_image->image.'" class="w-100" style="height:30vh;object-fit: contain; padding:20px; border:1px solid #CCC; margin-bottom:30px; border-radius:15px;" /></div>';
}

view::replace("[html_partners]",   $html_partners );
view::replace("[pagename]",         $pagename);
view::display();
?>
