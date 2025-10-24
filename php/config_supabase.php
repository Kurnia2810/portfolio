<?php
/**
 * Supabase Configuration
 * Portfolio 3D Web Application - Supabase Version
 */

session_start();

// ================================================
// SUPABASE CONFIGURATION
// ================================================

// Get these from: Supabase Dashboard > Settings > API
define('SUPABASE_URL', 'https://pgyynygdmcrhvwuslqlp.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InBneXlueWdkbWNyaHZ3dXNscWxwIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjEyNjk4NTUsImV4cCI6MjA3Njg0NTg1NX0.pQZLlenXCzrCnTYI29WsyMbGFImNSpR7XfViWuZXASU'); // Public key for frontend
define('SUPABASE_SERVICE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InBneXlueWdkbWNyaHZ3dXNscWxwIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc2MTI2OTg1NSwiZXhwIjoyMDc2ODQ1ODU1fQ.1pEO04X6DXObZ7d999hVDEVnatHmYcCKuRcua-zVX08'); // Secret key for backend only

// Alternative: Use environment variables (recommended for production)
// define('SUPABASE_URL', getenv('SUPABASE_URL'));
// define('SUPABASE_ANON_KEY', getenv('SUPABASE_ANON_KEY'));
// define('SUPABASE_SERVICE_KEY', getenv('SUPABASE_SERVICE_KEY'));

// ================================================
// SUPABASE REST API ENDPOINTS
// ================================================
define('SUPABASE_REST_URL', SUPABASE_URL . '/rest/v1');
define('SUPABASE_AUTH_URL', SUPABASE_URL . '/auth/v1');
define('SUPABASE_STORAGE_URL', SUPABASE_URL . '/storage/v1');

// ================================================
// STORAGE BUCKET
// ================================================
define('STORAGE_BUCKET', 'portfolio-images');

// ================================================
// HELPER FUNCTIONS
// ================================================

/**
 * Make a REST API request to Supabase
 * 
 * @param string $endpoint - API endpoint (e.g., '/project')
 * @param string $method - HTTP method (GET, POST, PATCH, DELETE)
 * @param array $data - Request body data
 * @param bool $useServiceKey - Use service key instead of anon key
 * @return array - Response data
 */
function supabase_request($endpoint, $method = 'GET', $data = null, $useServiceKey = false) {
    $url = SUPABASE_REST_URL . $endpoint;
    $key = $useServiceKey ? SUPABASE_SERVICE_KEY : SUPABASE_ANON_KEY;
    
    $headers = [
        'apikey: ' . $key,
        'Authorization: Bearer ' . $key,
        'Content-Type: application/json',
        'Prefer: return=representation' // Return inserted/updated data
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification for local development
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30); // 30 second timeout
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // 10 second connection timeout
    
    if ($data && in_array($method, ['POST', 'PATCH', 'PUT'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Handle cURL errors
    if ($response === false || $curlError) {
        return [
            'success' => false,
            'error' => $curlError ? $curlError : 'Unknown cURL error',
            'message' => 'Connection failed: ' . ($curlError ? $curlError : 'Unknown error'),
            'code' => $httpCode
        ];
    }
    
    if ($httpCode >= 200 && $httpCode < 300) {
        return [
            'success' => true,
            'data' => json_decode($response, true),
            'code' => $httpCode
        ];
    } else {
        $errorData = json_decode($response, true);
        return [
            'success' => false,
            'error' => $errorData,
            'message' => isset($errorData['message']) ? $errorData['message'] : 'Request failed',
            'code' => $httpCode
        ];
    }
}

/**
 * Query Supabase table with filters
 * 
 * @param string $table - Table name
 * @param array $filters - Filters (e.g., ['status' => 'eq.active', 'limit' => 10])
 * @param string $select - Columns to select (default: *)
 * @return array - Response data
 */
function supabase_query($table, $filters = [], $select = '*') {
    $endpoint = '/' . $table . '?select=' . $select;
    
    foreach ($filters as $key => $value) {
        if ($key === 'limit') {
            $endpoint .= '&limit=' . $value;
        } elseif ($key === 'order') {
            $endpoint .= '&order=' . $value;
        } elseif ($key === 'offset') {
            $endpoint .= '&offset=' . $value;
        } else {
            $endpoint .= '&' . $key . '=' . $value;
        }
    }
    
    return supabase_request($endpoint, 'GET');
}

/**
 * Insert data into Supabase table
 * 
 * @param string $table - Table name
 * @param array $data - Data to insert
 * @return array - Response data
 */
function supabase_insert($table, $data) {
    return supabase_request('/' . $table, 'POST', $data, true);
}

/**
 * Update data in Supabase table
 * 
 * @param string $table - Table name
 * @param string $id - Record ID (UUID)
 * @param array $data - Data to update
 * @return array - Response data
 */
function supabase_update($table, $id, $data) {
    $endpoint = '/' . $table . '?id=eq.' . $id;
    return supabase_request($endpoint, 'PATCH', $data, true);
}

/**
 * Delete data from Supabase table
 * 
 * @param string $table - Table name
 * @param string $id - Record ID (UUID)
 * @return array - Response data
 */
function supabase_delete($table, $id) {
    $endpoint = '/' . $table . '?id=eq.' . $id;
    return supabase_request($endpoint, 'DELETE', null, true);
}

/**
 * Upload file to Supabase Storage
 * 
 * @param string $bucket - Bucket name
 * @param string $path - File path in bucket
 * @param string $filePath - Local file path
 * @param string $contentType - File MIME type
 * @return array - Response data
 */
function supabase_upload_file($bucket, $path, $filePath, $contentType) {
    $url = SUPABASE_STORAGE_URL . '/object/' . $bucket . '/' . $path;
    
    $headers = [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY,
        'Content-Type: ' . $contentType
    ];
    
    $fileData = file_get_contents($filePath);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fileData);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode >= 200 && $httpCode < 300) {
        return [
            'success' => true,
            'data' => json_decode($response, true),
            'public_url' => SUPABASE_URL . '/storage/v1/object/public/' . $bucket . '/' . $path
        ];
    } else {
        return [
            'success' => false,
            'error' => json_decode($response, true)
        ];
    }
}

/**
 * Delete file from Supabase Storage
 * 
 * @param string $bucket - Bucket name
 * @param string $path - File path in bucket
 * @return array - Response data
 */
function supabase_delete_file($bucket, $path) {
    $url = SUPABASE_STORAGE_URL . '/object/' . $bucket . '/' . $path;
    
    $headers = [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode >= 200 && $httpCode < 300),
        'code' => $httpCode
    ];
}

/**
 * Sanitize input data
 * 
 * @param string $data - Input data
 * @return string - Sanitized data
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Get current logged in admin user info
 * 
 * @return array|null
 */
function get_current_admin() {
    if (!is_logged_in()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['admin_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? null,
        'email' => $_SESSION['admin_email'] ?? null
    ];
}

/**
 * Validate email format
 * 
 * @param string $email
 * @return bool
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate UUID format
 * 
 * @param string $uuid
 * @return bool
 */
function is_valid_uuid($uuid) {
    return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $uuid) === 1;
}

/**
 * Get file extension from filename
 * 
 * @param string $filename
 * @return string
 */
function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Generate unique filename for upload
 * 
 * @param string $originalName
 * @return string
 */
function generate_unique_filename($originalName) {
    $ext = get_file_extension($originalName);
    return uniqid() . '_' . time() . '.' . $ext;
}

/**
 * Check if file is valid image
 * 
 * @param array $file - $_FILES array element
 * @return bool
 */
function is_valid_image($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    $fileType = $file['type'];
    $fileExt = get_file_extension($file['name']);
    
    return in_array($fileType, $allowedTypes) && in_array($fileExt, $allowedExts);
}

/**
 * Check file size
 * 
 * @param array $file - $_FILES array element
 * @param int $maxSize - Max size in bytes (default 2MB)
 * @return bool
 */
function is_valid_file_size($file, $maxSize = 2097152) {
    return $file['size'] <= $maxSize;
}

// ================================================
// ERROR HANDLING
// ================================================

/**
 * Log error to file
 * 
 * @param string $message
 */
function log_error($message) {
    $logFile = __DIR__ . '/../logs/error.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message" . PHP_EOL;
    
    // Create logs directory if not exists
    $logDir = dirname($logFile);
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

/**
 * Handle API errors
 * 
 * @param array $response - Supabase response
 * @return array - Formatted error response
 */
function handle_api_error($response) {
    $error = $response['error'] ?? ['message' => 'Unknown error'];
    $message = $error['message'] ?? 'An error occurred';
    
    log_error('Supabase API Error: ' . json_encode($error));
    
    return [
        'success' => false,
        'message' => $message,
        'code' => $response['code'] ?? 500
    ];
}

// ================================================
// CONFIGURATION VALIDATION
// ================================================

/**
 * Check if Supabase is configured
 * 
 * @return bool
 */
function is_supabase_configured() {
    return SUPABASE_URL !== 'https://pgyynygdmcrhvwuslqlp.supabase.co' &&
           SUPABASE_ANON_KEY !== 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InBneXlueWdkbWNyaHZ3dXNscWxwIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjEyNjk4NTUsImV4cCI6MjA3Njg0NTg1NX0.pQZLlenXCzrCnTYI29WsyMbGFImNSpR7XfViWuZXASU' &&
           SUPABASE_SERVICE_KEY !== 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InBneXlueWdkbWNyaHZ3dXNscWxwIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc2MTI2OTg1NSwiZXhwIjoyMDc2ODQ1ODU1fQ.1pEO04X6DXObZ7d999hVDEVnatHmYcCKuRcua-zVX08';
}

// ================================================
// AUTO-CHECK CONFIGURATION
// ================================================

if (!is_supabase_configured()) {
    if (php_sapi_name() !== 'cli') {
        // Only show warning in web context
        error_log('WARNING: Supabase is not configured. Please update config_supabase.php');
    }
}

?>
