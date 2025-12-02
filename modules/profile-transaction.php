<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

$user_profile   = "img/user-ico.svg";
$user_name      = "";
$user_lastdate  = "";
$course_num     = "0";
$html_          = "";
$arr_paid_Courses       = [];
$user_certificates_num  = "0";          $user_transaction_num = 0;

$arr_courses = array();
if(!isset($_SESSION['wafeeq_list'])){
    $arr_courses         = $_SESSION['wafeeq_list']["arr_courses"];
}else{
    $arr_courses         = $obj_db->get('courses',"*",array('id',">","0"));
    $arr_courses         = $arr_courses->results();
}
if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    $user_name          = $row_usr->name;
    $user_lastdate      = $row_usr->lastlogin;
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;
    
    $get_paid_Courses        =  $obj_db->get('transaction',"*",array('user_id',"=",$row_usr->id ));
    $user_transaction_num    =  $get_paid_Courses->count();
    if($user_transaction_num > 0){
        foreach($get_paid_Courses->results() as $row){
            
            $row_course         = returnObjectByCloumn($arr_courses ,$row->course_id ,"id" );
            if(isset($row_course)){
                $image        =  "img/no-image.svg";
                if( $row_course->images != "" ){
                    $arr_images = json_decode( $row_course->images );

                    if(is_array($arr_images) && count($arr_images) > 0)
                        $image = $arr_images[0];
                }
                $date_start = ( isset( $row_course->date_start ) ) ?  $row_course->date_start : "<p><span class='en'>not-found</span><span class='en'>لا توجد</span></p>";
                $date_end   = ( isset( $row_course->date_end ) )   ?  $row_course->date_end : "<p><span class='en'>not-found</span><span class='en'>لا توجد</span></p>";
    
                $name = ( $obj_lg->GETLANG() == "en" ) ? $row_course->name_en : $row_course->name_ar;
                $html_  .= '<tr>';
                $html_  .= '<td data-label="Image"><img src="'.$image.'" style="width:100px;"/></td>';
                $html_  .= '<td data-label="Name"><b>'.$name.'</b></td>';
                $html_  .= '<td data-label="Start Date">'.$date_start.'</td>';
                $html_  .= '<td data-label="End Date">'.$date_end.'</td>';
                if($row->status == "not-paid"){
                    $html_  .= '<td data-label="Paid Course"><a href="'.$lang.'/pay/'.$row->course_id.'">'.$obj_lg->get("profile-certificates-26") .'</a></td>';
                }
                else{
                    $html_  .= '<td data-label="Show Certification"><a href="'.$lang.'/course-details/'.$row->id.'">'.$obj_lg->get("profile-certificates-28") .'</a></td>';
                }
                
                $html_  .= '</tr>';
            }
           
        }
    }else{
        $html_ .= '<td colspan="5"> <p class="notfound">'.$obj_lg->get("profile-certifications-21").'</p></td>';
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
view::replace("[html_]",                    $html_ );
view::replace("[pagename]",                 $pagename);

view::replace("[user-transaction-num]" ,    $user_transaction_num);
view::replace("[user-certificates-num]",    $user_certificates_num );

view::display();
?>
