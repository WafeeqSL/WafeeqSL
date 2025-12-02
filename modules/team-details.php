<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$html_courses       = "";
$html_certification = "";
$category_link      = "";
$team_count_team    = 0;
$team_count_lessons = 0;
$count_certification = 0;
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$html_teams             = '';
$res_teams              = $obj_db->get('teams',"*",array('id',"=",$request_id ));
if($res_teams->count() > 0 ){
    $row_               = $res_teams->first();
    $team_name          = ($obj_lg->GETLANG() == "en") ? $row_->name_en     : $row_->name_ar;
    $brief              = ($obj_lg->GETLANG() == "en") ? $row_->brief_en    : $row_->brief_ar;
    $job                = ($obj_lg->GETLANG() == "en") ? $row_->job_en      : $row_->job_ar;
    $skills             =  $row_->skills ;
    $image              =  $row_->image ;
    $team_datecreated   =  $row_->datecreated;

    $row_certification        = $obj_db->get('team_certification',"*",array('team_id',"=",$row_->id ));
    $count_certification      = $row_certification->count();
    foreach($row_certification->results() as $row_cert)
    {
        $name 		     = ($obj_lg->GETLANG() == "en") ? $row_cert->name_en : $row_cert->name_ar;
        
        $html_certification .= '<div class="col-md-4 mb-4 ">'; //column-image
        $html_certification .= '<a class="lg-item" ';
        $html_certification .= 'data-src="'.$row_cert->image.'">';
        $html_certification .= '<img src="'.$row_cert->image.'"';
        $html_certification .= 'class="w-100 shadow-1-strong mb-3 img-about" alt="'.$name.'" />';
        $html_certification .= '</a>';
        $html_certification .= '</div>';
    } 

    $res_courses        = $obj_db->query("SELECT * FROM courses WHERE team_id = ? AND is_active = 1", array($row_->id));
    $count_courses      = $res_courses->count();
    foreach($res_courses->results() as $row_course)
    {

        $name 		     = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
        $short 		     = ($obj_lg->GETLANG() == "en") ? $row_course->short_en : $row_course->short_ar;

        $course_image = json_decode( $row_course->images );
        $html_courses   .= '<div class="col-md-3">';
        $html_courses   .= '<a href="'.$lang.'/course-details/'.$row_course->id.'">';
        $html_courses	.= '<div class="item">';
        $html_courses	.= '<div class="col-img"> <img src="'.$course_image[0].'" /> </div>';
        $html_courses	.= '<div class="col-data">';
        $html_courses	.= '<h3>'.  __short( $name  ,100 ).'</h3>';
        $html_courses	.= '<p>'.   __short( $short , 200 ).'</p>';
        $html_courses	.= '<div class="more">';
        // get number of lessons about this courses
        $row_lessons        = $obj_db->get('lessons',"*",array('course_id',"=",$row_course->id ));
        //$html_courses	.= '<span> <img src="img/user.svg" /> Mohamed Wafeeq </span>';
        $team_count_lessons += $row_lessons->count();
        $html_courses	.= '<span> <img src="img/video.svg" /> '. $row_lessons->count() .' '.$obj_lg->get("home-43").'</span>';
        $html_courses	.= '</div>';
        $html_courses	.= '</div>';
        $html_courses	.= '<div><a class="btn btn-out-thrid">'.$obj_lg->get("home-44").'</a></div>';
        $html_courses	.= '</div>';
        $html_courses   .= '</a>';
        $html_courses	.= '</div>';
    }
    
}

$user_id    = 0;
if(isset($_SESSION['userdata_web'])){
    $row        = $_SESSION['userdata_web'];
    $user_id    = $row->id;
}

view::replace("[team-name]",                    $team_name );
view::replace("[team-brief]",                   $brief );
view::replace("[team-skills]",                  $skills );
view::replace("[team-image]",                   $image );
view::replace("[team-datecreated]",             $team_datecreated );
view::replace("[team-count-courses]",           $count_courses );
view::replace("[team-count-lessons]",           $team_count_lessons );
view::replace("[team-count-certification]",     $count_certification );
view::replace("[team-certification]",           $html_certification );
view::replace("[team-job]" ,                    $job);
view::replace("[team-courses]",                 $html_courses );
view::replace("[team-views]",                   "0" );
view::replace("[pagename]",         $pagename);
view::replace("[team-id]",            $request_id );
view::replace("[user-id]"   ,           $user_id);
/*


view::replace("[c_contactus_num]",      $c_contactus_num);
view::replace("[contactus_num]",        $contactus_num);
view::replace("[count_product]",        $count_product);
view::replace("[count_brand]",          $count_brand);
view::replace("[count_brand_type]",     $count_brand_type);
view::replace("[c_publish_product]",    $c_publish_product);
*/

view::replace("[name]",       $name );
view::display();
?>
