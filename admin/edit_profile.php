<?php
require_once '../php/config_env.php'; // Use environment switcher

if (!is_logged_in()) {
    header('Location: ../login.html');
    exit;
}

// Fetch current profile data
if (USING_SUPABASE) {
    $result = supabase_query('profile', ['order' => 'created_at.desc', 'limit' => 1]);
    $profile = $result['success'] && !empty($result['data']) ? $result['data'][0] : null;
} else {
    $query = "SELECT * FROM profile ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $profile = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        h1 {
            color: #667eea;
            font-size: 2rem;
        }
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .profile-preview {
            text-align: center;
            margin-bottom: 2rem;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 15px;
        }
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #667eea;
            margin-bottom: 1rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }
        input[type="text"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }
        .file-input-label {
            display: block;
            padding: 0.8rem;
            background: #f8f9fa;
            border: 2px dashed #667eea;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }
        .file-input-label:hover {
            background: #e7f1ff;
            border-color: #5568d3;
        }
        .file-name {
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: #666;
        }
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: none;
        }
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .loading-overlay.active {
            display: flex;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            h1 {
                font-size: 1.5rem;
            }
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="container">
        <div class="header">
            <h1>👤 Edit Profile</h1>
            <a href="dashboard.php" class="back-btn">← Kembali ke Dashboard</a>
        </div>

        <div id="alertBox" class="alert"></div>

        <div class="profile-preview">
            <?php 
            $profileImage = 'default-profile.jpg';
            if ($profile) {
                if (USING_SUPABASE) {
                    // Supabase Storage URL
                    $profileImage = SUPABASE_URL . '/storage/v1/object/public/' . STORAGE_BUCKET . '/' . $profile['foto'];
                } else {
                    // Local MySQL
                    $profileImage = '../assets/images/' . $profile['foto'];
                }
            }
            ?>
            <img src="<?php echo htmlspecialchars($profileImage); ?>" 
                 alt="Profile" 
                 class="profile-image" 
                 id="profileImagePreview"
                 onerror="this.src='../assets/images/default-profile.jpg'">
            <h2><?php echo htmlspecialchars($profile['nama'] ?? 'Nama Belum Diisi'); ?></h2>
            <p style="color: #666; margin-top: 0.5rem;">
                <?php echo htmlspecialchars(substr($profile['deskripsi'] ?? 'Deskripsi belum diisi', 0, 100)); ?>
                <?php echo (isset($profile['deskripsi']) && strlen($profile['deskripsi']) > 100) ? '...' : ''; ?>
            </p>
        </div>

        <form id="profileForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" 
                       id="nama" 
                       name="nama" 
                       value="<?php echo htmlspecialchars($profile['nama'] ?? ''); ?>" 
                       required 
                       placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi / Bio</label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          required 
                          placeholder="Ceritakan tentang diri Anda..."><?php echo htmlspecialchars($profile['deskripsi'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="foto">Foto Profile</label>
                <div class="file-input-wrapper">
                    <input type="file" 
                           id="foto" 
                           name="foto" 
                           accept="image/*" 
                           onchange="previewImage(this)">
                    <label for="foto" class="file-input-label">
                        📁 Klik untuk pilih gambar baru<br>
                        <small>Format: JPG, PNG, GIF (Maks 2MB)</small>
                    </label>
                </div>
                <div class="file-name" id="fileName"></div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                <button type="reset" class="btn btn-secondary" onclick="resetForm()">🔄 Reset</button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('profileForm');
        const alertBox = document.getElementById('alertBox');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Preview image before upload
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Check file size (2MB max)
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('Ukuran file terlalu besar! Maksimal 2MB', 'error');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImagePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);

                // Show filename
                document.getElementById('fileName').textContent = '✅ ' + file.name;
            }
        }

        // Show alert message
        function showAlert(message, type) {
            alertBox.textContent = message;
            alertBox.className = `alert alert-${type} show`;
            
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 5000);
        }

        // Reset form
        function resetForm() {
            document.getElementById('fileName').textContent = '';
            location.reload();
        }

        // Handle form submission
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            formData.append('action', 'update');

            loadingOverlay.classList.add('active');

            try {
                const response = await fetch('../php/profile_crud_supabase.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                loadingOverlay.classList.remove('active');

                if (data.success) {
                    showAlert('✅ ' + data.message, 'success');
                    
                    // Reload page after 1.5 seconds to show updated data
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('❌ ' + data.message, 'error');
                }
            } catch (error) {
                loadingOverlay.classList.remove('active');
                showAlert('❌ Terjadi kesalahan: ' + error.message, 'error');
            }
        });

        // Auto-hide alerts
        window.addEventListener('load', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success')) {
                showAlert('✅ Profile berhasil diupdate!', 'success');
            }
        });
    </script>
</body>
</html>
