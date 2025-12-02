<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$user_profile       = "img/user-ico.svg";
$user_name          = "";
$user_lastdate      = "";
$course_num         = "0";
$course_enrolled      = 0;
$course_inprogress    = 0;
$course_finished      = 0;

$html_enrolled  = "";
$user_certificates_num  = "0";          $user_transaction_num = 0;
if(isset($_SESSION['userdata_web'])){
    $row_usr                    = $_SESSION['userdata_web'];
    $user_name                  = $row_usr->name;
    $user_lastdate              = $row_usr->lastlogin;
    $arr_trans                  = $obj_db->get('transaction',"*",array('user_id',"=",$row_usr->id ));
    $user_transaction_num       = $arr_trans->count();

    $arr_certification          =  $obj_db->get('user_certification',"*",array('user_id',"=",$row_usr->id ));
    $user_certificates_num      = $arr_certification->count();

    // Get only courses that have been paid for by checking transaction status
    $paid_courses_query = $obj_db->query("
        SELECT uc.*, t.status as payment_status 
        FROM user_course uc 
        INNER JOIN transaction t ON uc.user_id = t.user_id AND uc.course_id = t.course_id 
        WHERE uc.user_id = ? AND (t.status = 'paid' OR t.status = 'is-paid' OR t.status = '1')
    ", array($row_usr->id));
    
    $course_num         = $paid_courses_query->count();
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;
    if($paid_courses_query->count() > 0){
        foreach($paid_courses_query->results() as $row){
            if($row->status == "start")        $course_enrolled ++;
            else if($row->status == "working"  || $row->status == "work")    $course_inprogress ++;
            else if($row->status == "finished" || $row->status == "finish")      $course_finished ++;

            $row_course         = $obj_db->get('courses',"*",array('id',"=",$row->course_id ));
            
            $image        =  "img/no-image.svg";
            $name = ( $obj_lg->GETLANG() == "en" ) ? "Course #".$row->course_id : "الدورة #".$row->course_id;
            $date_start = "Not available";
            $date_end = "Not available";
            $course_link = $obj_lg->GETLANG().'/course-details/'.$row->course_id;
            
            if($row_course && $row_course->count() > 0 ){
                $row_course         = $row_course->first();

                if(isset($row_course->images)){
                    $arr_images   = json_decode( $row_course->images );
                    if( $arr_images != "" ){
                        if(is_array($arr_images) && count($arr_images) > 0)
                            $image = $arr_images[0];
                    }
                }
                
                if(isset( $row_course->name_en) ){
                    $name = ( $obj_lg->GETLANG() == "en" ) ? $row_course->name_en : $row_course->name_ar;
                }
                
                if(isset($row_course->date_start)){
                    $date_start = $row_course->date_start;
                }
    
                if(isset($row_course->date_end)){
                    $date_end = $row_course->date_end;
                }
            }
            
            $dashboard_link = $obj_lg->GETLANG().'/course-dashboard/'.$row->course_id;
            
            $html_enrolled  .= '<tr>';
            $html_enrolled  .= '<td data-label="Image"><img src="'.$image.'" style="width:100px;"/></td>';
            $html_enrolled  .= '<td data-label="Name"><b><a href="'.$course_link.'">'.$name.'</a></b></td>';
            $html_enrolled  .= '<td data-label="Start Date">'.$date_start.'</td>';
            $html_enrolled  .= '<td data-label="View Course">';
            $html_enrolled  .= '<a href="'.$dashboard_link.'" class="btn btn-primary btn-sm" style="padding: 5px 15px; text-decoration: none;">';
            $html_enrolled  .= ($obj_lg->GETLANG() == "en") ? 'View Course' : 'مشاهدة الدورة';
            $html_enrolled  .= '</a>';
            $html_enrolled  .= '</td>';
            $html_enrolled  .= '<td data-label="End Date">'.  $date_end. '</td>';
            $html_enrolled  .= '</tr>';
        }
    } else {
        $html_enrolled = '<tr><td colspan="5"><p class="notfound">' . 
                        ($obj_lg->GETLANG() == "en" ? "No courses enrolled yet" : "لا توجد دورات مسجلة بعد") . 
                        '</p></td></tr>';
    }
    
}else{
    $url_home            = URL_HOST_WEB;
    header("Location: ".$url_home.$obj_lg->GETLANG()."/home");
    exit();
}
view::replace("[user-profile]",             $user_profile );
view::replace("[user-name]",                $user_name );
view::replace("[user-last-date]",           $user_lastdate );
view::replace("[user-course-num]",          $course_num );
view::replace("[user-transaction-num]" ,    $user_transaction_num);
view::replace("[user-certificates-num]",    $user_certificates_num );
view::replace("[user-course-enrolled]",     $course_enrolled );
view::replace("[user-course-inprogress]",   $course_inprogress );
view::replace("[user-course-finished]",     $course_finished );

view::replace("[html_enrolled]",            $html_enrolled );
view::replace("[pagename]",                 $pagename);
//
view::display();
?>
