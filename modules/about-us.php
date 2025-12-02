<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
view::replace("[name]",         $name );


$direct     = ($obj_lg->GETLANG() == "en") ? "left" : "right";
$not_direct = ($obj_lg->GETLANG() == "en") ? "right" : "left";

$html_about_images = '';
$re_images          = $obj_db->get('images',"*",array('id',">","0"));
$count_images       = $re_images->count();
$i = 0;
foreach($re_images->results() as $row_image){
    $html_about_images .= '<div class="col-lg-4 mb-4 mb-lg-0 px-2 column-image">';
    $html_about_images .= '<a class="lg-item" ';
    $html_about_images .= 'data-src="'.$row_image->image.'">';
    $html_about_images .= '<img src="'.$row_image->image.'"';
    $html_about_images .= 'class="w-100 shadow-1-strong mb-3 img-about" alt="About Wafeeq" />';
    $html_about_images .= '</a>';
    $html_about_images .= '</div>';
}

view::replace("[html_about_images]",    $html_about_images );
view::replace("[direct]",               $direct );
view::replace("[not_direct]",           $not_direct );
view::replace("[pagename]",             $pagename);
view::display();
?>
