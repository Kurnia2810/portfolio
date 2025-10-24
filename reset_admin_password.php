<?php
/**
 * Reset Admin Password
 * Gunakan file ini untuk reset password admin jika lupa atau error
 */

require_once __DIR__ . '/php/config_supabase.php';

echo "<h1>🔑 Reset Admin Password</h1>";
echo "<hr>";

// New password
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

echo "<h2>📝 New Password Details:</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Field</th><th>Value</th></tr>";
echo "<tr><td><b>Plain Password</b></td><td><code>$newPassword</code></td></tr>";
echo "<tr><td><b>Hashed (bcrypt)</b></td><td><code>$hashedPassword</code></td></tr>";
echo "<tr><td><b>Hash Length</b></td><td>" . strlen($hashedPassword) . " characters</td></tr>";
echo "</table><br>";

echo "<h2>🔍 Testing password_verify():</h2>";
$testVerify = password_verify('admin123', $hashedPassword);
echo "<p><b>password_verify('admin123', hash):</b> " . ($testVerify ? '✅ TRUE' : '❌ FALSE') . "</p>";

echo "<hr>";
echo "<h2>🚀 Updating Database...</h2>";

try {
    // First, check if admin user exists
    $response = supabase_query('users', [
        'username' => 'eq.admin',
        'limit' => 1
    ]);
    
    if (!$response['success']) {
        echo "<p style='color:red;'><b>❌ Error querying database:</b></p>";
        echo "<pre>" . print_r($response, true) . "</pre>";
        exit;
    }
    
    $users = $response['data'];
    
    if (empty($users)) {
        echo "<p style='color:orange;'><b>⚠️ Admin user not found. Creating new admin user...</b></p>";
        
        // Create new admin user
        $insertResult = supabase_insert('users', [
            'username' => 'admin',
            'password' => $hashedPassword,
            'email' => 'admin@portfolio.com'
        ]);
        
        if ($insertResult['success']) {
            echo "<p style='color:green;'><b>✅ SUCCESS!</b> Admin user created!</p>";
            echo "<h3>Login Credentials:</h3>";
            echo "<ul>";
            echo "<li><b>Username:</b> admin</li>";
            echo "<li><b>Password:</b> admin123</li>";
            echo "</ul>";
        } else {
            echo "<p style='color:red;'><b>❌ FAILED!</b> Could not create admin user.</p>";
            echo "<pre>" . print_r($insertResult, true) . "</pre>";
        }
    } else {
        $adminUser = $users[0];
        $adminId = $adminUser['id'];
        
        echo "<p style='color:green;'><b>✅ Admin user found!</b></p>";
        echo "<p><b>ID:</b> $adminId</p>";
        echo "<p><b>Username:</b> " . $adminUser['username'] . "</p>";
        echo "<p><b>Email:</b> " . ($adminUser['email'] ?? 'N/A') . "</p>";
        echo "<p><b>Current password hash:</b> " . substr($adminUser['password'], 0, 30) . "...</p>";
        
        echo "<br><p><b>Updating password...</b></p>";
        
        // Update password
        $updateResult = supabase_update('users', $adminId, [
            'password' => $hashedPassword,
            'updated_at' => date('c')
        ]);
        
        if ($updateResult['success']) {
            echo "<p style='color:green; font-size:18px;'><b>✅ SUCCESS!</b> Password has been reset!</p>";
            echo "<div style='background:#e8f5e9; padding:20px; border-radius:8px; margin:20px 0;'>";
            echo "<h3>🎉 New Login Credentials:</h3>";
            echo "<ul style='font-size:16px;'>";
            echo "<li><b>Username:</b> <code>admin</code></li>";
            echo "<li><b>Password:</b> <code>admin123</code></li>";
            echo "</ul>";
            echo "</div>";
            
            echo "<h3>🔐 Password Verification Test:</h3>";
            
            // Verify the new password works
            $verifyOld = password_verify('admin123', $adminUser['password']);
            $verifyNew = password_verify('admin123', $hashedPassword);
            
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
            echo "<tr><th>Test</th><th>Result</th></tr>";
            echo "<tr><td>Old hash vs 'admin123'</td><td style='color:" . ($verifyOld ? 'green' : 'red') . ";'>" . ($verifyOld ? '✅ MATCH' : '❌ NO MATCH') . "</td></tr>";
            echo "<tr><td>New hash vs 'admin123'</td><td style='color:" . ($verifyNew ? 'green' : 'red') . ";'>" . ($verifyNew ? '✅ MATCH' : '❌ NO MATCH') . "</td></tr>";
            echo "</table><br>";
            
        } else {
            echo "<p style='color:red;'><b>❌ FAILED!</b> Could not update password.</p>";
            echo "<pre>" . print_r($updateResult, true) . "</pre>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'><b>❌ ERROR:</b> " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h2>📋 Next Steps:</h2>";
echo "<ol>";
echo "<li>Go to <a href='login.html' target='_blank'>Login Page</a></li>";
echo "<li>Login with username: <code>admin</code> and password: <code>admin123</code></li>";
echo "<li>After successful login, change your password in the admin panel</li>";
echo "<li><b>Delete this file</b> (<code>reset_admin_password.php</code>) for security!</li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='test_supabase.php'>← Test Supabase Connection</a> | ";
echo "<a href='login.html'>→ Go to Login</a></p>";
?>
