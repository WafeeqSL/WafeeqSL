<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
//course-count

$lang = $obj_lg->GETLANG();
$html_             = '';     			$html_categories = '';
$html_menu_        = '';				$html_courses	 = '';
$html_courses_full = '';				$html_categories_filter	= "";
$html_teams_filter	= "";
$count_course     = 0;

$user_id    = 0;

$offer_badge_en  = "OFFER";
$offer_title_en  = "Limited Time Offer!";
$heading_en      = "Top Learner Platform!";
$discount_en     = "Get <span class='offer-text'><strong>50% OFF</strong></span>";
$subheading_en   = "Free Courses";

// Arabic content
$offer_badge_ar  = "عرض";
$offer_title_ar  = "عرض لفترة محدودة!";
$heading_ar      = "أفضل منصة تعليمية!";
$discount_ar     = "احصل على <span class='offer-text'><strong>خصم 50%</strong></span>";
$subheading_ar   = "دورات مجانية";

// Choose language version
$offer_badge   = ($lang == "en") ? $offer_badge_en : $offer_badge_ar;
$offer_title   = ($lang == "en") ? $offer_title_en : $offer_title_ar;
$heading       = ($lang == "en") ? $heading_en     : $heading_ar;
$discount      = ($lang == "en") ? $discount_en    : $discount_ar;
$subheading    = ($lang == "en") ? $subheading_en  : $subheading_ar;

// Build static popup HTML
$html_discount_popup = '
<div id="discountPopup" class="popup-overlay">
    <div class="popup-box">
        <div class="popup-header">
            <span class="offer-badge">'.$offer_badge.'</span>
            <h4>'.$offer_title.'</h4>
            <button class="popup-close" onclick="closePopup()">×</button>
        </div>

        <div class="popup-body">
            <h4>'.$heading.'</h4>
            <h2>'.$discount.'</h2>
            <h5>'.$subheading.'</h5>
        </div>
    </div>
</div>';



$res_cat        = $obj_db->get('categories',"*",array('id',">",0));
foreach($res_cat->results() as $row_cat)
{
	$name 		      = ($obj_lg->GETLANG() == "en") ? $row_cat->name_en : $row_cat->name_ar;
    $html_categories .= '<a class="nav-link" href="javascript:void(0);">'.$name.'</a>';
	$html_categories_filter .= '<li>';
    $html_categories_filter .= '<div class="from-checkbox">';
    $html_categories_filter .= '<input id="'. $name .'" name="categories" class="chk_categories" type="checkbox"  value="'.$row_cat->id .'" />';
    $html_categories_filter .= '<label for="'. $name.'">'. $name.'</label>';
    $html_categories_filter .= '</div>';
    $html_categories_filter .= '</li>';
}


$res_teams        = $obj_db->get('teams',"*",array('id',">",0));
foreach($res_teams->results() as $row_team)
{
	$name 		      = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
	$html_teams_filter .= '<li>';
    $html_teams_filter .= '<div class="from-checkbox">';
    $html_teams_filter .= '<input id="'.$name.'" name="teams" class="chk_teams" type="checkbox" value="'.$row_team->id .'">';
    $html_teams_filter .= '<label for="'.$name.'">'. $name.'</label>';
    $html_teams_filter .= '</div>';
    $html_teams_filter .= '</li>';
}

$res_courses        = $obj_db->query("SELECT * FROM courses WHERE id > 0 AND is_active = 1");
$count_course     = $res_courses->count();

foreach($res_courses->results() as $row_course)
{
	/*

	$name 		     = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
	$short 		     = ($obj_lg->GETLANG() == "en") ? $row_course->short_en : $row_course->short_ar;

	$image = ($obj_lg->GETLANG() == "en") ? json_decode( $row_course->images_en ) : json_decode( $row_course->images );
    
	$row_team           = $obj_db->get('teams',"*",array('id',"=",$row_course->team_id ));
  	$row_team           = $row_team->first();
  	$team_name          = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
  	$team_image         =  $row_team->image;

	$row_category       = $obj_db->get('categories',"*",array('id',"=",$row_course->category_id ));
  	$row_category       = $row_category->first();
  	$category_name      = ($obj_lg->GETLANG() == "en") ? $row_category->name_en : $row_category->name_ar;

	$res_lessons    = $obj_db->get('lessons',"*",array('course_id',"=",$row_course->id ));
	$count_lessons  = $res_lessons->count();

	$html_courses   .= '<div class="col-md-4">';
    $html_courses   .= '<a href="'.$lang.'/course-details/'.$row_course->id.'">';

    $html_courses	.= '<div class="item">';
	$html_courses	.= '<div class="col-img"> <img src="'.$image[0].'" /> </div>';
	$html_courses	.= '<div class="col-data">';
	$html_courses	.= '<h3>'.  __short( $name  ,100 ).'</h3>';
	$html_courses	.= '<p>'.   __short( $short , 200 ).'</p>';
	$html_courses	.= '<h5 class="price"> ';
    if($row_course->price == "0")
	    $html_courses	.= $obj_lg->get("course-details-36");
    else 
        $html_courses	.= $row_course->price. " $";
    $html_courses	.= '</h5>';

	$html_courses	.= '<div class="more">';
	$html_courses	.= '<span> <img src="img/user.svg" /> '. $team_name .' </span>';
	$html_courses	.= '<span> <img src="img/video.svg" /> '.$count_lessons.' '.$obj_lg->get("home-43").'</span>';
	$html_courses	.= '</div>';
	$html_courses	.= '</div>';
	$url_link = (isset($_SESSION['userdata_web'])) ? $lang.'/course-details/'.$row_course->id : $lang."/login";
	$html_courses	.= '<div><a class="btn btn-out-thrid" href="'.$url_link.'">'.$obj_lg->get("home-44").'</a></div>';
	$html_courses	.= '</div>';
    $html_courses   .= '</a>';
	$html_courses	.= '</div>';


	$html_courses_full .= '<div class="tp-course-filter-item mb-25 d-flex">';
	$html_courses_full .= '<div class="tp-course-list-thumb">';
	$html_courses_full .= '<a href="'.$lang.'/course-details/'.$row_course->id.'"><img class="course-pink" src="'.$image[0].'" alt="'.$name.'"></a>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '<div class="tp-course-filter-content">';
	$html_courses_full .= '<div class="tp-course-filter-tag mb-10">';
	$html_courses_full .= '<span class="tag-span">'.$category_name.'</span>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '<h4 class="tp-course-list-title">';
	$html_courses_full .= '<a href="'.$lang.'/course-details/'.$row_course->id.'">'.$name.'</a>';
	$html_courses_full .= '</h4>';
	$html_courses_full .= '<div class="tp-course-filter-meta">';
	$html_courses_full .= '<span><img src="'.$team_image.'" alt="">'.$team_name.'</span>';
	/*
	$html_courses_full .= '<span>';
	$html_courses_full .= ' <svg width="15" height="14" viewBox="0 0 15 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.9228 10.0426V2.29411C13.9228 1.51825 13.2949 0.953997 12.5252 1.01445H12.4847C11.1276 1.12529 9.07163 1.82055 7.91706 2.53596L7.80567 2.6065C7.62337 2.71733 7.30935 2.71733 7.11692 2.6065L6.9549 2.50573C5.81046 1.79033 3.75452 1.1152 2.3974 1.00437C1.62768 0.943911 0.999756 1.51827 0.999756 2.28405V10.0426C0.999756 10.6573 1.50613 11.2417 2.12393 11.3122L2.30622 11.3425C3.70386 11.5238 5.87126 12.2392 7.10685 12.9143L7.1372 12.9244C7.30937 13.0252 7.59293 13.0252 7.75498 12.9244C8.99057 12.2393 11.1681 11.5339 12.5758 11.3425L12.7885 11.3122C13.4164 11.2417 13.9228 10.6674 13.9228 10.0426Z" stroke="#94928E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M7.46118 2.81787V12.4506" stroke="#94928E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                             </svg>';
	$html_courses_full .= ' 2 Lessons  </span>';
	$html_courses_full .= '<span>';
	$html_courses_full .= ' <svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.57134 7.5C8.36239 7.5 9.81432 6.04493 9.81432 4.25C9.81432 2.45507 8.36239 1 6.57134 1C4.7803 1 3.32837 2.45507 3.32837 4.25C3.32837 6.04493 4.7803 7.5 6.57134 7.5Z" stroke="#94928E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M12.1426 14C12.1426 11.4845 9.64553 9.44995 6.57119 9.44995C3.49684 9.44995 0.999756 11.4845 0.999756 14" stroke="#94928E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                             </svg>';
	$html_courses_full .= '45 Student </span>';
	*/
	/*
	$html_courses_full .= '</div>';
	$html_courses_full .= ' <div class="tp-course-list-p">';
	$html_courses_full .= '<p>'. __short( $short , 400 ).'</p>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '<div class="tp-course-filter-pricing d-flex align-items-center justify-content-between">';
	$html_courses_full .= '<div class="tp-course-rating-star">';
	$html_courses_full .= '<p>5.0<span> /5</span></p>';
	$html_courses_full .= '<div class="tp-course-rating-icon">';
	$html_courses_full .= '<i class="fa-solid fa-star"></i>';
	$html_courses_full .= '<i class="fa-solid fa-star"></i>';
	$html_courses_full .= '<i class="fa-solid fa-star"></i>';
	$html_courses_full .= ' <i class="fa-solid fa-star"></i>';
	$html_courses_full .= '<i class="fa-solid fa-star"></i>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '<span>';
	if($row_course->price == "0")
	    $html_courses_full	.= $obj_lg->get("course-details-36");
    else 
        $html_courses_full	.= $row_course->price. " $";
	$html_courses_full .= '</span>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '</div>';
	$html_courses_full .= '</div>';
	*/
}
view::replace("[count_course]",     $count_course );
view::replace("[html_courses]",     $html_courses );
view::replace("[html_categories]",  $html_categories );
view::replace("[pagename]",         $pagename);
view::replace("[html_categories_filter]" , $html_categories_filter);
view::replace("[html_courses_full]" , $html_courses_full);
view::replace("[discount_popup]", $html_discount_popup);
//
view::replace("[html_teams_filter]" , $html_teams_filter);

//
view::display();
?>
