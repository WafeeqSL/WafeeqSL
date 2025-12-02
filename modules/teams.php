<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$html_          = '';
$lang           = $obj_lg->GETLANG();
$work_count     = 0;
$res_           = $obj_db->get('teams',"*",array('id',">",0));
$work_count     = $res_->count();
$text_lessons = $obj_lg->get('lessons');
foreach($res_->results() as $row_)
{
    $name         = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
    $breif        = ($obj_lg->GETLANG() == "en") ? $row_->brief_en : $row_->brief_ar;
    $image = $row_->image;
    $team_id = $row_->id;
    $obj_db->query("SELECT COUNT(l.id) AS total_lessons FROM courses c INNER JOIN lessons l ON c.id = l.course_id WHERE c.team_id = ? AND c.is_active = 1 AND l.is_active = 1", [$team_id]);
    $lessons_row = $obj_db->first();
    $lessons_count = $lessons_row->total_lessons;

$html_ .= '<div class=" col-md-3 flex-column justify-content-between cols-card">';
$html_ .= '<div class="data">';
$html_ .='<a   href="'.$lang.'/team-details/'.$row_->id.'" class="d-block">';
$html_ .= '<img class="card-img-top" src="'.$image.'" alt="'.$name.'">';
$html_ .='</a>';
$html_ .= '<div class="card-body">';
$html_ .= '<h5 class="card-title">'.$name.'</h5>';
$html_ .= '<p class="card-text">'.$breif.'</p>';
$html_ .= '</div>';
$html_ .= '<div class="card-footer">';
$html_ .= '<small class="text-muted">'.$text_lessons.': '.$lessons_count.'</small>';
$html_ .= '</div>';
$html_ .= '</div>';
$html_ .= '</div>';
}
view::replace("[html_]",       $html_ );
view::replace("[name]",       $name );
view::replace("[pagename]",         $pagename);
view::display();
?>
