<?php
/**
 * Environment Configuration
 * Switch between MySQL (local) and Supabase (cloud)
 */

// Set environment: 'development' or 'production'
define('APP_ENV', 'production'); // CHANGED to 'production' for Supabase

// Debug mode (disable in production)
define('DEBUG_MODE', false); // Disabled for production Supabase

// Configure error reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php-errors.log');
}

// Load appropriate configuration
if (APP_ENV === 'production') {
    // Use Supabase for production
    require_once __DIR__ . '/config_supabase.php';
    define('USING_SUPABASE', true);
    define('BACKEND_TYPE', 'Supabase');
} else {
    // Use MySQL for local development
    require_once __DIR__ . '/config.php';
    define('USING_SUPABASE', false);
    define('BACKEND_TYPE', 'MySQL');
}

/**
 * Get appropriate file based on environment
 * Usage: include(get_backend_file('profile_crud'))
 */
function get_backend_file($filename) {
    if (USING_SUPABASE) {
        return __DIR__ . '/' . $filename . '_supabase.php';
    }
    return __DIR__ . '/' . $filename . '.php';
}

/**
 * Get database connection info for debugging
 */
function get_db_info() {
    if (DEBUG_MODE) {
        return [
            'environment' => APP_ENV,
            'backend' => BACKEND_TYPE,
            'using_supabase' => USING_SUPABASE
        ];
    }
    return ['backend' => BACKEND_TYPE];
}
?>
