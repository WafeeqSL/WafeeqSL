<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$html_faq       = '';
$res_faq        = $obj_db->get('faqs',"*",array('id',">",0));
$i = 0;
foreach($res_faq->results() as $row_faq)
{
    
    $name 		     = ($obj_lg->GETLANG() == "en") ? $row_faq->question_en : $row_faq->question_ar;
    $answer 		 = ($obj_lg->GETLANG() == "en") ? $row_faq->answer_en : $row_faq->answer_ar;
    
    $html_faq       .= '<div class="accordion-item">';
    $html_faq       .= '<h2 class="accordion-header" id="heading'.$i.'">';
    $html_faq       .= '<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse'.$i.'" aria-expanded="false" aria-controls="collapse'.$i.'">';
    $html_faq       .= $name ;
    $html_faq       .= '</button>';
    $html_faq       .= '</h2>';
    $html_faq       .= '<div id="collapse'.$i.'" class="accordion-collapse collapse" aria-labelledby="heading'.$i.'" data-bs-parent="#accordionExample">';
    $html_faq       .= '<div class="accordion-body">';
    $html_faq       .= $answer;
    $html_faq       .= '</div>';
    $html_faq       .= '</div>';
    $html_faq       .= '</div>';
    $i ++;
}


view::replace("[html_faq]",   $html_faq );
view::replace("[pagename]",         $pagename);
view::display();
?>
