<?php
require_once 'config.php';
header('Content-Type: application/json');

// GET Profile
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT * FROM profile ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Profile not found']);
    }
}

// UPDATE Profile (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    if (!is_logged_in()) {
echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $nama = clean_input($_POST['nama']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $foto = $_POST['foto'] ?? 'default-profile.jpg';

    // Handle file upload if exists
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'profile_' . time() . '.' . $ext;
            $upload_path = '../assets/images/' . $newname;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $foto = $newname;
            }
        }
    }

    $query = "UPDATE profile SET nama='$nama', deskripsi='$deskripsi', foto='$foto' WHERE id=1";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Profile berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update profile']);
    }
}
?>