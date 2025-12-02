<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 80);


$lang = $obj_lg->GETLANG();

$res_banner = $obj_db->query("SELECT * FROM banners WHERE id > 0 ORDER BY id ASC LIMIT 1");

if ($res_banner->count() > 0) {
    $row_banner = $res_banner->first();

    // Language handling
    $heading        = ($obj_lg->GETLANG() == "en") ? $row_banner->heading_en : $row_banner->heading_ar;
    $sub_heading    = ($obj_lg->GETLANG() == "en") ? $row_banner->sub_heading_en : $row_banner->sub_heading_ar;
    $description    = ($obj_lg->GETLANG() == "en") ? $row_banner->description_en : $row_banner->description_ar;
    $image          = ($obj_lg->GETLANG() == "en") ? $row_banner->image_en : $row_banner->image_ar;

    // Handle image path
    $image_url = $obj_image->no_resize($image);
   $badge_text = ($lang == "en") ? "🎉 EXCITING NEWS" : "🎉 أخبار مثيرة";

    // Build HTML for dynamic banner
    $html_banner = '
    <section class="pop-layout">
        <div class="popup-overlay" id="popupOverlay">
            <div class="popup-container">
                <!-- Left Section - Coming Soon -->
                <div class="content-section">
                   <span class="badge">'.$badge_text.'</span>
                    <h1 class="coming-soon-title">
                        '.$heading.'
                    </h1>
                    
                    <div class="countdown-box">
                        <div class="countdown-number">'.$sub_heading.'</div>
                       
                    </div>

                    <p class="description">
                        '.$description.'
                    </p>
                </div>

                <!-- Right Section - Image Slider -->
                <div class="slider-section">
                    <div class="slider-container">
                        <div class="slide active">
                            <img src="'.$image_url.'" alt="Banner image">
                        </div>
                    </div>
                </div>

                <!-- Close Button -->
                <button class="close-btn" onclick="closePopup()">&times;</button>
            </div>
        </div>
    </section>';
} else {
    $html_banner = ''; // if no record found
}

$html_courses = '';
$res_courses        = $obj_db->query("SELECT * FROM courses WHERE id > 0 AND is_active = 1");
foreach($res_courses->results() as $row_course)
{
	$name 		     = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
    $short 		     = ($obj_lg->GETLANG() == "en") ? $row_course->short_en : $row_course->short_ar;
    $arr_images = ($obj_lg->GETLANG() == "en") ? json_decode( $row_course->images_en ) : json_decode( $row_course->images );
    
    $team_name          = "";
    $row_team           = $obj_db->get('teams',"*",array('id',"=",$row_course->team_id ));
    if($row_team->count() > 0){
        $row_team           = $row_team->first();
        $team_name          = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    }
    $html_courses   .= '<div class="col-md-4">';
    $html_courses   .= '<a href="'.$lang.'/course-details/'.$row_course->id.'" aria-label="'.$team_name.'">';
    $res_lessons    = $obj_db->get('lessons',"*",array('course_id',"=",$row_course->id ));
    $count_lessons  = $res_lessons->count();

    //rating
    $avg_rating   = 0;
    $rating_count = 0;

    $rating_stmt = $obj_db->query(
        "SELECT AVG(rating) as avg_rating, COUNT(*) as total 
         FROM course_rating 
         WHERE course_id = ? AND is_agree = '1'",
        [$row_course->id]
    );

    if ($rating_stmt && $rating_stmt->count() > 0) {
        $r = $rating_stmt->first();
        $avg_rating   = round((float)$r->avg_rating, 1);
        $rating_count = (int)$r->total;
    }

    if ($avg_rating > 0) {
        $full  = floor($avg_rating);
        $half  = ($avg_rating - $full >= 0.5) ? 1 : 0;
        $empty = 5 - $full - $half;
        $stars = str_repeat('filled-star', $full) . str_repeat('half-star', $half) . str_repeat('empty-star', $empty);
        $rating_html = '<div class="course-rating" style="display:flex;align-items:center;gap:4px;margin-top:4px;">
                           <span style="color:#f39c12;letter-spacing:1px;">' . $stars . '</span>
                           <span style="font-size:12px;color:#666;">(' . $rating_count . ')</span>
                        </div>';
    }
    //

    if($arr_images != ""){
        $dis_image = (count($arr_images) > 0 ) ? $arr_images[0] : "";
    }else{
        $dis_image = "img/no-image.svg";
    }
    $dis_image = $obj_image->resize($dis_image,400,225);
    $html_courses	.= '<div class="item">';
	$html_courses	.= '<div class="col-img"> <img src="'.$dis_image.'" alt="course-'.$row_course->id.'"/> </div>';
	$html_courses	.= '<div class="col-data">';
	$html_courses	.= '<h3>'.  __short( $name  ,100 ).'</h3>';
	$html_courses	.= '<p>'.   __short( $short ,120 ).'</p>';
    $html_courses .= '<h5 class="price" style="display:flex; align-items:center; gap:8px;">';
      if ($row_course->price == "0") {
          $html_courses .= $obj_lg->get("course-details-36");
      } else {
          $html_courses .= '<span style="font-size:16px;color:#000; font-weight:600;">' . $row_course->price . ' $</span>';

          $html_courses .= '<span style="text-decoration:line-through; color:grey; font-size:14px;">'.$row_course->price*2 .'$</span>';
      }
    $html_courses .= '</h5>';
	$html_courses	.= '<div class="more">';
	$html_courses	.= '<span> <img src="img/user.svg" alt="'.$team_name.'"/> '. $team_name .' </span>';
	$html_courses	.= '<span> <img src="img/video.svg" alt="videos"/> '.$count_lessons.' '.$obj_lg->get("home-43").'</span>';
	$html_courses	.= '</div>';
	$html_courses	.= '</div>';

    $url_link = (isset($_SESSION['userdata_web'])) ? $lang.'/course-details/'.$row_course->id : $lang."/login";

	$html_courses	.= '<div><a class="btn btn-out-thrid" href="'.$url_link.'">'.$obj_lg->get("home-44").'</a></div>';
	$html_courses	.= '</div>';
    $html_courses   .= '</a>';
	$html_courses	.= '</div>';
}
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

$html_works       = '';
$res_faq        = $obj_db->get('events',"*",array('id',">",0));
foreach($res_faq->results() as $row_event)
{
    $name 		     = ($obj_lg->GETLANG() == "en") ? $row_event->name_en : $row_event->name_ar;
    $desc 		     = ($obj_lg->GETLANG() == "en") ? $row_event->desc_en : $row_event->desc_ar;
    $desc            = strip_tags($desc);
    $image           = json_decode( $row_event->images );
    $event_image = $obj_image->resize($image[0],400,225);
    $html_works     .='<div class="col-md-4">';
    $html_works     .= '<a href="'.$lang.'/event-details/'.$row_event->id.'">';
    $html_works     .='<div class="item">';
    $html_works     .='<div> <img src="'.$event_image.'" alt="'.$name.'"/> </div>';
    $html_works     .='<h5 class="work-date"> <img src="img/date.svg" alt="date" class="work-date-image" />12-04-2024</h5>';
    $html_works     .='<h3>'.__short( $name , 90 ) .' </h3>';
    $html_works     .='<p>'. __short( $desc , 200 ).' </p>';
    $html_works     .='</div>';
    $html_works     .='</a>';
    $html_works     .='</div>';
}    

$html_testimation       = '';
$res_testimation        = $obj_db->get('course_rating',"*",array('is_agree',"=","1"));
foreach($res_testimation->results() as $row_test)
{
    $obj_user           = $obj_db->get('users',"*",array('id',"=",$row_test->user_id));
    if($obj_user->count() > 0){
        $obj_user           = $obj_user->first();
        $name 		        = $obj_user->name;
        $image              = ($obj_user->image == "") ? "img/no-image.svg" : $obj_user->image;
        $image = $obj_image->resize($image,60,54);
        $comment 		    = $row_test->comment;
    
        $html_testimation     .='<div class="item">';
        $html_testimation     .=' <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="50px" height="40px" viewBox="0 0 50 40">
        <path d="M21.8750977,2.18046875 C22.4503906,2.18046875 22.9167969,1.7140625 22.9167969,1.13876953 C22.9167969,0.563476562 22.4503906,0.0970703125 21.8750977,0.0970703125 C9.79960938,0.110839844 0.0138671875,9.89658203 2.76635467e-06,21.9720703 L2.76635467e-06,28.2220703 C-0.01796875,34.56875 5.11230469,39.728418 11.4588867,39.7465793 C17.8055664,39.7645508 22.9652344,34.6342773 22.9833957,28.2876953 C23.0013672,21.9410156 17.8710938,16.7813477 11.5245117,16.7632813 C7.77705078,16.7526367 4.25966797,18.5698242 2.10009766,21.6325195 C2.29296875,10.8446289 11.0853516,2.19580078 21.8750977,2.18046875 Z"></path>';
        $html_testimation     .='<path d="M38.5416992,16.7638672 C34.8157227,16.7667969 31.3244141,18.5832031 29.1833984,21.6326172 C29.3763672,10.8446289 38.16875,2.19580078 48.9583984,2.18056641 C49.5336914,2.18056641 50.0000977,1.71416016 50.0000977,1.13886719 C50.0000977,0.563574219 49.5336914,0.0971679688 48.9583984,0.0971679688 C36.8829102,0.1109375 27.097168,9.89667969 27.0833984,21.972168 L27.0833984,28.222168 C27.0833984,34.5503906 32.2134766,39.6804687 38.5416992,39.6804687 C44.8699219,39.6804687 50.0000977,34.5503906 50.0000977,28.222168 C50.0000977,21.8939453 44.8700195,16.7638672 38.5416992,16.7638672 Z"></path>';
        $html_testimation     .='</svg>';
        $html_testimation     .='<div class="rating">';
        $html_testimation     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
        $html_testimation     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
        $html_testimation     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
        $html_testimation     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
        $html_testimation     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
        $html_testimation     .='</div>';
        $html_testimation     .='<h4>'.$comment .'</h4>';
        $html_testimation     .='<div class="col-data">';
        $html_testimation     .='<img src="'.$image.'" alt="'.$name.'"/>';
        $html_testimation     .='<div class="dd">';
        $html_testimation     .='<h3>'.$name.'</h3>';
        $html_testimation     .='<p>'.$row_test->datecreated.'</p>';
        $html_testimation     .='</div>';
        $html_testimation     .='</div>';
        $html_testimation     .='</div>';
        //$html_works     .='</div>';
    }
    
}

$html_teams       = '';
$res_faq        = $obj_db->get('teams',"*",array('id',">",0));
foreach($res_faq->results() as $row_team)
{
    $name 		    = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    $brief 		    = ($obj_lg->GETLANG() == "en") ? $row_team->brief_en : $row_team->brief_ar;

    $html_teams     .='<a href="'.$lang.'/team-details/'.$row_team->id.'" class="item">';
    $html_teams     .='<img src="'.$obj_image->no_resize($row_team->image).'" alt="'.$name.'" class="img-team" />';
    $html_teams     .='<h3>'.$name.'</h3>';
    $html_teams     .='<div class="rating">';
    $html_teams     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
    $html_teams     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
    $html_teams     .='<img src="img/star.svg"   class="img-rat" alt="star"/>';
    $html_teams     .='<img src="img/star.svg" class="img-rat" alt="star"/>';
    $html_teams     .='<img src="img/star.svg" class="img-rat" alt="star"/>';
    $html_teams     .='</div>';
    $html_teams     .='<p>'. __short(  $brief , 150 ).'</p>';
    $html_teams     .='</a>';
} 


$html_partners  = '';
$res_faq        = $obj_db->get('partners',"*",array('id',">",0));
foreach($res_faq->results() as $row_team)
{
    $name = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    //$obj_log->write('start partners');
    $html_partners  .= '<div class="item">';
    $html_partners  .= '<img src="'.$obj_image->resize($row_team->image,170,67).'" alt="'.$name.'"/>';
    $html_partners  .= '</div>';
}
$html_categories = '';
$res_categories        = $obj_db->get('categories',"*",array('show_home',"=","1"));
foreach($res_categories->results() as $row_category)
{
    $name 		     = ($obj_lg->GETLANG() == "en") ? $row_category->name_en : $row_category->name_ar;
    $html_categories  .= '<div class="col-md-3 item">';
    $html_categories  .= '<a href="'. $obj_lg->GETLANG().'/courses/'.$row_category->id .'">';
    //$html_categories  .= '<img src="'.$row_category->image.'" />';
    $gif = ($obj_lg->GETLANG() == "ar") ? $row_category->img_gif : $row_category->img_gif_en;
    $gif = !empty($gif) ? $gif : false;
    $html_categories .= '<div class="figure">';
    $html_categories .= '<img class=" image-main" src="'.$obj_image->resize($row_category->image,150,150).'" alt="category image"/>';
    if($gif){
        $html_categories .= '<img class=" image-hover" src="'.$gif.'" alt="category image"/>';
    }
    $html_categories .= '</div>';
    $html_categories  .= '<h2>'. $name .'</h2>';
    $html_categories  .= '</a>';
    $html_categories  .= '</div>';
}
//$homepage_intro_video = 'https://firebasestorage.googleapis.com/v0/b/wafeeq-ebab9.appspot.com/o/vedio%2Fhome_intro_desktop.mp4?alt=media&token=ee8f2cdf-3ec0-4287-8160-8e9a2e88edb6';
$homepage_intro_video = 'img/home_intro_desktop.mp4';
if($obj_browser->isMobile()){
    //$homepage_intro_video = 'https://firebasestorage.googleapis.com/v0/b/wafeeq-ebab9.appspot.com/o/vedio%2Fhome_intro_mobile.mp4?alt=media&token=a23f1b72-cf67-4df9-a824-066d5bfd71fb';  
    $homepage_intro_video = 'img/home_intro_mobile.mp4';
}
view::replace("[joinus_img]", $obj_image->no_resize('img/img-8.png') );
view::replace("[register_img]", $obj_image->no_resize('img/img-10.png') );
view::replace("[homepage_intro_video]", $homepage_intro_video );
view::replace("[html_categories]", $html_categories);

/*
$display_admin  	= "display:block;";
$display_category  	= "display:none;";
$display_bank  		= "display:none;";
$display_tameeni	= "display:none;";

$name                   = "";
$count_tickets          = 0;
$c_contactus_num        = 0;
$contactus_num          = 0;
$count_user_notactive   = 0;
$count_monitors         = 0;
$count_sponsors       = 0;
view::replace("[lastlogin]",   $obj_user->lastlogin );
view::replace("[username]",    $name );
view::replace("[aboutme]",     $obj_user->email );

$result_teams           = $obj_db->get('teams',"*",array('id',">","0"));
$count_teams            = $result_teams->count();

$result_users           = $obj_db->get('users',"*",array('id',">",0));
$count_users            = $result_users->count();

$result_contactus       = $obj_db->get('contactus',"*",array('id',">",0));
$count_contactus        = $result_contactus->count();

$result_articles        = $obj_db->get('articles',"*",array('id',">",0));
$count_articles         = $result_articles->count();

$result_monitors    = $obj_db->get('monitors',"*",array('id',">",0));
$count_monitors     = $result_monitors->count();

$result_sponsors    = $obj_db->get('sponsors',"*",array('id',">",0));
$count_sponsors     = $result_sponsors->count();

$result_media       = $obj_db->get('media',"*",array('id',">",0));
$count_media        = $result_media->count();

$result_slider      = $obj_db->get('slider',"*",array('id',">",0));
$count_slider       = $result_slider->count();

$rs_tickets         = $obj_db->get('tickets',"*",array('id',">","0"));
$count_tickets      = $rs_tickets->count();

$re_user            = $obj_db->get('users_types',"*",array('id',">",0));
$count_types        = $re_user->count();

$re_countries       = $obj_db->get('countries',"*",array('id',">",0));
$count_countries    = $re_countries->count();



view::replace("[count_users]",          $count_users );
view::replace("[count_contactus]",      $count_contactus );
view::replace("[count_user_notactive]" ,$count_user_notactive);
view::replace("[count_monitors]",       $count_monitors );
view::replace("[count_sponsors]",       $count_sponsors );
view::replace("[count_media]",          $count_media );
view::replace("[count_slider]",         $count_slider );
view::replace("[count_countries]",      $count_countries );
view::replace("[count_tickets]",        $count_tickets );

/*


view::replace("[c_slider_a]",           $c_slider_a );
view::replace("[c_slider_m]",           $c_slider_m );

view::replace("[c_slider_stop]" ,       $c_slider_stop);


view::replace("[num_comments_p]" ,      $num_comments_p);
*/
view::replace("[html_partners]",    $html_partners );
view::replace("[html_teams]",       $html_teams);
view::replace("[html_testimation]", $html_testimation);
view::replace("[html_works]",       $html_works);
view::replace("[html_courses]",     $html_courses);
view::replace("[html_faq]",         $html_faq);
view::replace("[pagename]",         $pagename);
view::replace("[html_banner]", $html_banner);
view::replace("[name]",             $name );
view::display();
?>
