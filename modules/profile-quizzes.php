<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$user_profile   = "img/user-ico.svg";
$user_name      = "";
$user_lastdate  = "";
$course_num     = "0";
$html_course  = "";
$user_certificates_num  = "0";          $user_transaction_num = 0;

if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    $user_name          = $row_usr->name;
    $user_lastdate      = $row_usr->lastlogin;
    $arr_trans                  = $obj_db->get('transaction',"*",array('user_id',"=",$row_usr->id ));
    $user_transaction_num       = $arr_trans->count();
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;

    // Get only courses that have been paid for
    $paid_courses_query = $obj_db->query("
        SELECT uc.* 
        FROM user_course uc 
        INNER JOIN transaction t ON uc.user_id = t.user_id AND uc.course_id = t.course_id 
        WHERE uc.user_id = ? AND (t.status = 'paid' OR t.status = 'is-paid')
    ", array($row_usr->id));
    $course_num         = $paid_courses_query->count();
    if($course_num > 0){
        
        foreach($paid_courses_query->results() as $row){
            $obj_course         = $obj_db->get('courses',"*",array('id',"=",$row->course_id ));
            if($obj_course->count() > 0 ){
                $row_course         = $obj_course->first();

                $image        =  "img/no-image.svg";
                $arr_images = json_decode( $row_course->images );
                if( $arr_images != "" ){
                    if(is_array($arr_images) && count($arr_images) > 0)
                        $image = $arr_images[0];
                }
    
                $name = ( $obj_lg->GETLANG() == "en" ) ? $row_course->name_en : $row_course->name_ar;
    
                $re_question   = $obj_db->query("SELECT * FROM questions WHERE course_id = ? AND is_active = 1", array($row->course_id));
                if($re_question->count() > 0 )
                {
                    $html_course  .= '<tr>';
                    $html_course  .= '<td data-label="Image"><img src="'.$image.'" style="width:100px;"/></td>';
                    $html_course  .= '<td data-label="Name"><b>'. $name.'</b></td>';
                    $html_course  .= '<td data-label="Quizzes">'. $re_question->count().'</td>';
                    $html_course  .= '<td data-label="END Date">'.$row_course->date_end. '</td>';
                    $html_course  .= '<td data-label="Questions"><a href="'.$lang.'/quizzes/'.$row_course->id.'">'.$obj_lg->get("profile-quizzes-14") .'</a></td>';
                    //
                    $html_course  .= '</tr>';
                }
            }
            
        }
    }
    if($html_course == ""){
        $html_course = '<p class="notfound">no found Quizzes</p>';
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
view::replace("[user-certificates-num]",    $user_certificates_num );
view::replace("[user-transaction-num]" ,    $user_transaction_num);
view::replace("[html_course]",              $html_course );
view::replace("[pagename]",                 $pagename);

view::display();
?>
