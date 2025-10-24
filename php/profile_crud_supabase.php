<?php
require_once 'config_supabase.php';
header('Content-Type: application/json');

// GET Profile
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $response = supabase_query('profile', [
            'order' => 'created_at.desc',
            'limit' => 1
        ]);
        
        if ($response['success'] && !empty($response['data'])) {
            echo json_encode([
                'success' => true,
                'data' => $response['data'][0]
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Profile not found'
            ]);
        }
    } catch (Exception $e) {
        log_error('Get profile error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error fetching profile']);
    }
    exit;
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

    // Validate input
    if (empty($nama) || empty($deskripsi)) {
        echo json_encode(['success' => false, 'message' => 'Nama dan deskripsi harus diisi']);
        exit;
    }

    try {
        // Handle file upload to Supabase Storage
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
            $file = $_FILES['foto'];
            
            // Validate file
            if (!is_valid_image($file)) {
                echo json_encode(['success' => false, 'message' => 'Format file tidak valid. Gunakan JPG, PNG, atau GIF']);
                exit;
            }
            
            if (!is_valid_file_size($file, 2097152)) { // 2MB
                echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 2MB']);
                exit;
            }
            
            // Generate unique filename
            $newFilename = 'profile_' . generate_unique_filename($file['name']);
            
            // Upload to Supabase Storage
            $uploadResult = supabase_upload_file(
                STORAGE_BUCKET,
                $newFilename,
                $file['tmp_name'],
                $file['type']
            );
            
            if ($uploadResult['success']) {
                $foto = $newFilename;
                
                // Get current profile to delete old image
                $currentProfile = supabase_query('profile', ['limit' => 1]);
                if ($currentProfile['success'] && !empty($currentProfile['data'])) {
                    $oldFoto = $currentProfile['data'][0]['foto'];
                    if ($oldFoto !== 'default-profile.jpg') {
                        supabase_delete_file(STORAGE_BUCKET, $oldFoto);
                    }
                }
            } else {
                log_error('File upload failed: ' . json_encode($uploadResult['error']));
            }
        }

        // Get first profile ID (assuming single profile)
        $profileQuery = supabase_query('profile', ['limit' => 1]);
        
        if (!$profileQuery['success'] || empty($profileQuery['data'])) {
            echo json_encode(['success' => false, 'message' => 'Profile not found']);
            exit;
        }
        
        $profileId = $profileQuery['data'][0]['id'];
        
        // Update profile
        $updateData = [
            'nama' => $nama,
            'deskripsi' => $deskripsi,
            'foto' => $foto
        ];
        
        $result = supabase_update('profile', $profileId, $updateData);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Profile berhasil diupdate',
                'data' => $result['data'][0] ?? $updateData
            ]);
        } else {
            echo json_encode(handle_api_error($result));
        }
        
    } catch (Exception $e) {
        log_error('Update profile error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal update profile']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
