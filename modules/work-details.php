<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$lang           = $obj_lg->GETLANG();
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$work_name     = "";
$work_desc     = "";
$work_datecreated     = "";
$work_address     = "";
$work_date        = "";

$html_works   = '';
$image        = "img/no-image.svg";

$res_works    = $obj_db->get('works',"*",array('id',"=",$request_id ));
if($res_works->count() > 0 ){
    $row_               = $res_works->first();
    
    $work_name        = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
    $work_desc        = ($obj_lg->GETLANG() == "en") ? $row_->desc_en : $row_->desc_ar;
    $work_datecreated =  $row_->datecreated;
    $work_address     = ($obj_lg->GETLANG() == "en") ? $row_->address_en : $row_->address_ar;
    $work_date        = $row_->date;;
    
    
    $arr_images = json_decode( $row_->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    /*
    $work_condition   = ($obj_lg->GETLANG() == "en") ? $row_->condition_en : $row_->condition_ar;
    $work_includes    = ($obj_lg->GETLANG() == "en") ? $row_->includes_en : $row_->includes_ar;
    $work_price       =  $row_->price;
    $row_team           = $obj_db->get('teams',"*",array('id',"=",$row_->team_id ));
    $row_team           = $row_team->first();
    $team_name          = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    $team_image         =  $row_team->image;
    $team_about         = ($obj_lg->GETLANG() == "en") ? $row_team->short_en : $row_team->short_ar;
    */
}

$html_            = '';
$res_work        = $obj_db->get('works',"*",array('id',">",0));
$count_work      = $res_work->count();
foreach($res_work->results() as $row_work)
{
    $i = 0;
    $name 		 = ($obj_lg->GETLANG() == "en") ? $row_work->name_en : $row_work->name_ar;
    $desc 		 = ($obj_lg->GETLANG() == "en") ? $row_work->desc_en : $row_work->desc_ar;

    $img_work        = "img/no-image.svg";

    $arr_images = json_decode( $row_work->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $img_work = $arr_images[0];
        else{
            $img_work =  "img/no-image.svg";
        }
    }

    $html_     .= '<article class="item-post post-4894 post type-post status-publish format-standard has-post-thumbnail hentry category-single-instructor tag-art">';
    $html_     .= '<a href="'.$lang.'/work-details/'.$row_work->id.'" class="thumb hover-effect" aria-label="'.$name.'">';
    $img_work  = "'".$img_work."'";
    $html_     .= '<span class="fullimage cover" role="img" aria-label="'.$name.'" style="background: url('.$img_work.');"></span>';
    $html_     .= '</a>';

    $html_     .= '<div class="info gradient-effect">';
    $html_     .= '<time datetime="'. $row_work->date .'">'. $row_work->date .'</time>';
    $html_     .= '<h4 class="title"><a href="'.$lang.'/work-details/'.$row_work->id.'">'.$name.'</a></h4>';
    $html_     .= '</div>';

    $html_     .= '<div class="clear"></div>';
    $html_     .= '</article>';
    
    $i ++;
} 

view::replace("[work-name]",          $work_name );
view::replace("[work-desscription]",  $work_desc );
view::replace("[work-image]",         $image );
view::replace("[work-datecreated]",   $work_datecreated );
view::replace("[work-address]" ,      $work_address);
view::replace("[work-date]",            $work_date );
view::replace("[admin-name]",           "الادمن");
view::replace("[work-comment]",        "0");
view::replace("[html_]",                $html_ );
view::replace("[pagename]",         $pagename);
/*
view::replace("[team-about]",           $team_about );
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
