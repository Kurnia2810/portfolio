<?php
require_once 'config_supabase.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $subject = clean_input($_POST['subject']);
    $pesan = clean_input($_POST['pesan']);

    // Validate input
    if (empty($nama) || empty($email) || empty($subject) || empty($pesan)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit;
    }

    // Validate email
    if (!is_valid_email($email)) {
        echo json_encode(['success' => false, 'message' => 'Email tidak valid']);
        exit;
    }

    try {
        // Get client IP
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        // Insert contact message
        $messageData = [
            'nama' => $nama,
            'email' => $email,
            'subject' => $subject,
            'pesan' => $pesan,
            'ip_address' => $ipAddress,
            'status' => 'unread'
        ];
        
        $result = supabase_insert('contact_messages', $messageData);
        
        if ($result['success']) {
            // Optional: Send email notification to admin
            // You can implement email sending here using PHPMailer or similar
            
            echo json_encode([
                'success' => true,
                'message' => '✅ Pesan berhasil dikirim! Kami akan segera menghubungi Anda.'
            ]);
        } else {
            echo json_encode(handle_api_error($result));
        }
        
    } catch (Exception $e) {
        log_error('Contact form error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => '❌ Gagal mengirim pesan. Silakan coba lagi.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
