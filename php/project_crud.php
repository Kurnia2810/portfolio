<?php
require_once 'config.php';
header('Content-Type: application/json');

// GET All Projects
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT * FROM project ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    
    $projects = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $projects]);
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

    // Handle file upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'project_' . time() . '.' . $ext;
            $upload_path = '../assets/images/' . $newname;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                $gambar = $newname;
            }
        }
    }

    $query = "INSERT INTO project (judul, deskripsi, gambar, link) VALUES ('$judul', '$deskripsi', '$gambar', '$link')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Project berhasil ditambahkan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan project']);
    }
}

// UPDATE Project (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = (int)$_POST['id'];
    $judul = clean_input($_POST['judul']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $link = clean_input($_POST['link']);
    
    // Get current image
    $current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM project WHERE id=$id"));
    $gambar = $current['gambar'];

    // Handle new file upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'project_' . time() . '.' . $ext;
            $upload_path = '../assets/images/' . $newname;
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                $gambar = $newname;
                // Delete old image
                if ($current['gambar'] !== 'default-project.jpg') {
                    @unlink('../assets/images/' . $current['gambar']);
                }
            }
        }
    }

    $query = "UPDATE project SET judul='$judul', deskripsi='$deskripsi', gambar='$gambar', link='$link' WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Project berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update project']);
    }
}

// DELETE Project (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = (int)$_POST['id'];
    
    // Get image to delete
    $result = mysqli_query($conn, "SELECT gambar FROM project WHERE id=$id");
    $project = mysqli_fetch_assoc($result);
    
    $query = "DELETE FROM project WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        // Delete image file
        if ($project['gambar'] !== 'default-project.jpg') {
            @unlink('../assets/images/' . $project['gambar']);
        }
        echo json_encode(['success' => true, 'message' => 'Project berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus project']);
    }
}
?>