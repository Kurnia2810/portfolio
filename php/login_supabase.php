<?php
require_once 'config_supabase.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    // Validate input
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username dan password harus diisi']);
        exit;
    }

    try {
        // Query user by username
        $response = supabase_query('users', [
            'username' => 'eq.' . $username,
            'limit' => 1
        ]);

        if (!$response['success']) {
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server']);
            log_error('Login query failed: ' . json_encode($response['error']));
            exit;
        }

        $users = $response['data'];

        if (empty($users)) {
            echo json_encode(['success' => false, 'message' => 'Username tidak ditemukan']);
            exit;
        }

        $user = $users[0];
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_email'] = $user['email'] ?? '';
            
            // Update last_login timestamp
            supabase_update('users', $user['id'], [
                'last_login' => date('c') // ISO 8601 format
            ]);
            
            echo json_encode([
                'success' => true, 
                'message' => 'Login berhasil',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'] ?? ''
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Password salah']);
        }
    } catch (Exception $e) {
        log_error('Login exception: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
