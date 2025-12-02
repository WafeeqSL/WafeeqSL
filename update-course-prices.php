<?php
require_once("init.php");
$db = DB::getInstance();

echo "<!DOCTYPE html><html><head><title>Update Course Prices</title>";
echo "<style>
body{font-family:Arial;padding:20px;} 
.ok{color:green;background:#e8f5e9;padding:10px;border-radius:5px;margin:10px 0;} 
.error{color:red;background:#ffebee;padding:10px;border-radius:5px;margin:10px 0;}
.warning{color:orange;background:#fff3e0;padding:10px;border-radius:5px;margin:10px 0;}
table{border-collapse:collapse;width:100%;margin:20px 0;} 
th,td{border:1px solid #ddd;padding:8px;text-align:left;} 
th{background:#f2f2f2;}
button{background:#007cba;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;margin:10px 5px 0 0;}
button:hover{background:#005a87;}
input{padding:8px;border:1px solid #ddd;border-radius:4px;width:100px;}
</style></head><body>";

echo "<h1>🏷️ Update Course Prices</h1>";

// Handle form submission
if(isset($_POST['update_prices'])) {
    $updates = [];
    foreach($_POST as $key => $value) {
        if(strpos($key, 'price_') === 0) {
            $course_id = str_replace('price_', '', $key);
            $new_price = floatval($value);
            if($course_id && $new_price >= 0) {
                try {
                    $result = $db->update('courses', array('id' => $course_id), array('price' => $new_price));
                    $updates[] = "Course {$course_id}: Updated to {$new_price}";
                } catch(Exception $e) {
                    $updates[] = "Course {$course_id}: ERROR - " . $e->getMessage();
                }
            }
        }
    }
    
    if(count($updates) > 0) {
        echo "<div class='ok'>";
        echo "<h3>✅ Update Results:</h3>";
        echo "<ul>";
        foreach($updates as $update) {
            echo "<li>{$update}</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
}

echo "<h2>📊 Current Course Prices</h2>";

try {
    $courses = $db->query("SELECT id, name_en, name_ar, price FROM courses WHERE is_active = 1 ORDER BY id");
    if($courses->count() > 0) {
        echo "<form method='POST'>";
        echo "<table>";
        echo "<tr><th>Course ID</th><th>Name (EN)</th><th>Name (AR)</th><th>Current Price</th><th>After Conversion (×3.64)</th><th>New Price</th></tr>";
        
        foreach($courses->results() as $course) {
            $converted = round(floatval($course->price) * 3.64, 2);
            $highlight = ($converted == 141.96) ? 'style="background:#ffeb3b;"' : '';
            
            echo "<tr {$highlight}>";
            echo "<td><strong>{$course->id}</strong></td>";
            echo "<td>" . substr($course->name_en, 0, 40) . "...</td>";
            echo "<td>" . substr($course->name_ar, 0, 40) . "...</td>";
            echo "<td><strong>{$course->price}</strong></td>";
            echo "<td><strong>{$converted} QAR</strong></td>";
            echo "<td><input type='number' name='price_{$course->id}' value='{$course->price}' step='0.01' min='0'></td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<div class='warning'>";
        echo "<h3>⚠️ Suggested Pricing Strategy:</h3>";
        echo "<ul>";
        echo "<li><strong>Basic Courses:</strong> 25-35 (91-127 QAR)</li>";
        echo "<li><strong>Intermediate Courses:</strong> 40-60 (146-218 QAR)</li>";
        echo "<li><strong>Advanced Courses:</strong> 70-100 (255-364 QAR)</li>";
        echo "<li><strong>Premium Courses:</strong> 110+ (400+ QAR)</li>";
        echo "</ul>";
        echo "</div>";
        
        echo "<button type='submit' name='update_prices' onclick=\"return confirm('Are you sure you want to update these course prices?')\">💰 Update Prices</button>";
        echo "</form>";
    }
} catch(Exception $e) {
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
}

echo "<h2>💡 Quick Pricing Suggestions</h2>";
echo "<div style='background:#f9f9f9;padding:20px;border-radius:10px;'>";

try {
    $course_suggestions = [
        10 => ['name' => 'Financial Management Basics', 'suggested' => 45],
        11 => ['name' => 'Photoshop Basic Course', 'suggested' => 55],
        13 => ['name' => 'Correct Your Arabic Writing', 'suggested' => 35],
        19 => ['name' => 'Arabic Language Basics', 'suggested' => 40],
        22 => ['name' => 'Course ID 22', 'suggested' => 50],
        23 => ['name' => 'Illustrator Basics', 'suggested' => 60],
        24 => ['name' => 'Course ID 24', 'suggested' => 45],
    ];
    
    echo "<h3>🎯 Recommended Pricing:</h3>";
    echo "<table>";
    echo "<tr><th>Course ID</th><th>Course Type</th><th>Suggested Price</th><th>QAR Equivalent</th></tr>";
    
    foreach($course_suggestions as $id => $info) {
        $qar = round($info['suggested'] * 3.64, 2);
        echo "<tr>";
        echo "<td><strong>{$id}</strong></td>";
        echo "<td>{$info['name']}</td>";
        echo "<td><strong>{$info['suggested']}</strong></td>";
        echo "<td><strong>{$qar} QAR</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(Exception $e) {
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
}

echo "</div>";

echo "<h2>🚀 After Price Update</h2>";
echo "<div class='ok'>";
echo "<h3>✅ Expected Results:</h3>";
echo "<ul>";
echo "<li>Each course will show its own unique price</li>";
echo "<li>Payment gateway will display correct amounts</li>";
echo "<li>No more universal 141.96 QAR issue</li>";
echo "<li>Customers will see proper course value differentiation</li>";
echo "</ul>";
echo "</div>";

echo "</body></html>";
?>