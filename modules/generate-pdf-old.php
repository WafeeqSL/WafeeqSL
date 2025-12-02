<?php
// Prevent any output before PDF
ob_clean();

$lang_user   = $obj_lg->GETLANG();
require_once __DIR__ . '/../mpdf/vendor/autoload.php';
require_once __DIR__ . '/../php-qrcode/vendor/autoload.php';
// Import chillerlan QR code classes
use chillerlan\QRCode\{QRCode, QROptions};

// Simple QR options
$options = new QROptions([
    'version'      => 3,
    'outputType'   => QRCode::OUTPUT_IMAGE_PNG,
    'scale'        => 5,
]);
try {
    $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];
    $mpdf = new \Mpdf\Mpdf([
        'fontDir' => array_merge($fontDirs, [__DIR__ . '/../img/certification']),
    'fontdata' => $fontData + [
        'forehands' => [
            'R' => 'ForehandsRounded-Regular.ttf',
            'B' => 'ForehandsRounded-ExtraBold.ttf',
        ],
        '29ltbukra' => [
            'R' => '29ltbukraregular.ttf',
            'B' => '29ltbukrabold.ttf',
            'BI' => '29ltbukrabolditalic.ttf',
        ],
        'alexandria' => [
            'R' => "Alexandria-VariableFont_wght.ttf",
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ]
    ],
    'default_font' => 'forehands',
    'format' => 'A4',
    'mode' => 'utf-8',
    'orientation' => 'L'
]);


// Load fonts
$stylesheet = '
.name_font {
        font-family: 29ltbukra;
        font-size: 2.4em;
        font-weight: bold;
        font-style: italic;
        color: #662d91;
        width:55%;
        text-align:center;
        position: absolute; 
        top: 36%;
    }
    .course_font {
        font-family: 29ltbukra;
        font-size: 1.5em;
        font-weight: bold;
        font-style: italic;
        color: #f57c00;
        width:55%;
        text-align:center;
        position: absolute; 
        top: 51%; 
    }
    .date_font {
    font-family: 29ltbukra;
        font-size: 16px;
        font-weight: regular;
        color: #000000;
        position: absolute;
        top: 575px;
    }
        .qrcode{
        position: absolute; 
        top: 78%; 
        }
';
if($lang_user == 'ar'){
$stylesheet .= '
.name_font { 
        right: 4%;
    }
    .course_font {
        right: 4%;
    }
    .date_font {
        right: 490px; 
    }
    .qrcode{
        right: 659px;
    }
';
}else{
$stylesheet .= '
.name_font { 
        left: 4%;
    }
    .course_font {
        left: 4%;
    }
    .date_font {
        left: 108px; 
    }
    .qrcode{
        left: 661px;
    }
';
}
// Don't load view yet - it may output content before PDF

//get Name
$course_name    = "";
$user_name      = "";
$date_end       = "";
$course_date    = "";
$generate_certificate = false;


if(!isset($_SESSION['userdata_web'])){
    $url_home            = URL_HOST_WEB;
    header("Location: ".$url_home.$obj_lg->GETLANG()."/home");
    exit();
}
$params 		    = explode("/" , $_GET["url"]);
$certificate_code 	= $params[count($params) - 1];

$user_info =  $_SESSION['userdata_web'];
$certificate_query = $obj_db->get('user_certification',"*",array('certification_code',"=",$certificate_code ));
if($certificate_query && $certificate_query->count() > 0 ){
    $row = $certificate_query->first();
    $course_id = $row->course_id;
    if($row->user_id == $user_info->id){
        $generate_certificate = true;
    }
}
if($generate_certificate){
    $course_query = $obj_db->get('courses',"*",array('id',"=",$course_id));
    if($course_query && $course_query->count() > 0) {
        $course_info = $course_query->first();
        $course_name = $lang_user == 'ar' ? $course_info->name_ar : $course_info->name_en; 
    } else {
        // Course not found, use default
        $course_info = null;
        $course_name = "Course #" . $course_id;
    }
    
    $course_date = date('d/m/Y', strtotime($row->datecreated));
    $data = 'https://wafeeq.com/'.$lang_user.'/v/'.$certificate_code;
    
    // Handle user name - lastname might not exist
    $user_name = $user_info->name;
    if(isset($user_info->lastname) && !empty($user_info->lastname)) {
        $user_name .= ' ' . $user_info->lastname;
    }
    // Generate QR code
    $qrcode = new QRCode($options);
    $qrSrc = $qrcode->render($data);

    // Set background image
    $bg_image = "img/certification/images/wafeeq_certification_".$lang_user.".png";
    if(file_exists($bg_image)) {
        $mpdf->SetDefaultBodyCSS('background', "url('".$bg_image."')");
        $mpdf->SetDefaultBodyCSS('background-image-resize', 6); // Cover full page
    }
    $mpdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);
$html = '
    <div class="name_font">
        <strong>' . htmlspecialchars($user_name) . '</strong>
    </div>
    <div class="course_font">
        ' . htmlspecialchars($course_name) . '
    </div>
    <div class="date_font">
        ' . htmlspecialchars($course_date) . '
    </div>
    <div class="qrcode">
        <img src="' . $qrSrc . '" width="100" height="100" />
    </div>
';
    $mpdf->WriteHTML($html);
    $mpdf->Output('certificate.pdf', 'I');
    exit(); // Important: stop execution after PDF output
} catch (Exception $e) {
    // If PDF generation fails, show error page
    view::readfile($pagename);
    view::replace("[language]",     $obj_lg->GETLANG());
    view::replace("[lang]",         $obj_lg->GETLANG());
    view::replacepage($pagename,    $obj_lg , 40);
    $ms_notfound = "<p class='notfound'><span class='en'>Error generating certificate: " . htmlspecialchars($e->getMessage()) . "</span></p>";
    view::replace("[ms_notfound]",    $ms_notfound );
    view::replace("[pagename]",       $pagename);
    view::display();
    exit();
}
}else{
    // Load view for error page
    view::readfile($pagename);
    view::replace("[language]",     $obj_lg->GETLANG());
    view::replace("[lang]",         $obj_lg->GETLANG());
    view::replacepage($pagename,    $obj_lg , 40);
    $ms_notfound = "<p class='notfound'><span class='en'>Certificate not found or you don't have permission to view it.</span><span class='ar'>الشهادة غير موجودة أو ليس لديك صلاحية لعرضها</span></p>";
    view::replace("[ms_notfound]",    $ms_notfound );
    view::replace("[pagename]",       $pagename);
    view::display();
}
?>
