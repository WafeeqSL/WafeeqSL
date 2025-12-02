<?php
// Certificate Verification Page - Standalone
header('Content-Type: text/html; charset=utf-8');

// Get certificate code from URL
$params = explode("/", $_GET["url"]);
$certificate_code = isset($params[count($params) - 1]) ? $params[count($params) - 1] : '';
$lang = isset($params[1]) && ($params[1] == 'en' || $params[1] == 'ar') ? $params[1] : 'ar';

// Initialize database
$db = DB::getInstance();

$certificate_valid = false;
$cert_data = null;

if(!empty($certificate_code) && $certificate_code != 'v') {
    // Query database for certificate
    $cert_query = $db->query("SELECT uc.*, u.name as user_name, u.lastname, c.name_ar, c.name_en 
                               FROM user_certification uc 
                               LEFT JOIN users u ON uc.user_id = u.id 
                               LEFT JOIN courses c ON uc.course_id = c.id 
                               WHERE uc.certification_code = ?", array($certificate_code));
    
    if($cert_query && $cert_query->count() > 0) {
        $cert_data = $cert_query->first();
        $certificate_valid = true;
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($lang == 'ar') ? 'التحقق من الشهادة - أكاديمية وفيق' : 'Certificate Verification - Wafeeq Academy'; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #5f4299 0%, #f57c00 100%);
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        .header {
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: #5f4299;
            margin: 0;
            font-size: 24px;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .success-icon {
            color: #4CAF50;
            font-size: 60px;
            margin-bottom: 20px;
        }
        .error-icon {
            color: #f44336;
            font-size: 60px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .success { color: #4CAF50; }
        .error { color: #f44336; }
        .details {
            background: #f5f5f5;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: <?php echo ($lang == 'ar') ? 'right' : 'left'; ?>;
        }
        .details p {
            margin: 10px 0;
            color: #333;
        }
        .details strong {
            color: #5f4299;
        }
        .code {
            font-family: monospace;
            background: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            display: inline-block;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #5f4299;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #764ba2;
        }
        .footer {
            margin-top: 20px;
            color: #666;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo ($lang == 'ar') ? 'التحقق من صحة الشهادة' : 'Certificate Verification'; ?></h1>
    </div>
    
    <div class="container">
        <div style="text-align: center;">
            <?php if($certificate_valid && $cert_data): ?>
                <!-- Valid Certificate -->
                <div class="success-icon">✓</div>
                <h2 class="title success">
                    <?php echo ($lang == 'ar') ? 'شهادة صحيحة' : 'Valid Certificate'; ?>
                </h2>
                
                <div class="details">
                    <p>
                        <strong><?php echo ($lang == 'ar') ? 'رمز الشهادة:' : 'Certificate Code:'; ?></strong>
                        <span class="code"><?php echo htmlspecialchars($certificate_code); ?></span>
                    </p>
                    <p>
                        <strong><?php echo ($lang == 'ar') ? 'صدرت لـ:' : 'Issued To:'; ?></strong>
                        <?php 
                        $full_name = $cert_data->user_name;
                        if(!empty($cert_data->lastname)) {
                            $full_name .= ' ' . $cert_data->lastname;
                        }
                        echo htmlspecialchars($full_name);
                        ?>
                    </p>
                    <p>
                        <strong><?php echo ($lang == 'ar') ? 'الدورة:' : 'Course:'; ?></strong>
                        <?php 
                        $course_name = ($lang == 'ar') ? $cert_data->name_ar : $cert_data->name_en;
                        echo htmlspecialchars($course_name);
                        ?>
                    </p>
                    <p>
                        <strong><?php echo ($lang == 'ar') ? 'تاريخ الإصدار:' : 'Issue Date:'; ?></strong>
                        <?php echo date('d/m/Y', strtotime($cert_data->datecreated)); ?>
                    </p>
                </div>
                
                <p class="footer">
                    <?php echo ($lang == 'ar') 
                        ? 'تم إصدار هذه الشهادة من قبل أكاديمية وفيق وهي صالحة.' 
                        : 'This certificate was issued by Wafeeq Academy and is valid.'; ?>
                </p>
                
            <?php else: ?>
                <!-- Invalid Certificate -->
                <div class="error-icon">✗</div>
                <h2 class="title error">
                    <?php echo ($lang == 'ar') ? 'شهادة غير صحيحة' : 'Invalid Certificate'; ?>
                </h2>
                
                <p style="color: #666; margin: 20px 0;">
                    <?php echo ($lang == 'ar') 
                        ? 'رمز الشهادة هذا غير صالح أو غير موجود في نظامنا.' 
                        : 'This certificate code is not valid or does not exist in our system.'; ?>
                </p>
                
                <?php if(!empty($certificate_code) && $certificate_code != 'v'): ?>
                <p class="code" style="color: #999;">
                    Code: <?php echo htmlspecialchars($certificate_code); ?>
                </p>
                <?php endif; ?>
            <?php endif; ?>
            
            <a href="/<?php echo $lang; ?>/home" class="back-link">
                <?php echo ($lang == 'ar') ? 'العودة إلى الصفحة الرئيسية' : 'Back to Home'; ?>
            </a>
        </div>
    </div>
</body>
</html>