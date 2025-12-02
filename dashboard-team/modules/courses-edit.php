<?php
// RESTORED TO ORIGINAL PATTERN
$msg = "";
$name_en = ""; $name_ar = "";
$desc_ar = ""; $desc_en = "";
$condition_en = ""; $condition_ar = "";
$includes_en = ""; $includes_ar = "";
$date_start = ""; $date_end = "";
$status = ""; $team_id = "";
$category_id = ""; $price = "";
$keywords = ""; $short_en = "";
$short_ar = ""; $old_imgcourses = "";
$old_image_en = ""; $isactive = "";
$old_video = ""; $img_err = "";
$html_old_images = ""; $html_old_images_en = "";

$params = explode("/", $_GET["url"]);
$request_id = $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
    $request_id = strip_tags($_POST['id']);
    $name_en = strip_tags($_POST['name_en']); $name_ar = strip_tags($_POST['name_ar']);
    $date_start = strip_tags($_POST['date_start']);
    $date_end = strip_tags($_POST['date_end']);
    $price = strip_tags($_POST['price']);
    $condition_en = strip_tags($_POST['condition_en']); $condition_ar = strip_tags($_POST['condition_ar']);
    $includes_en = strip_tags($_POST['includes_en']); $includes_ar = strip_tags($_POST['includes_ar']);
    $short_en = strip_tags($_POST['short_en']); $short_ar = strip_tags($_POST['short_ar']);
    $desc_ar = strip_tags($_POST['desc_ar']); $desc_en = strip_tags($_POST['desc_en']);
    $status = strip_tags($_POST['status']);
    $keywords = strip_tags($_POST['keywords']);
    $is_active = isset($_POST['is_active']) ? $_POST["is_active"] : "0";
    $old_imgcourses = $_POST["old_imgcourses"];

    $arr_imgcourse = [];
    if(!empty($_FILES['image']['tmp_name'])){
      $uploaddir = '../uploads/courses/';
      foreach($_FILES['image']['name'] as $key => $val ){
        $fileimage = basename($_FILES['image']['name'][$key]);
        $uploadfile = $uploaddir . $fileimage;
        if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
          $arr_imgcourse[] = "uploads/courses/".$fileimage;
        }
      }
    }

    $courses_images = ( count($arr_imgcourse) > 0) ? json_encode($arr_imgcourse , true) : $old_imgcourses;

    $arr_imgcourse_en = [];
    if(!empty($_FILES['images_en']['tmp_name'])){
      $uploaddir = '../uploads/courses/';
      foreach($_FILES['images_en']['name'] as $key => $val ){
        $fileimage = basename($_FILES['images_en']['name'][$key]);
        $uploadfile = $uploaddir . $fileimage;
        if (move_uploaded_file($_FILES['images_en']['tmp_name'][$key], $uploadfile)) {
          $arr_imgcourse_en[] = "uploads/courses/".$fileimage;
        }
      }
    }
    $courses_images_en = ( count($arr_imgcourse_en) > 0) ? json_encode($arr_imgcourse_en , true) : $_POST["old_imgcourses_en"];

    // Handle Cloudflare Stream video ID
    $video = isset($_POST['url']) && !empty($_POST['url']) ? strip_tags($_POST['url']) : strip_tags($_POST['old_video']);

    $params = [
      "name_en" => $name_en, "name_ar" => $name_ar,
      "desc_en" => $desc_en, "desc_ar" => $desc_ar,
      "short_ar" => $short_ar, "short_en" => $short_en,
      "condition_en" => $condition_en, "condition_ar" => $condition_ar,
      "includes_en" => $includes_en, "includes_ar" => $includes_ar,
      "price" => $price, "images" => $courses_images,
      "images_en" => $courses_images_en, "status" => $status,
      "date_start" => $date_start, "date_end" => $date_end,
      "video_intro" => $video, "is_active" => $is_active,
      "keywords" => $keywords, "dateupdated" => date("Y-m-d h:i:s"),
    ];

    $result = $obj_db->update('courses', array("id" => $request_id ) ,$params);
    $msg = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-edit-18') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('courses-edit-19') . "</label>";
  }
}

$row = $obj_db->get('courses',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row = $row->first();
  $name_en = $row->name_en;
  $name_ar = $row->name_ar;
  $desc_ar = $row->desc_ar;
  $desc_en = $row->desc_en;
  $condition_en = $row->condition_en;
  $condition_ar = $row->condition_ar;
  $includes_en = $row->includes_en;
  $includes_ar = $row->includes_ar;
  $date_start = $row->date_start;
  $date_end = $row->date_end;
  $status = $row->status;
  $team_id = $row->team_id;
  $category_id = $row->category_id;
  $price = $row->price;
  $keywords = $row->keywords;
  $short_en = $row->short_en;
  $short_ar = $row->short_ar;
  $old_imgcourses = $row->images;
  $old_image_en = $row->images_en;
  $isactive = $row->is_active;
  $old_video = $row->video_intro;

  // Generate video iframe for display
  if(isset($old_video) && !empty($old_video)){
    $video_iframe = "<iframe src='https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/".$old_video."/iframe' style='border: none; border-radius: 10px;' height='100%' width='100%' allow='accelerometer; gyroscope; encrypted-media; picture-in-picture;' allowfullscreen='true'></iframe>";
  } else {
    $video_iframe = '';
  }

  if($row->images != ""){
    $view_images = json_decode( $row->images );
    if(count($view_images) > 0 ){
      foreach($view_images as $img){
        $html_old_images .= "<img class='img-output' src='../".$img."' />";
      }
    }
  }

  if($row->images_en != ""){
    $view_images = json_decode( $row->images_en );
    if(count($view_images) > 0 ){
      foreach($view_images as $img){
        $html_old_images_en .= "<img class='img-output' src='../".$img."' />";
      }
    }
  }
}

$html_teams = "";
$res_teams = $obj_db->get('teams',"*",array('id',">",0));
foreach( $res_teams->results() as $line){
  if($line->is_active == "1"){
    $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    $selected = ($team_id == $line->id) ? "selected='selected'" : "";
    $html_teams .= "<option value='".$line->id."' ".$selected."> $name </option>";
  }
}

$html_categories = "";
$re_categories = $obj_db->get('categories',"*",array('id',">",0));
foreach( $re_categories->results() as $line){
  if($line->is_active == "1"){
    $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    $selected = ($category_id == $line->id) ? "selected='selected'" : "";
    $html_categories .= "<option value='".$line->id."' ".$selected."> $name </option>";
  }
}

$html_is_active = "";
$unselected = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";

// Build status dropdown with correct selected value
$html_status_options = "";
$waiting_selected = ($status == "waiting") ? "selected='selected'" : "";
$finished_selected = ($status == "finished") ? "selected='selected'" : "";
$cancel_selected = ($status == "cancel") ? "selected='selected'" : "";

$html_status_options .= "<option value='waiting' ".$waiting_selected.">انتظار</option>";
$html_status_options .= "<option value='finished' ".$finished_selected.">منتهي</option>";
$html_status_options .= "<option value='cancel' ".$cancel_selected.">ملغي</option>";

view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 50);

view::replace("[request_id]", $request_id);
view::replace("[name_en]", $name_en);
view::replace("[name_ar]", $name_ar);
view::replace("[desc_ar]", $desc_ar);
view::replace("[desc_en]", $desc_en);
view::replace("[short_en]", $short_en);
view::replace("[short_ar]", $short_ar);
view::replace("[includes_en]", $includes_en);
view::replace("[includes_ar]", $includes_ar);
view::replace("[condition_en]", $condition_en);
view::replace("[condition_ar]", $condition_ar);
view::replace("[date_start]", $date_start);
view::replace("[date_end]", $date_end);
view::replace("[status]", $status);
view::replace("[team_id]", $team_id);
view::replace("[price]", $price);
view::replace("[keywords]", $keywords);
view::replace("[old_image_en]", $old_image_en);
view::replace("[old_imgcourses]", $old_imgcourses);
view::replace("[html_old_images]", $html_old_images);
view::replace("[html_old_images_en]", $html_old_images_en);
view::replace("[html_teams]", $html_teams);
view::replace("[html_is_active]", $html_is_active);
view::replace("[html_status_options]", $html_status_options);
view::replace("[isactive]", $isactive);
view::replace("[old_video]", $old_video);
view::replace("[video_iframe]", $video_iframe);
view::replace("[html_categories]", $html_categories);
view::replace("[pagename]", $pagename."/".$request_id);
view::replace("[msg]", $msg);
view::replace("[img_err]", $img_err);

view::display();
?>