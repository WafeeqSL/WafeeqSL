<?php
// SkipCash Credential Verification Script

echo "<h2>SkipCash Credential Verification</h2>";

// Current credentials from your code
$current_keyid = "d015f0ee-c43f-4d8d-86a2-f604569e2408";
$current_secret = "tVfrRjSSiUl02XvlMQV27eAGo9xvkJ2r72G/QRsG8wz6vA14UuVwob2/fDTR4KrJeNLEkC1XywXDI0J3R45OgmwHNenWnfyogSMrIIZbwnXCQMcRB1oQjXfhn2YnI7OxJsb9Lz95J6nUMTwn7RH4+/StKB56LB9BrviNdnFGrR1/mhSRqBjbZuXA1O3TFFauhNul5Ddyl1PuzlW9afEAPAuPwTYd3XAUAayeN4DFou3O9u0SY0ZFmRy1xWvF5+kDaJqjc1vOYw49vw+NTOCSMWA1e0GqJzY51VOWKvpiy/rO9QQUWXaUyAndhcBBCXMQFA1fGQosakxVg31+o3z6Bv5/nllBU+ZoXHVaT7yjw+5TyZ4JmVVg9Yfy0/Y5/uvIebwSBWA8I3sr6R1LOU9yFTb0ksxijYi++Sb4lKL1vQZSTqiXIGJK94gvdnSB6gqXFeemkYKrnU8Jr4H3yu7YrRgqTzOPbsk57/TWx3g50KZwEtBh88sxqbZ9y54Bm3z68q8FBMu4jGdMam+0Jmal6g==";

echo "<h3>Current Credentials:</h3>";
echo "<strong>KeyId:</strong> " . $current_keyid . "<br>";
echo "<strong>Secret Key Length:</strong> " . strlen($current_secret) . " characters<br>";
echo "<strong>Secret Key Preview:</strong> " . substr($current_secret, 0, 20) . "...<br>";

echo "<h3>Credential Validation Checklist:</h3>";
echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0;'>";
echo "1. ✅ Check if KeyId format is correct (UUID format): " . (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $current_keyid) ? "VALID" : "INVALID") . "<br>";
echo "2. ✅ Check if Secret Key is Base64: " . (base64_decode($current_secret, true) !== false ? "VALID BASE64" : "INVALID BASE64") . "<br>";
echo "3. ❓ Account Status: Check SkipCash dashboard<br>";
echo "4. ❓ Environment: Ensure using PRODUCTION credentials<br>";
echo "5. ❓ Permissions: Verify account is approved for payments<br>";
echo "</div>";

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li><strong>Login to SkipCash Dashboard:</strong> https://dashboard.skipcash.app</li>";
echo "<li><strong>Navigate to:</strong> Settings → API Keys → Production</li>";
echo "<li><strong>Copy the correct:</strong> Client ID and Secret Key</li>";
echo "<li><strong>Verify account status:</strong> Should be 'Active' or 'Approved'</li>";
echo "<li><strong>Update credentials</strong> in your payment files</li>";
echo "</ol>";

echo "<h3>Files to Update:</h3>";
echo "<ul>";
echo "<li>/modules/pay.php</li>";
echo "<li>/modules/return.php</li>";
echo "<li>/modules/checkout.php</li>";
echo "<li>/dashboard/modules/pay.php</li>";
echo "</ul>";

echo "<h3>Test with Sandbox (if needed):</h3>";
echo "If you need to test first, use sandbox credentials:<br>";
echo "<strong>Sandbox URL:</strong> https://skipcashtest.azurewebsites.net/api/v1/payments<br>";
echo "<strong>Note:</strong> Sandbox credentials are different from production<br>";

?>