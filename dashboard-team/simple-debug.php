<?php
// Simple debug to test basic functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Simple Course Add Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

// Test 1: Check if we can include files
echo "<h2>1. File Include Test:</h2>";

$files_to_check = [
    '../includes/setting.php',
    '../includes/DB.php',
    '../includes/Language.php',
    'includes/setting.php',
    'includes/DB.php',
    'includes/Language.php'
];

foreach($files_to_check as $file) {
    if(file_exists($file)) {
        echo "<p style='color: green;'>✅ Found: $file</p>";
    } else {
        echo "<p style='color: red;'>❌ Missing: $file</p>";
    }
}

// Test 2: Try to include and initialize
echo "<h2>2. Database Connection Test:</h2>";
try {
    if(file_exists('../includes/setting.php')) {
        include_once '../includes/setting.php';
        echo "<p style='color: green;'>✅ setting.php loaded</p>";
    }

    if(file_exists('../includes/DB.php')) {
        include_once '../includes/DB.php';
        echo "<p style='color: green;'>✅ DB.php loaded</p>";

        $obj_db = DB::getInstance();
        echo "<p style='color: green;'>✅ Database instance created</p>";

        // Test simple query
        $test_query = $obj_db->query("SELECT 1 as test");
        if($test_query) {
            echo "<p style='color: green;'>✅ Database connection working</p>";
        } else {
            echo "<p style='color: red;'>❌ Database connection failed</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Check courses table
echo "<h2>3. Courses Table Test:</h2>";
try {
    if(isset($obj_db)) {
        $courses = $obj_db->query("SELECT COUNT(*) as total FROM courses");
        if($courses && $courses->count() > 0) {
            $count = $courses->first()->total;
            echo "<p style='color: green;'>✅ Courses table exists with $count records</p>";
        }

        // Check table structure
        $structure = $obj_db->query("SHOW COLUMNS FROM courses");
        if($structure && $structure->count() > 0) {
            echo "<p style='color: green;'>✅ Courses table has " . $structure->count() . " columns</p>";
            echo "<h4>Key Columns:</h4>";
            foreach($structure->results() as $col) {
                if(in_array($col->Field, ['name_en', 'name_ar', 'video_intro', 'team_id', 'status'])) {
                    echo "<p>- {$col->Field}: {$col->Type}</p>";
                }
            }
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Table test error: " . $e->getMessage() . "</p>";
}

// Test 4: Check session
echo "<h2>4. Session Test:</h2>";
session_start();
if(isset($_SESSION['userdata_team'])) {
    echo "<p style='color: green;'>✅ Team session exists</p>";
    $team = $_SESSION['userdata_team'];
    echo "<p>Team ID: " . (isset($team->id) ? $team->id : 'NOT SET') . "</p>";
} else {
    echo "<p style='color: orange;'>⚠️ No team session (need to login first)</p>";
}

// Test 5: Complete Course Insert Test with All Fields
echo "<h2>5. Complete Course Insert Test (All Fields + Content):</h2>";
if(isset($obj_db)) {
    try {
        // Sample images for testing (simulated paths)
        $sample_images = [
            "uploads/courses/course-image-1.jpg",
            "uploads/courses/course-image-2.jpg"
        ];

        $sample_images_en = [
            "uploads/courses/course-image-en-1.jpg",
            "uploads/courses/course-image-en-2.jpg"
        ];

        $test_data = [
            "name_en" => "Complete Advanced Programming Course",
            "name_ar" => "دورة البرمجة المتقدمة الشاملة",
            "desc_en" => "This comprehensive course covers advanced programming concepts including object-oriented programming, design patterns, database integration, and modern web development frameworks. Students will build real-world projects and gain hands-on experience.",
            "desc_ar" => "تغطي هذه الدورة الشاملة مفاهيم البرمجة المتقدمة بما في ذلك البرمجة الكائنية، أنماط التصميم، تكامل قواعد البيانات، وأطر تطوير الويب الحديثة. سيقوم الطلاب ببناء مشاريع حقيقية واكتساب خبرة عملية.",
            "condition_en" => "Prerequisites: Basic knowledge of programming fundamentals, HTML/CSS, and database concepts. Access to a computer with internet connection. Recommended: 2+ years programming experience.",
            "condition_ar" => "المتطلبات المسبقة: معرفة أساسية بأسس البرمجة، HTML/CSS، ومفاهيم قواعد البيانات. الوصول إلى جهاز كمبيوتر مع اتصال بالإنترنت. موصى به: خبرة برمجية لأكثر من سنتين.",
            "includes_en" => "Course includes: 50+ video lectures, downloadable resources, hands-on projects, quizzes and assessments, lifetime access, certificate of completion, 24/7 support forum, source code files.",
            "includes_ar" => "تشمل الدورة: أكثر من 50 محاضرة فيديو، موارد قابلة للتحميل، مشاريع عملية، اختبارات وتقييمات، وصول مدى الحياة، شهادة إتمام، منتدى دعم على مدار الساعة، ملفات الكود المصدري.",
            "short_en" => "Master advanced programming with hands-on projects",
            "short_ar" => "إتقان البرمجة المتقدمة مع مشاريع عملية",
            "team_id" => 1,
            "category_id" => 1,
            "price" => "299.99",
            "status" => "active",
            "video_intro" => "cloudflare-stream-intro-abc123def456", // Cloudflare Stream video ID
            "language" => "0", // Both languages
            "level" => "2", // Advanced level
            "max_num_student" => "100",
            "duration" => "45:30", // 45 hours 30 minutes
            "keywords" => "programming,advanced,web development,database,OOP,design patterns,javascript,php,mysql",
            "images" => json_encode($sample_images),
            "images_en" => json_encode($sample_images_en),
            "date_start" => date('Y-m-d'),
            "date_end" => date('Y-m-d', strtotime('+60 days')),
            "is_active" => "1"
        ];

        echo "<p><strong>Complete Test Data (All Fields):</strong></p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th style='width: 200px;'>Field</th><th>Value</th></tr>";
        foreach($test_data as $key => $value) {
            $display_value = (strlen($value) > 100) ? substr($value, 0, 100) . "..." : $value;
            echo "<tr><td><strong>$key</strong></td><td>$display_value</td></tr>";
        }
        echo "</table>";

        echo "<h3>Field Details:</h3>";
        echo "<ul>";
        echo "<li><strong>Images:</strong> " . count($sample_images) . " Arabic images</li>";
        echo "<li><strong>Images EN:</strong> " . count($sample_images_en) . " English images</li>";
        echo "<li><strong>Video:</strong> Cloudflare Stream ID provided</li>";
        echo "<li><strong>Price:</strong> Paid course (\$299.99)</li>";
        echo "<li><strong>Duration:</strong> 45 hours 30 minutes</li>";
        echo "<li><strong>Max Students:</strong> 100 students</li>";
        echo "<li><strong>Course Level:</strong> Advanced (2)</li>";
        echo "<li><strong>Language Support:</strong> Both Arabic and English</li>";
        echo "</ul>";

        // Test actual insertion
        echo "<p style='color: blue;'>🔄 Testing complete course insertion...</p>";
        $result = $obj_db->insert('courses', $test_data);

        if($result === true) {
            echo "<p style='color: green;'>✅ Complete course inserted successfully!</p>";

            // Get the created course
            $last_course = $obj_db->query("SELECT * FROM courses WHERE team_id = 1 ORDER BY id DESC LIMIT 1");
            if($last_course && $last_course->count() > 0) {
                $course = $last_course->first();
                echo "<h4>Created Course Details:</h4>";
                echo "<table border='1' style='border-collapse: collapse;'>";
                echo "<tr><th>Field</th><th>Value</th></tr>";
                echo "<tr><td>ID</td><td>{$course->id}</td></tr>";
                echo "<tr><td>Name AR</td><td>{$course->name_ar}</td></tr>";
                echo "<tr><td>Name EN</td><td>{$course->name_en}</td></tr>";
                echo "<tr><td>Price</td><td>{$course->price}</td></tr>";
                echo "<tr><td>Duration</td><td>{$course->duration}</td></tr>";
                echo "<tr><td>Max Students</td><td>{$course->max_num_student}</td></tr>";
                echo "<tr><td>Video Intro</td><td>{$course->video_intro}</td></tr>";
                echo "<tr><td>Status</td><td>{$course->status}</td></tr>";
                echo "<tr><td>Team ID</td><td>{$course->team_id}</td></tr>";
                echo "<tr><td>Category ID</td><td>{$course->category_id}</td></tr>";
                echo "<tr><td>Images Count</td><td>" . count(json_decode($course->images)) . "</td></tr>";
                echo "<tr><td>Images EN Count</td><td>" . count(json_decode($course->images_en)) . "</td></tr>";
                echo "</table>";

                echo "<h4>✅ COMPREHENSIVE COURSE CREATION SUCCESS!</h4>";
                echo "<p>All fields populated, images and video included, ready for use.</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Complete course insertion failed!</p>";
            echo "<p>Result: " . var_export($result, true) . "</p>";
        }

    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Complete course insert error: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>6. PHP Configuration:</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Error Reporting: " . error_reporting() . "</p>";
echo "<p>Display Errors: " . ini_get('display_errors') . "</p>";
echo "<p>Memory Limit: " . ini_get('memory_limit') . "</p>";

echo "<h2>7. Next Steps:</h2>";
echo "<ul>";
echo "<li>If database connection fails → Check credentials in setting.php</li>";
echo "<li>If table missing → Check database schema</li>";
echo "<li>If session missing → Login to dashboard-team first</li>";
echo "<li>If includes missing → Check file paths</li>";
echo "</ul>";

echo "<p><strong>Debug completed successfully!</strong></p>";
?>