<?php
/**
 * PHP Environment Diagnostic
 * Check if all required extensions are enabled
 */

echo "<h1>🔍 PHP Environment Check</h1>";
echo "<hr>";

echo "<h2>✅ PHP Information</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";
echo "<tr><td><b>PHP Version</b></td><td>" . phpversion() . "</td></tr>";
echo "<tr><td><b>Server Software</b></td><td>" . $_SERVER['SERVER_SOFTWARE'] . "</td></tr>";
echo "<tr><td><b>Document Root</b></td><td>" . $_SERVER['DOCUMENT_ROOT'] . "</td></tr>";
echo "</table><br>";

echo "<h2>🔧 Required Extensions</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Extension</th><th>Status</th></tr>";

$extensions = [
    'curl' => 'Required for Supabase API',
    'json' => 'Required for JSON processing',
    'mbstring' => 'Required for string handling',
    'openssl' => 'Required for HTTPS'
];

foreach ($extensions as $ext => $desc) {
    $loaded = extension_loaded($ext);
    $icon = $loaded ? '✅' : '❌';
    $color = $loaded ? 'green' : 'red';
    echo "<tr><td><b>$ext</b><br><small>$desc</small></td>";
    echo "<td style='color:$color;'><b>$icon " . ($loaded ? 'Enabled' : 'DISABLED') . "</b></td></tr>";
}

echo "</table><br>";

echo "<h2>⚙️ PHP Configuration</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";

$settings = [
    'allow_url_fopen' => ini_get('allow_url_fopen'),
    'max_execution_time' => ini_get('max_execution_time'),
    'memory_limit' => ini_get('memory_limit'),
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'display_errors' => ini_get('display_errors'),
    'error_reporting' => ini_get('error_reporting')
];

foreach ($settings as $name => $value) {
    echo "<tr><td><b>$name</b></td><td>$value</td></tr>";
}

echo "</table><br>";

echo "<h2>🌐 Network Test</h2>";

// Test if cURL can reach google.com
if (function_exists('curl_init')) {
    echo "<p>Testing connection to google.com...</p>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://www.google.com');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_NOBODY, true); // HEAD request only
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($httpCode >= 200 && $httpCode < 400) {
        echo "<p style='color:green;'><b>✅ Network OK</b> - Can connect to internet (HTTP Code: $httpCode)</p>";
    } else {
        echo "<p style='color:red;'><b>❌ Network Issue</b> - Cannot connect to internet</p>";
        echo "<p>HTTP Code: $httpCode</p>";
        if ($curlError) {
            echo "<p>cURL Error: $curlError</p>";
        }
    }
} else {
    echo "<p style='color:red;'><b>❌ cURL not available</b></p>";
}

echo "<hr>";
echo "<h2>📋 Summary</h2>";

$allGood = extension_loaded('curl') && extension_loaded('json') && extension_loaded('openssl');

if ($allGood) {
    echo "<p style='color:green; font-size:18px;'><b>✅ All required extensions are enabled!</b></p>";
    echo "<p>Your PHP environment is ready for Supabase.</p>";
} else {
    echo "<p style='color:red; font-size:18px;'><b>❌ Some extensions are missing!</b></p>";
    echo "<p><b>Action required:</b></p>";
    echo "<ol>";
    if (!extension_loaded('curl')) {
        echo "<li>Enable cURL: Edit php.ini and uncomment <code>extension=curl</code></li>";
    }
    if (!extension_loaded('openssl')) {
        echo "<li>Enable OpenSSL: Edit php.ini and uncomment <code>extension=openssl</code></li>";
    }
    echo "<li>Restart Apache in XAMPP Control Panel</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<p><a href='test_supabase.php'>→ Test Supabase Connection</a></p>";
echo "<p><a href='index.html'>← Back to Homepage</a></p>";
?>
