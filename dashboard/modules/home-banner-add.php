<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 40);

$msg = "";
$img_err_en = "";
$img_err_ar = "";

// Default form data
$form_data = [
    'heading_en' => '',
    'heading_ar' => '',
    'sub_heading_en' => '',
    'sub_heading_ar' => '',
    'description_en' => '',
    'description_ar' => '',
    'image_en' => '',
    'image_ar' => ''
];

// Check if a banner already exists
$existing_banner = $obj_db->query("SELECT * FROM banners LIMIT 1")->first();

if ($existing_banner) {
    // Pre-fill form data with existing banner
    $form_data = [
        'heading_en' => $existing_banner->heading_en,
        'heading_ar' => $existing_banner->heading_ar,
        'sub_heading_en' => $existing_banner->sub_heading_en,
        'sub_heading_ar' => $existing_banner->sub_heading_ar,
        'description_en' => $existing_banner->description_en,
        'description_ar' => $existing_banner->description_ar,
        'image_en' => '../'.$existing_banner->image_en,
        'image_ar' => '../'.$existing_banner->image_ar
    ];
}

if (isset($_POST['save']) && $_POST['saverequest'] == "save") {

    // Capture POST data
    $heading_en      = strip_tags($_POST['heading_en']);
    $heading_ar      = strip_tags($_POST['heading_ar']);
    $sub_heading_en  = strip_tags($_POST['sub_heading_en']);
    $sub_heading_ar  = strip_tags($_POST['sub_heading_ar']);
    $description_en  = strip_tags($_POST['description_en']);
    $description_ar  = strip_tags($_POST['description_ar']);

    $image_en = $form_data['image_en'];
    $image_ar = $form_data['image_ar'];

    // English image upload (optional)
    if (!empty($_FILES['image_en']['name'])) {
        $path = upload::UploadImagePath($_FILES['image_en'], "../uploads/banners/");
        if ($path == "error002") {
            $img_err_en = "The image you try to upload is too large, try another one. err002";
        } elseif ($path == "error001") {
            $img_err_en = "The image you try to upload is not valid, try another one. err001";
        } else {
            $image_en = str_replace("../", "", $path);
        }
    }

    // Arabic image upload (optional)
    if (!empty($_FILES['image_ar']['name'])) {
        $path = upload::UploadImagePath($_FILES['image_ar'], "../uploads/banners/");
        if ($path == "error002") {
            $img_err_ar = "The image you try to upload is too large, try another one. err002";
        } elseif ($path == "error001") {
            $img_err_ar = "The image you try to upload is not valid, try another one. err001";
        } else {
            $image_ar = str_replace("../", "", $path);
        }
    }

    // Prepare parameters
    $params = [
        "heading_en"      => $heading_en,
        "heading_ar"      => $heading_ar,
        "sub_heading_en"  => $sub_heading_en,
        "sub_heading_ar"  => $sub_heading_ar,
        "description_en"  => $description_en,
        "description_ar"  => $description_ar,
        "image_en"        => $image_en,
        "image_ar"        => $image_ar,
    ];
  


    // If record exists → update; else → insert
  
    if ($existing_banner) {
 
        $result = $obj_db->update('banners', ['id' => $existing_banner->id] ,$params);
     
        if ($result) {
          
           $msg = '<label class="alert alert-success">Banner updated successfully!</label>';
        
   
        } else {
            $msg = '<label class="alert alert-danger">Failed to update banner.</label>';
        }
    } else {
        $result = $obj_db->insert('banners', $params);
        if ($result) {
            $msg = '<label class="alert alert-success">Banner added successfully!</label>';
        } else {
            $msg = '<label class="alert alert-danger">Failed to add banner.</label>';
        }
    }

    // Refresh form data after update/insert
    
}

// Now apply replacements using $form_data
view::replace("[required_class]", '<span class="required_span"> * </span>');
view::replace("[heading_en]", $form_data['heading_en']);
view::replace("[heading_ar]", $form_data['heading_ar']);
view::replace("[sub_heading_en]", $form_data['sub_heading_en']);
view::replace("[sub_heading_ar]", $form_data['sub_heading_ar']);
view::replace("[description_en]", $form_data['description_en']);
view::replace("[description_ar]", $form_data['description_ar']);
view::replace("[image_en]", $form_data['image_en']);
view::replace("[image_ar]", $form_data['image_ar']);
view::replace("[msg]", $msg);
view::replace("[img_err]", $img_err_en);
view::replace("[img_err_ar]", $img_err_ar);
view::replace("[pagename]", $pagename);
view::display();
?>
