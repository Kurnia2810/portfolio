<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $subject = clean_input($_POST['subject']);
    $pesan = clean_input($_POST['pesan']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email tidak valid']);
        exit;
    }

    // Here you can:
    // 1. Send email to admin
    // 2. Store in database
    // 3. Send auto-reply

    // Store contact message in database
    $query = "INSERT INTO contact_messages (nama, email, subject, pesan, created_at) 
              VALUES ('$nama', '$email', '$subject', '$pesan', NOW())";
    
    if (mysqli_query($conn, $query)) {
        // Optional: Send email notification to admin
        $admin_email = "admin@example.com"; // Change this to your email
        $email_subject = "Pesan Baru dari Portfolio: " . $subject;
        $email_body = "Nama: $nama\nEmail: $email\nSubject: $subject\n\nPesan:\n$pesan";
        $headers = "From: noreply@portfolio.com\r\nReply-To: $email";
        
        // Uncomment below to enable email sending
        // @mail($admin_email, $email_subject, $email_body, $headers);
        
        echo json_encode(['success' => true, 'message' => '✅ Pesan berhasil dikirim! Kami akan segera menghubungi Anda.']);
    } else {
        echo json_encode(['success' => false, 'message' => '❌ Gagal mengirim pesan. Silakan coba lagi.']);
    }
}
?>