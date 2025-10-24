<?php
/**
 * Supabase Connection Test
 * Test apakah credentials Supabase Anda sudah benar
 * 
 * IMPORTANT: This file ONLY loads config_supabase.php directly
 * to avoid function redeclaration conflicts with config_env.php
 */

// Load ONLY Supabase config (session_start is called inside)
require_once __DIR__ . '/php/config_supabase.php';

echo "<h1>🔍 Supabase Connection Test</h1>";
echo "<hr>";

// Test 1: Check if constants are defined
echo "<h2>✅ Step 1: Check Configuration</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Setting</th><th>Status</th></tr>";

$checks = [
    'SUPABASE_URL' => defined('SUPABASE_URL') && !empty(SUPABASE_URL) && SUPABASE_URL !== 'YOUR_SUPABASE_URL' && SUPABASE_URL !== 'https://your-project.supabase.co',
    'SUPABASE_ANON_KEY' => defined('SUPABASE_ANON_KEY') && !empty(SUPABASE_ANON_KEY) && SUPABASE_ANON_KEY !== 'YOUR_ANON_KEY' && strlen(SUPABASE_ANON_KEY) > 100,
    'SUPABASE_SERVICE_KEY' => defined('SUPABASE_SERVICE_KEY') && !empty(SUPABASE_SERVICE_KEY) && SUPABASE_SERVICE_KEY !== 'YOUR_SERVICE_KEY' && strlen(SUPABASE_SERVICE_KEY) > 100,
];

foreach ($checks as $name => $status) {
    $icon = $status ? '✅' : '❌';
    $text = $status ? 'Configured' : 'NOT CONFIGURED';
    $color = $status ? 'green' : 'red';
    echo "<tr><td><b>$name</b></td><td style='color:$color;'>$icon $text</td></tr>";
}

echo "</table><br>";

// Display values (masked for security)
$allConfigured = $checks['SUPABASE_URL'] && $checks['SUPABASE_ANON_KEY'] && $checks['SUPABASE_SERVICE_KEY'];

if ($allConfigured) {
    echo "<p style='color:green;'><b>✅ All credentials are configured!</b></p>";
    echo "<p><b>SUPABASE_URL:</b> " . SUPABASE_URL . "</p>";
    echo "<p><b>SUPABASE_ANON_KEY:</b> " . substr(SUPABASE_ANON_KEY, 0, 20) . "..." . substr(SUPABASE_ANON_KEY, -10) . "</p>";
    echo "<p><b>SUPABASE_SERVICE_KEY:</b> " . substr(SUPABASE_SERVICE_KEY, 0, 20) . "..." . substr(SUPABASE_SERVICE_KEY, -10) . "</p>";
} else {
    echo "<p style='color:red;'><b>⚠️ Please update your credentials in php/config_supabase.php</b></p>";
    echo "<p><b>Get credentials from:</b> Supabase Dashboard → Settings → API</p>";
    echo "<ul>";
    echo "<li>Project URL</li>";
    echo "<li>anon public key</li>";
    echo "<li>service_role secret key</li>";
    echo "</ul>";
}

// Test 2: Test API Connection
echo "<hr>";
echo "<h2>🌐 Step 2: Test API Connection</h2>";

// Check if cURL is enabled
if (!function_exists('curl_init')) {
    echo "<p style='color:red;'><b>❌ FAILED!</b> cURL extension is not enabled!</p>";
    echo "<p><b>Solution:</b> Enable cURL in php.ini (uncomment extension=curl)</p>";
} else {
    echo "<p style='color:green;'>✅ cURL extension is enabled</p>";
}

try {
    // Test simple query to users table
    $result = supabase_query('users', ['limit' => 1]);
    
    if ($result['success']) {
        echo "<p style='color:green;'><b>✅ SUCCESS!</b> Connected to Supabase successfully!</p>";
        echo "<p>Found " . count($result['data']) . " user(s) in database.</p>";
        
        if (!empty($result['data'])) {
            echo "<h3>Sample Data:</h3>";
            echo "<pre>" . json_encode($result['data'][0], JSON_PRETTY_PRINT) . "</pre>";
        }
    } else {
        echo "<p style='color:red;'><b>❌ FAILED!</b> Could not connect to Supabase.</p>";
        echo "<p><b>Error:</b> " . ($result['message'] ?? 'Unknown error') . "</p>";
        echo "<p><b>HTTP Code:</b> " . ($result['code'] ?? 'N/A') . "</p>";
        
        if (isset($result['error'])) {
            echo "<h3>Error Details:</h3>";
            echo "<pre>" . print_r($result['error'], true) . "</pre>";
        }
        
        echo "<h3>🔧 Troubleshooting:</h3>";
        echo "<ol>";
        echo "<li><b>Check credentials:</b> Verify SUPABASE_URL and ANON_KEY are correct</li>";
        echo "<li><b>Check database:</b> Run database_supabase.sql in Supabase SQL Editor</li>";
        echo "<li><b>Check project:</b> Verify Supabase project is not paused</li>";
        echo "<li><b>Check RLS:</b> Verify RLS policies allow public read access</li>";
        echo "<li><b>Check firewall:</b> Ensure your firewall allows outbound HTTPS</li>";
        echo "<li><b>Test URL:</b> Try opening " . SUPABASE_URL . " in browser</li>";
        echo "</ol>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'><b>❌ ERROR!</b> Exception occurred.</p>";
    echo "<p><b>Message:</b> " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Test 3: Test Storage
echo "<hr>";
echo "<h2>📦 Step 3: Test Storage Bucket</h2>";

try {
    // List storage buckets
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, SUPABASE_STORAGE_URL . '/bucket');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $buckets = json_decode($response, true);
        echo "<p style='color:green;'><b>✅ SUCCESS!</b> Storage accessible.</p>";
        
        $portfolioBucket = false;
        if (!empty($buckets)) {
            echo "<p>Found " . count($buckets) . " bucket(s):</p>";
            echo "<ul>";
            foreach ($buckets as $bucket) {
                $name = $bucket['name'] ?? 'Unknown';
                $public = ($bucket['public'] ?? false) ? '🌐 Public' : '🔒 Private';
                echo "<li><b>$name</b> - $public</li>";
                if ($name === 'portfolio-images') {
                    $portfolioBucket = true;
                }
            }
            echo "</ul>";
        }
        
        if ($portfolioBucket) {
            echo "<p style='color:green;'><b>✅ 'portfolio-images' bucket found!</b></p>";
        } else {
            echo "<p style='color:orange;'><b>⚠️ 'portfolio-images' bucket NOT found!</b></p>";
            echo "<p>Create it in Supabase Dashboard → Storage → New Bucket</p>";
        }
    } else {
        echo "<p style='color:red;'><b>❌ FAILED!</b> Could not access storage.</p>";
        echo "<p>HTTP Code: $httpCode</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'><b>❌ ERROR!</b> " . $e->getMessage() . "</p>";
}

// Test 4: Summary
echo "<hr>";
echo "<h2>📊 Summary</h2>";

$allConfigured = $checks['SUPABASE_URL'] && $checks['SUPABASE_ANON_KEY'] && $checks['SUPABASE_SERVICE_KEY'];

if ($allConfigured) {
    echo "<p style='color:green; font-size:18px;'><b>✅ Configuration Complete!</b></p>";
    echo "<p>Your Supabase credentials are configured. If API test passed, you're ready to go!</p>";
} else {
    echo "<p style='color:red; font-size:18px;'><b>❌ Configuration Incomplete!</b></p>";
    echo "<p>Please update your credentials in <code>php/config_supabase.php</code></p>";
}

echo "<hr>";
echo "<h3>📚 Next Steps:</h3>";
echo "<ol>";
echo "<li>If all tests passed: Test login at <a href='login.html'>login.html</a></li>";
echo "<li>If tests failed: Check <a href='SUPABASE_SETUP.md'>SUPABASE_SETUP.md</a> for detailed guide</li>";
echo "<li>Verify database schema imported: <code>database_supabase.sql</code></li>";
echo "<li>Create storage bucket: <code>portfolio-images</code></li>";
echo "</ol>";

echo "<p><a href='index.html'>← Back to Homepage</a></p>";
?>
