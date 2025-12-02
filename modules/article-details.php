<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$lang           = $obj_lg->GETLANG();
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$article_name     = "";
$article_desc     = "";
$article_datecreated     = "";
$article_address     = "";
$article_date     = "";

$html_articles   = '';
$image        = "img/no-image.svg";

$res_articles    = $obj_db->get('articles',"*",array('id',"=",$request_id ));
if($res_articles->count() > 0 ){
    $row_               = $res_articles->first();
    
    $article_name        = ($obj_lg->GETLANG() == "en") ? $row_->title_en : $row_->title_ar;
    $article_desc        = ($obj_lg->GETLANG() == "en") ? $row_->desc_en : $row_->desc_ar;
    $article_datecreated =  $row_->datecreated;
    $article_address     = "";//($obj_lg->GETLANG() == "en") ? $row_->address_en : $row_->address_ar;
    $article_date        = $row_->datecreated;
    
    
    $arr_images = json_decode( $row_->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    /*
    $article_condition   = ($obj_lg->GETLANG() == "en") ? $row_->condition_en : $row_->condition_ar;
    $article_includes    = ($obj_lg->GETLANG() == "en") ? $row_->includes_en : $row_->includes_ar;
    $article_price       =  $row_->price;
   


    $row_team           = $obj_db->get('teams',"*",array('id',"=",$row_->team_id ));
    $row_team           = $row_team->first();
    $team_name          = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
    $team_image         =  $row_team->image;
    $team_about         = ($obj_lg->GETLANG() == "en") ? $row_team->short_en : $row_team->short_ar;
    */
}

$html_            = '';
$res_article        = $obj_db->get('articles',"*",array('id',">",0));
$count_article      = $res_article->count();
foreach($res_article->results() as $row_article)
{
    $i = 0;
    $name 		 = ($obj_lg->GETLANG() == "en") ? $row_article->title_en : $row_article->title_ar;
    $desc 		 = ($obj_lg->GETLANG() == "en") ? $row_article->desc_en : $row_article->desc_ar;

    $img_article        = "img/no-image.svg";

    $arr_images = json_decode( $row_article->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $img_article = $arr_images[0];
        else{
            $img_article =  "img/no-image.svg";
        }
    }

    $html_     .= '<article class="item-post post-4894 post type-post status-publish format-standard has-post-thumbnail hentry category-single-instructor tag-art">';
    $html_     .= '<a href="'.$lang.'/article-details/'.$row_article->id.'" class="thumb hover-effect" aria-label="'.$name.'">';
    $img_article  = "'".$img_article."'";
    $html_     .= '<span class="fullimage cover" role="img" aria-label="'.$name.'" style="background: url('.$img_article.');"></span>';
    $html_     .= '</a>';

    $html_     .= '<div class="info gradient-effect">';
    $html_     .= '<time datetime="'. $row_article->datecreated .'">'. $row_article->datecreated .'</time>';
    $html_     .= '<h4 class="title"><a href="'.$lang.'/article-details/'.$row_article->id.'">'.$name.'</a></h4>';
    $html_     .= '</div>';

    $html_     .= '<div class="clear"></div>';
    $html_     .= '</article>';
    
    $i ++;
}
$write_by   = ( $obj_lg->GETLANG() == "en" ) ? "admin" : "الادمن";

view::replace("[article-name]",          $article_name );
view::replace("[article-desscription]",  $article_desc );
view::replace("[article-image]",         $image );
view::replace("[article-datecreated]",   $article_datecreated );
view::replace("[article-address]" ,      $article_address);
view::replace("[article-date]",          $article_date );
view::replace("[admin-name]",           $write_by);
view::replace("[article-comment]",        "0");
view::replace("[html_]",                $html_ );
view::replace("[pagename]",             $pagename);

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
