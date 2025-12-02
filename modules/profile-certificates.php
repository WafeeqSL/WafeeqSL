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
$user_certificates_num  = "0";          $user_transaction_num = "0";
$arr_paid_Courses       = [];

$arr_courses = array();
if(isset($_SESSION['wafeeq_list']) && isset($_SESSION['wafeeq_list']["arr_courses"])){
    $arr_courses = $_SESSION['wafeeq_list']["arr_courses"];
}else{
    $arr_courses         = $obj_db->get('courses',"*",array('id',">","0"));
    $arr_courses         = $arr_courses->results();
}
if(isset($_SESSION['userdata_web'])){
    $row_usr            = $_SESSION['userdata_web'];
    $user_name          = $row_usr->name;
    $user_lastdate      = $row_usr->lastlogin;
    $user_profile = !empty($row_usr->image)? $row_usr->image: $user_profile;

    $get_paid_Courses   =  $obj_db->get('transaction',"*",array('user_id',"=",$row_usr->id ));
    if($get_paid_Courses->count() > 0 ){
        $user_transaction_num   = $get_paid_Courses->count();
        $arr_paid_Courses       =  $get_paid_Courses->results();
    }
    
    // Get user's certificates only for courses that have been paid for AND completed
    $arr_certification  = $obj_db->query("
        SELECT uc.* 
        FROM user_certification uc 
        INNER JOIN transaction t ON uc.user_id = t.user_id AND uc.course_id = t.course_id 
        INNER JOIN user_course ucourse ON uc.user_id = ucourse.user_id AND uc.course_id = ucourse.course_id
        WHERE uc.user_id = ? 
        AND (t.status = 'paid' OR t.status = 'is-paid' OR t.status = '1')
        AND (ucourse.status = 'finished' OR ucourse.status = 'finish')
        ORDER BY uc.id DESC
    ", array($row_usr->id));
    $user_certificates_num = $arr_certification->count();
    
    // Get user's paid courses only
    $paid_courses_query = $obj_db->query("
        SELECT uc.* 
        FROM user_course uc 
        INNER JOIN transaction t ON uc.user_id = t.user_id AND uc.course_id = t.course_id 
        WHERE uc.user_id = ? AND (t.status = 'paid' OR t.status = 'is-paid' OR t.status = '1')
    ", array($row_usr->id));
    $course_num         = $paid_courses_query->count();
    
    if($user_certificates_num > 0){
        foreach($arr_certification->results() as $row){
            // For each certificate, call the API to get/create the code (same as احصل على شهادتك button)
            // This ensures we always have a valid code
            
            // Make API call to get certificate code
            $api_url = URL_HOST_WEB . 'api/certification-user-add.php';
            $post_data = array(
                'token' => 'REEMSHWKY',
                'user_id' => $row->user_id,
                'course_id' => $row->course_id
            );
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api_url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
            
            $cert_code = '';
            if($response) {
                $result = json_decode($response, true);
                if($result && isset($result['message']) && $result['message'] == 'success' && isset($result['data'])) {
                    $cert_code = $result['data'];
                }
            }
            
            // Course is already confirmed as paid from our database query above
            $status = "paid";
            
            // Keep original certificate row data
            $certificate_row = $row;
            $row_course         = returnvalue($arr_courses ,$row->course_id );
            
            $image        =  "img/no-image.svg";
            $name         = ( $obj_lg->GETLANG() == "en" ) ? "Course #".$row->course_id : "الدورة #".$row->course_id;
            $datecreated  = $row->datecreated;
            $date_end     = "";
            
            // If course found, use its data
            if($row_course != null) {
                $arr_images = json_decode( $row_course->images );
                if( $arr_images != "" ){
                    if(is_array($arr_images) && count($arr_images) > 0)
                        $image = $arr_images[0];
                }
                $name = ( $obj_lg->GETLANG() == "en" ) ? $row_course->name_en : $row_course->name_ar;
                $datecreated = $row_course->datecreated;
                $date_end = $row_course->date_end;
            }
            $html_  .= '<tr>';
            $html_  .= '<td data-label="Image"><img src="'.$image.'" style="width:100px;"/></td>';
            $html_  .= '<td data-label="Name"><b>'. $name.'</b></td>';
            $html_  .= '<td data-label="Created">'.$datecreated.'</td>';
            $html_  .= '<td data-label="End Date">'.$date_end.'</td>';
            
            // Use the code from API (which either got existing or created new)
            // This is exactly what احصل على شهادتك button does
            $html_  .= '<td data-label="Show Certification">';
            
            // Check if we got a code from the API
            if(!empty($cert_code)) {
                $html_  .= '<a href="https://wafeeq.com/'.$obj_lg->GETLANG().'/generate-pdf/'.$cert_code.'" target="_blank" style="display:inline-block; background-color:#f57c00; color:white; padding:8px 16px; text-decoration:none; border-radius:4px; font-size:14px; font-weight:500; white-space:nowrap;">';
                $html_  .= ($obj_lg->GETLANG() == "en") ? "Download" : "تحميل";
                $html_  .= '</a>';
            } else {
                // API failed to return a code
                $html_  .= '<span style="color:#666;">' . (($obj_lg->GETLANG() == "en") ? "Error getting certificate" : "خطأ في الحصول على الشهادة") . '</span>';
            }
            
            $html_  .= '</td>';
            
            $html_  .= '</tr>';
            
        }
    }else{
        $html_ .= '<tr><td colspan="5"> <p class="notfound">'.$obj_lg->get("profile-certificates-21").'</p></td></tr>';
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
view::replace("[html_]",                    $html_ );
view::replace("[pagename]",                 $pagename);

view::display();
?>
