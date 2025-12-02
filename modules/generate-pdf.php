<?php
// Prevent any output before PDF
ob_clean();

$lang_user = $obj_lg->GETLANG();
require_once __DIR__ . '/../mpdf/vendor/autoload.php';
require_once __DIR__ . '/../php-qrcode/vendor/autoload.php';

use chillerlan\QRCode\{QRCode, QROptions};

// Initialize variables
$course_name = "";
$user_name = "";
$course_date = "";
$generate_certificate = false;

// Check if user is logged in
if(!isset($_SESSION['userdata_web'])){
    $url_home = URL_HOST_WEB;
    header("Location: ".$url_home.$obj_lg->GETLANG()."/home");
    exit();
}

try {
    // Get certificate code from URL
    $params = explode("/" , $_GET["url"]);
    $certificate_code = $params[count($params) - 1];
    
    // Get user info
    $user_info = $_SESSION['userdata_web'];
    
    // Get certificate from database
    $certificate_query = $obj_db->get('user_certification',"*",array('certification_code',"=",$certificate_code));
    if(!$certificate_query || $certificate_query->count() == 0){
        throw new Exception("Certificate not found");
    }
    
    $row = $certificate_query->first();
    $course_id = $row->course_id;
    
    // Check if certificate belongs to current user
    if($row->user_id != $user_info->id){
        throw new Exception("Access denied");
    }
    
    // Get course info
    $course_query = $obj_db->get('courses',"*",array('id',"=",$course_id));
    if($course_query && $course_query->count() > 0) {
        $course_info = $course_query->first();
        $course_name = $lang_user == 'ar' ? $course_info->name_ar : $course_info->name_en;
    } else {
        $course_name = "Course #" . $course_id;
    }
    
    // Prepare user name
    $user_name = $user_info->name;
    if(isset($user_info->lastname) && !empty($user_info->lastname)) {
        $user_name .= ' ' . $user_info->lastname;
    }
    
    // Prepare date
    $course_date = date('d/m/Y', strtotime($row->datecreated));
    
    // Generate QR code
    $options = new QROptions([
        'version'      => 3,
        'outputType'   => QRCode::OUTPUT_IMAGE_PNG,
        'scale'        => 5,
    ]);
    
    $data = 'https://wafeeq.com/'.$lang_user.'/v/'.$certificate_code;
    $qrcode = new QRCode($options);
    $qrSrc = $qrcode->render($data);
    
    // Setup PDF with Arabic font support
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
        'default_font' => '29ltbukra',
        'format' => 'A4',
        'mode' => 'utf-8',
        'orientation' => 'L'
    ]);
    
    // CSS styles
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
    }';
    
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
        }';
    } else {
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
        }';
    }
    
    // Set background image
    $bg_image = "img/certification/images/wafeeq_certification_".$lang_user.".png";
    if(file_exists($bg_image)) {
        $mpdf->SetDefaultBodyCSS('background', "url('".$bg_image."')");
        $mpdf->SetDefaultBodyCSS('background-image-resize', 6);
    }
    
    // Write styles
    $mpdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);
    
    // Generate HTML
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
    </div>';
    
    // Write HTML and output PDF
    $mpdf->WriteHTML($html);
    $mpdf->Output('certificate.pdf', 'I');
    exit();
    
} catch (Exception $e) {
    // If any error occurs, show error page
    view::readfile($pagename);
    view::replace("[language]", $obj_lg->GETLANG());
    view::replace("[lang]", $obj_lg->GETLANG());
    view::replacepage($pagename, $obj_lg , 40);
    
    $ms_notfound = "<p class='notfound'><span class='en'>Certificate error: " . htmlspecialchars($e->getMessage()) . "</span><span class='ar'>خطأ في الشهادة</span></p>";
    view::replace("[ms_notfound]", $ms_notfound);
    view::replace("[pagename]", $pagename);
    view::display();
}
?>