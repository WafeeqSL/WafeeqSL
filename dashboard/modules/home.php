<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$obj_SESSION 	= ($_SESSION['userdata_admin']);
$name			= $obj_SESSION->name;


$re_articles        = $obj_db->get('articles',"*",array('id',">",0));
$count_articles     = $re_articles->count();

$re_categories      = $obj_db->get('categories',"*",array('id',">","0"));
$count_categories   = $re_categories->count();

$re_contact_us      = $obj_db->get('contact_us',"*",array('id',">",0));
$count_contact_us   = $re_contact_us->count();
$count_contact_us_unread = 0;
if($count_contact_us > 0 ){
    foreach ( $re_contact_us->results() as $row){
        if($row->is_read == "1"){
            $count_contact_us_unread ++;
        }
    }
}

$re_courses         = $obj_db->get('courses',"*",array('id',">",0));
$count_courses      = $re_courses->count();

$re_events          = $obj_db->get('events',"*",array('id',">",0));
$count_events       = $re_events->count();

$re_faqs            = $obj_db->get('faqs',"*",array('id',">",0));
$count_faqs         = $re_faqs->count();

$re_images          = $obj_db->get('images',"*",array('id',">",0));
$count_images       = $re_images->count();

$re_lessons         = $obj_db->get('lessons',"*",array('id',">","0"));
$count_lessons      = $re_lessons->count();
$count_agree_unread = 0;
if($count_lessons > 0 ){
    foreach ( $re_lessons->results() as $row){
        if($row->is_agree == "0"){
            $count_agree_unread ++;
        }
    }
}

$re_partners        = $obj_db->get('partners',"*",array('id',">",0));
$count_partners     = $re_partners->count();

$re_teams           = $obj_db->get('teams',"*",array('id',">",0));
$count_teams        = $re_teams->count();
$count_teams_unread = 0;
if($count_teams > 0 ){
    foreach ( $re_teams->results() as $row){
        if($row->is_read == "1"){
            $count_teams_unread ++;
        }
    }
}

$res_users          = $obj_db->get('users',"*",array('id',">",0));
$count_users        = $res_users->count();
$count_users_unread = 0;
if($count_teams > 0 ){
    foreach ( $res_users->results() as $row){
        if($row->is_read == "1"){
            $count_users_unread ++;
        }
    }
}

$re_rating           = $obj_db->get('course_rating',"*",array('id',">",0));
$count_rating        = $re_rating->count();
$count_rating_agree_unread = 0;
if($count_rating > 0 ){
    foreach ( $re_rating->results() as $row){
        if($row->is_agree == "1"){
            $count_rating_agree_unread ++;
        }
    }
}

$re_pages           = $obj_db->get('pages',"*",array('id',">",0));
$count_pages        = $re_pages->count();

$re_sign           = $obj_db->get('sign_language',"*",array('id',">",0));
$count_sign_language  = $re_sign->count();

$re_tras             = $obj_db->get('transaction',"*",array('id',">",0));
$count_transactions  = $re_tras->count();

$re_mails             = $obj_db->get('mails',"*",array('id',">",0));
$count_mails          = $re_mails->count();

$re_course_zoom             = $obj_db->get('course_zoom',"*",array('id',">",0));
$count_course_zoom          = $re_course_zoom->count();


view::replace("[count_course_zoom]" ,        $count_course_zoom);
view::replace("[count_users]" ,        $count_users);
view::replace("[count_mails]" ,        $count_mails);
view::replace("[count_users_unread]",  $count_users_unread );

view::replace("[count_rating]",                $count_rating );
view::replace("[count_rating_agree_unread]",   $count_rating_agree_unread );

view::replace("[count_pages]",         $count_pages );
view::replace("[count_images]",        $count_images );

view::replace("[count_agree_unread]",  $count_agree_unread );
view::replace("[count_lessons]",       $count_lessons );

view::replace("[count_partners]",      $count_partners );
view::replace("[count_teams_unread]",  $count_teams_unread );

view::replace("[count_teams]",         $count_teams );
view::replace("[count_articles]" ,     $count_articles);
view::replace("[count_categories]" ,   $count_categories);

view::replace("[count_contact_us]",             $count_contact_us);
view::replace("[count_contact_us_unread]",      $count_contact_us_unread);

view::replace("[count_courses]",            $count_courses);
view::replace("[count_faqs]",               $count_faqs);
view::replace("[count_events]",             $count_events);
view::replace("[count_sign_language]",      $count_sign_language );
view::replace("[count_transactions]",       $count_transactions );

/*
$display_admin  	= "display:block;";
$display_category  	= "display:none;";
$display_bank  		= "display:none;";
$display_tameeni	= "display:none;";

$name = "";
$count_tickets      = 0;
$c_contactus_num = 0;
$contactus_num   = 0;
$count_user_notactive = 0;
$count_monitors       = 0;
$count_sponsors       = 0;
view::replace("[lastlogin]",   $obj_user->lastlogin );
view::replace("[username]",    $name );
view::replace("[aboutme]",     $obj_user->email );
view::replace("[count_types]",          $count_types );
/*

view::replace("[c_slider_stop]" ,       $c_slider_stop);
view::replace("[c_publish_product]",    $c_publish_product);
*/

view::replace("[name]",       $name );
view::replace("[pagename]",     $pagename);
view::display();
?>
