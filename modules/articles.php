<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);

$lang = $obj_lg->GETLANG();
$html_            = '';
$html_menu_       = '';
$count_article      = 0;
$res_event        = $obj_db->get('articles',"*",array('id',">",0));
$count_article      = $res_event->count();
foreach($res_event->results() as $row_article)
{
    $i = 0;
    $name 		 = ($obj_lg->GETLANG() == "en") ? $row_article->title_en : $row_article->title_ar;
    $desc 		 = ($obj_lg->GETLANG() == "en") ? $row_article->desc_en : $row_article->desc_ar;

    $image        = "img/no-image.svg";

    $arr_images = json_decode( $row_article->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $image = $arr_images[0];
        else{
            $image =  "img/no-image.svg";
        }
    }

    $html_     .='<div class="blog-area">';
    $html_     .='<div class="single-blog-post main-blog-post">';
    $html_     .='<div class="post-image">';
    $html_     .='<a   href="'.$lang.'/article-details/'.$row_article->id.'" class="d-block">';
    $html_     .='<img src="'.$image.'" alt="'.$name.'" />';
    $html_     .='</a>';
    $html_     .='</div>';
    $html_     .='<div class="post-content">';
    $html_     .='<h3><a href="'.$lang.'/article-details/'.$row_article->id.'">'.$name.'</a></h3>';
    $html_     .='<p>'. __short( $desc , 300 ).'</p>';
    $html_     .='<ul class="post-content-footer d-flex align-items-center">';
    $html_     .='<li>';
    $html_     .='<div class="post-author d-flex align-items-center">';
    $html_     .='<img src="img/user.svg" class="rounded-circle" alt="Jone Smit" />';
    $write_by   = ( $obj_lg->GETLANG() == "en" ) ? "admin" : "الادمن";
    $html_     .='<span>'.$write_by.'</span>';
    $html_     .='</div>';
    $html_     .='</li>';
    $html_     .='<li><img src="img/date.svg" class="rounded-circle"/>';
    $html_     .='<a href="'.$lang.'/article-details/'.$row_article->id.'/">'.$row_article->datecreated.'</a>';
    $html_     .='</li>';
    $html_     .='</ul>';
    $html_     .='</div>';
    $html_     .='</div>';
    $html_     .='</div> ';

    $img_article        = "img/no-image.svg";

    $arr_images = json_decode( $row_article->images );
    if( $arr_images != "" ){
        if(is_array($arr_images) && count($arr_images) > 0)
            $img_article = $arr_images[0];
        else{
            $img_article =  "img/no-image.svg";
        }
    }
    
    $html_menu_     .= '<article class="item-post post-4894 post type-post status-publish format-standard has-post-thumbnail hentry category-single-instructor tag-art">';
    $html_menu_     .= '<a href="'.$lang.'/event-details/'.$row_article->id.'" class="thumb hover-effect" aria-label="'.$name.'">';
    $img_article     = "'".$img_article."'";
    $html_menu_     .= '<span class="fullimage cover" role="img" aria-label="'.$name.'" style="background: url('.$img_article.');"></span>';
    $html_menu_     .= '</a>';

    $html_menu_     .= '<div class="info gradient-effect">';
    $html_menu_     .= '<time datetime="'. $row_article->datecreated .'">'. $row_article->datecreated .'</time>';
    $html_menu_     .= '<h4 class="title"><a href="'.$lang.'/event-details/'.$row_article->id.'">'.$name.'</a></h4>';
    $html_menu_     .= '</div>';

    $html_menu_     .= '<div class="clear"></div>';
    $html_menu_     .= '</article>';
    $i ++;
} 


view::replace("[html_]",            $html_ );
view::replace("[html_menu_]",       $html_menu_ );
view::replace("[count_article]",    $count_article );
view::replace("[pagename]",         $pagename);
view::display();
?>
