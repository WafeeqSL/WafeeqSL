<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$html_courses = '';
$re_        = $obj_db->get('pages',"*",array('title_en',"=","Terms and Conditions"));
if($re_->count() > 0 ){

    $rw         = $re_->first();
    $html_data  = ($obj_lg->GETLANG() == "en") ? $rw->content_en :  $rw->content_ar;
}

//Privacy Policy
view::replace("[html_data]",   $html_data );
view::replace("[pagename]",         $pagename);
view::display();
?>
