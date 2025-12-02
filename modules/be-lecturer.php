<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$html_testimation       = '';
$res_testimation        = $obj_db->get('course_rating',"*",array('is_agree',"=","1"));
foreach($res_testimation->results() as $row_test)
{
   // $i = 0;
    $obj_user           = $obj_db->get('users',"*",array('id',"=",$row_test->user_id));
    $obj_user           = $obj_user->first();
    if(!isset($obj_user->name) || empty($obj_user->name) || !isset($row_test->comment) || empty($row_test->comment)){
        continue;
    }
    $name 		        = $obj_user->name;
    $image              = ($obj_user->image == "") ? "img/no-image.svg" : $obj_user->image;
    $comment 		    = $row_test->comment;

    $html_testimation  .= '<div class="item">';
    $html_testimation  .= '<div class="contain">';
    $html_testimation  .= '<div class="image">';
    $html_testimation  .= '<img src="'. $image .'" />';
    $html_testimation  .= '</div>';
    $html_testimation  .= '<div class="col-data">';
    $html_testimation  .= '<p>“'.$comment .'”</p>';
    $html_testimation  .= '<h4>'.$name.'</h4>';
    $html_testimation  .= '<span class="date">'.$row_test->datecreated.'</span>';
    $html_testimation  .= '</div>';
    $html_testimation  .= '</div>';
    $html_testimation  .= '</div>';

    //$html_works     .='</div>';
    //$i ++;
}

//Privacy Policy
view::replace("[html_testimation]",   $html_testimation );
view::replace("[pagename]",         $pagename);
view::display();
?>
