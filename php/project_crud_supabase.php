<?php
require_once 'config_supabase.php';
header('Content-Type: application/json');

// GET All Projects
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Default: only return active projects for public listing
        $filters = ['order' => 'created_at.desc', 'limit' => 100];

        // If caller explicitly requests all projects (including archived) via ?all=1
        // or passes a specific status, honor that.
        if (isset($_GET['all']) && $_GET['all'] === '1') {
            unset($filters['status']);
        } elseif (isset($_GET['status'])) {
            $filters['status'] = 'eq.' . clean_input($_GET['status']);
        } else {
            // default to active only
            $filters['status'] = 'eq.active';
        }

        $response = supabase_query('project', $filters);

        // Set headers to prevent aggressive caching in browsers/proxies
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        if ($response['success']) {
            echo json_encode([
                'success' => true,
                'data' => $response['data']
            ]);
        } else {
            echo json_encode(handle_api_error($response));
        }
    } catch (Exception $e) {
        log_error('Get projects error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error fetching projects']);
    }
    exit;
}

// CREATE Project (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $link = clean_input($_POST['link']);
    $gambar = 'default-project.jpg';

    // Validate input
    if (empty($judul) || empty($deskripsi) || empty($link)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit;
    }

    try {
        // Handle file upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $file = $_FILES['gambar'];
            
            if (!is_valid_image($file)) {
                echo json_encode(['success' => false, 'message' => 'Format file tidak valid']);
                exit;
            }
            
            if (!is_valid_file_size($file, 2097152)) {
                echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar']);
                exit;
            }
            
            $newFilename = 'project_' . generate_unique_filename($file['name']);
            
            $uploadResult = supabase_upload_file(
                STORAGE_BUCKET,
                $newFilename,
                $file['tmp_name'],
                $file['type']
            );
            
            if ($uploadResult['success']) {
                $gambar = $newFilename;
            }
        }

        // Insert project
        $projectData = [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'gambar' => $gambar,
            'link' => $link,
            'status' => 'active'
        ];
        
        $result = supabase_insert('project', $projectData);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Project berhasil ditambahkan',
                'data' => $result['data'][0] ?? null
            ]);
        } else {
            echo json_encode(handle_api_error($result));
        }
        
    } catch (Exception $e) {
        log_error('Create project error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan project']);
    }
    exit;
}

// UPDATE Project (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = clean_input($_POST['id']);
    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $link = clean_input($_POST['link']);
    
    // Validate UUID
    if (!is_valid_uuid($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
        exit;
    }
    
    // Validate input
    if (empty($judul) || empty($deskripsi) || empty($link)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit;
    }

    try {
        // Get current project
        $currentProject = supabase_query('project', ['id' => 'eq.' . $id, 'limit' => 1]);
        
        if (!$currentProject['success'] || empty($currentProject['data'])) {
            echo json_encode(['success' => false, 'message' => 'Project not found']);
            exit;
        }
        
        $gambar = $currentProject['data'][0]['gambar'];

        // Handle new file upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $file = $_FILES['gambar'];
            
            if (!is_valid_image($file)) {
                echo json_encode(['success' => false, 'message' => 'Format file tidak valid']);
                exit;
            }
            
            if (!is_valid_file_size($file, 2097152)) {
                echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar']);
                exit;
            }
            
            $newFilename = 'project_' . generate_unique_filename($file['name']);
            
            $uploadResult = supabase_upload_file(
                STORAGE_BUCKET,
                $newFilename,
                $file['tmp_name'],
                $file['type']
            );
            
            if ($uploadResult['success']) {
                // Delete old image
                if ($gambar !== 'default-project.jpg') {
                    supabase_delete_file(STORAGE_BUCKET, $gambar);
                }
                $gambar = $newFilename;
            }
        }

        // Update project
        $updateData = [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'gambar' => $gambar,
            'link' => $link
        ];
        
        $result = supabase_update('project', $id, $updateData);
        
        if ($result['success']) {
            echo json_encode([
                'success' => true,
                'message' => 'Project berhasil diupdate',
                'data' => $result['data'][0] ?? null
            ]);
        } else {
            echo json_encode(handle_api_error($result));
        }
        
    } catch (Exception $e) {
        log_error('Update project error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal update project']);
    }
    exit;
}

// DELETE Project (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = clean_input($_POST['id']);
    
    // Validate UUID
    if (!is_valid_uuid($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid project ID']);
        exit;
    }

    try {
        // Get project to delete image
        $project = supabase_query('project', ['id' => 'eq.' . $id, 'limit' => 1]);
        
        if ($project['success'] && !empty($project['data'])) {
            $gambar = $project['data'][0]['gambar'];
            
            // Delete project
            $result = supabase_delete('project', $id);
            
            if ($result['success']) {
                // Delete image file
                if ($gambar !== 'default-project.jpg') {
                    supabase_delete_file(STORAGE_BUCKET, $gambar);
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Project berhasil dihapus'
                ]);
            } else {
                echo json_encode(handle_api_error($result));
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Project not found']);
        }
        
    } catch (Exception $e) {
        log_error('Delete project error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus project']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
