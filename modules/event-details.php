<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$lang               = $obj_lg->GETLANG();
$params 		    = explode("/" , $_GET["url"]);
$request_id 	    = $params[count($params) - 1];
$event_name         = "";
$event_desc         = "";
$event_datecreated  = "";
$event_address      = "";
$event_date         = "";
$html_events        = '';
$image              = "img/no-image.svg";
$html_videos        = "";

$user_id    = 0;
if(isset($_SESSION['userdata_web'])){
    $row        = $_SESSION['userdata_web'];
    $user_id    = $row->id;

    $course_not_login = "hide";
    $course_login     = "show";
}

function checkFound($arr , $event_id , $user_id){
	foreach($arr as $row){
		if($event_id == $row->event_id && $user_id == $row->user_id) return true;
	}
	return false;
}

$res_events    = $obj_db->get('events',"*",array('id',"=",$request_id ));
if($res_events->count() > 0 ){
    $row_               = $res_events->first();
    
    $event_name        = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
    $event_desc        = ($obj_lg->GETLANG() == "en") ? $row_->desc_en : $row_->desc_ar;
    $event_datecreated =  $row_->datecreated;
    $event_address     = ($obj_lg->GETLANG() == "en") ? $row_->address_en : $row_->address_ar;
    $event_date        =  $row_->date;;
    
    
    $arr_images = json_decode( $row_->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    $res_viwed      = $obj_db->get('event_viwed',"*",array('id',">",0));
	$event_list   = $res_viwed->results();

    $html_videos    = '';
    $arr_videos     = json_decode( $row_->videos );
    $res_video      = $obj_db->get('event_video',"*",array('event_id',"=",$row_->id ));
    foreach($res_video->results() as $row_video){

    //for($i=0; $i < count ($arr_videos) ; $i ++){
        
        $html_videos .= '<a ';
        $html_videos .= 'data-lg-size="1280-720" ';
        $data = '{"source": [{"src":"'. $row_video->video .'", "type":"video/mp4"}], "attributes": {"preload": false, "controls": true , "playsinline": true}}';
        $html_videos .= "data-video='".$data."'";

        $video_name    = ($obj_lg->GETLANG() == "en")   ? $row_video->name_en : $row_video->name_ar;
               
        $html_videos .= 'data-poster="img/coming-soon-1.png"';
        $html_videos .= 'data-sub-html="<h4> '. $video_name .'</h4>" >';

        $html_videos .= '<div class="contain-video">';
        $html_videos .= '<div class="content">';
        $html_videos .= '<img class="img-video" src="' . $image  . '" />';
        $html_videos .= "<div class='overlay'></div>";
        $html_videos .= '</div>';

        $html_videos .= '<div class="data-video">';
        $html_videos .= "<h4>". $event_name ."</h4>";
        $html_videos .= "<p>". $row_video->duration ."</p>";
        $html_videos .= '</div>';

        if( checkFound($event_list, $row_video->id , $user_id) ){
            $html_videos .= '<div class="viwed">';
            $html_videos .= '<img src="img/check-viwed.svg" />';
            $html_videos .= '<span class="en">Completed</span><span class="ar">تمت المشاهدة</span>';
            $html_videos .= "</div>";
        }
        /*
        $html_videos .= '<div class="video-viwed">';
        $html_videos .= '<img src="img/check-viwed.svg" />';
        $html_videos .= '<span class="en">Viwed</span><span class="ar">تمت المشاهدة</span>';
        $html_videos .= '</div>';
        */

        $html_videos .= '</div>';
        $html_videos .= '</a>';        
    }


    /*
    $event_condition   = ($obj_lg->GETLANG() == "en") ? $row_->condition_en : $row_->condition_ar;
    $event_includes    = ($obj_lg->GETLANG() == "en") ? $row_->includes_en : $row_->includes_ar;
    $event_price       =  $row_->price;
   


    $row_team           = $obj_db->get('teams',"*",array('id',"=",$row_->team_id ));
    $row_team           = $row_team->first();
    $team_name          = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    $team_image         =  $row_team->image;
    $team_about         = ($obj_lg->GETLANG() == "en") ? $row_team->short_en : $row_team->short_ar;
    */
}

$html_            = '';
$res_event        = $obj_db->get('events',"*",array('id',">",0));
$count_event      = $res_event->count();
foreach($res_event->results() as $row_event)
{
    $i = 0;
    $name 		 = ($obj_lg->GETLANG() == "en") ? $row_event->name_en : $row_event->name_ar;
    $desc 		 = ($obj_lg->GETLANG() == "en") ? $row_event->desc_en : $row_event->desc_ar;

    $img_event        = "img/no-image.svg";

    $arr_images = json_decode( $row_event->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $img_event = $arr_images[0];
        else{
            $img_event =  "img/no-image.svg";
        }
    }

    $html_     .= '<article class="item-post post-4894 post type-post status-publish format-standard has-post-thumbnail hentry category-single-instructor tag-art">';
    $html_     .= '<a href="'.$lang.'/event-details/'.$row_event->id.'" class="thumb hover-effect" aria-label="'.$name.'">';
    $img_event  = "'".$img_event."'";
    $html_     .= '<span class="fullimage cover" role="img" aria-label="'.$name.'" style="background: url('.$img_event.');"></span>';
    $html_     .= '</a>';

    $html_     .= '<div class="info gradient-effect">';
    $html_     .= '<time datetime="'. $row_event->date .'">'. $row_event->date .'</time>';
    $html_     .= '<h4 class="title"><a href="'.$lang.'/event-details/'.$row_event->id.'">'.$name.'</a></h4>';
    $html_     .= '</div>';

    $html_     .= '<div class="clear"></div>';
    $html_     .= '</article>';
    
    $i ++;
} 

$admin_name = ( $obj_lg->GETLANG() == "ar") ?  "الادمن" : "ADMIN";
view::replace("[event-name]",          $event_name );
view::replace("[event-desscription]",  $event_desc );
view::replace("[event-image]",         $image );
view::replace("[event-datecreated]",   $event_datecreated );
view::replace("[event-address]" ,      $event_address);
view::replace("[event-date]",            $event_date );
view::replace("[admin-name]",          $admin_name);
view::replace("[event-comment]",        "0");
view::replace("[html_]",                $html_ );
view::replace("[html_videos]",          $html_videos );
view::replace("[pagename]",             $pagename);
view::replace("[user-id]"   ,           $user_id);
/*

view::replace("[count_countries]",      $count_countries );
view::replace("[count_tickets]",        $count_tickets );
view::replace("[count_types]",          $count_types );
view::replace("[c_slider_a]",           $c_slider_a );
view::replace("[c_slider_m]",           $c_slider_m );
view::replace("[c_slider_stop]" ,       $c_slider_stop);
view::replace("[num_comments_p]" ,      $num_comments_p);
view::replace("[c_alwinch_a]" ,         $c_alwinch_a);
view::replace("[c_contactus_num]",      $c_contactus_num);
view::replace("[contactus_num]",        $contactus_num);
view::replace("[count_product]",        $count_product);
view::replace("[count_brand]",          $count_brand);
view::replace("[count_brand_type]",     $count_brand_type);
view::replace("[c_publish_product]",    $c_publish_product);
*/

view::display();
?>
