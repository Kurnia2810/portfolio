<?php
require_once '../php/config_env.php'; // Use environment switcher

if (!is_logged_in()) {
    header('Location: ../login.html');
    exit;
}

// Fetch all projects
if (USING_SUPABASE) {
    $result = supabase_query('project', ['order' => 'created_at.desc']);
    $projects = $result['success'] ? $result['data'] : [];
} else {
    $query = "SELECT * FROM project ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    $projects = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin Dashboard</title>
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
            max-width: 1400px;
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
            flex-wrap: wrap;
            gap: 1rem;
        }
        h1 {
            color: #667eea;
            font-size: 2rem;
        }
        .header-actions {
            display: flex;
            gap: 1rem;
        }
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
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
        .btn-success {
            background: #28a745;
            color: white;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .btn-danger:hover {
            background: #c82333;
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
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .project-card {
            background: #f8f9fa;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 2px solid #e0e0e0;
        }
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .project-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .project-content {
            padding: 1.5rem;
        }
        .project-title {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        .project-description {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .project-link {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 1rem;
            word-break: break-all;
        }
        .project-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.7);
            animation: fadeIn 0.3s;
        }
        .modal.active {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            background-color: #fefefe;
            padding: 2rem;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .modal-header h2 {
            color: #667eea;
        }
        .close {
            font-size: 2rem;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
            transition: color 0.3s;
        }
        .close:hover {
            color: #000;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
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
        .image-preview {
            margin-top: 1rem;
            text-align: center;
        }
        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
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
            }
            .projects-grid {
                grid-template-columns: 1fr;
            }
            .modal-content {
                padding: 1.5rem;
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
            <h1>📁 Manage Projects</h1>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="openAddModal()">➕ Tambah Project</button>
                <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
            </div>
        </div>

        <div id="alertBox" class="alert"></div>

        <?php if (count($projects) > 0): ?>
            <div class="projects-grid" id="projectsGrid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <?php 
                        $projectImage = USING_SUPABASE 
                            ? (SUPABASE_URL . '/storage/v1/object/public/' . STORAGE_BUCKET . '/' . $project['gambar'])
                            : '../assets/images/' . $project['gambar'];
                        ?>
                        <img src="<?php echo htmlspecialchars($projectImage); ?>" 
                             alt="<?php echo htmlspecialchars($project['judul']); ?>" 
                             class="project-image"
                             onerror="this.src='../assets/images/default-project.jpg'">
                        <div class="project-content">
                            <h3 class="project-title"><?php echo htmlspecialchars($project['judul']); ?></h3>
                            <p class="project-description"><?php echo htmlspecialchars($project['deskripsi']); ?></p>
                            <a href="<?php echo htmlspecialchars($project['link']); ?>" 
                               target="_blank" 
                               class="project-link">🔗 <?php echo htmlspecialchars($project['link']); ?></a>
                            <div class="project-actions">
                                <button class="btn btn-warning" onclick='editProject(<?php echo json_encode($project); ?>)'>
                                    ✏️ Edit
                                </button>
                                <button class="btn btn-danger" onclick="deleteProject('<?php echo $project['id']; ?>', '<?php echo htmlspecialchars(addslashes($project['judul'])); ?>')">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h2>Belum Ada Project</h2>
                <p>Klik tombol "Tambah Project" untuk menambahkan project pertama Anda.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add/Edit Modal -->
    <div id="projectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Project Baru</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="projectForm" enctype="multipart/form-data">
                <input type="hidden" id="projectId" name="id">
                <input type="hidden" id="action" name="action" value="create">

                <div class="form-group">
                    <label for="judul">Judul Project *</label>
                    <input type="text" id="judul" name="judul" required placeholder="Contoh: Website Portfolio Modern">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi *</label>
                    <textarea id="deskripsi" name="deskripsi" required placeholder="Jelaskan tentang project ini..."></textarea>
                </div>

                <div class="form-group">
                    <label for="link">Link Project *</label>
                    <input type="url" id="link" name="link" required placeholder="https://example.com">
                </div>

                <div class="form-group">
                    <label for="gambar">Gambar Project</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(this)">
                        <label for="gambar" class="file-input-label">
                            📷 Klik untuk pilih gambar<br>
                            <small>Format: JPG, PNG, GIF (Maks 2MB)</small>
                        </label>
                    </div>
                    <div class="image-preview" id="imagePreview"></div>
                </div>

                <div class="btn-group" style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">💾 Simpan</button>
                    <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="closeModal()">❌ Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('projectModal');
        const form = document.getElementById('projectForm');
        const alertBox = document.getElementById('alertBox');
        const loadingOverlay = document.getElementById('loadingOverlay');

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Project Baru';
            document.getElementById('action').value = 'create';
            document.getElementById('projectId').value = '';
            form.reset();
            document.getElementById('imagePreview').innerHTML = '';
            modal.classList.add('active');
        }

        function editProject(project) {
            document.getElementById('modalTitle').textContent = 'Edit Project';
            document.getElementById('action').value = 'update';
            document.getElementById('projectId').value = project.id;
            document.getElementById('judul').value = project.judul;
            document.getElementById('deskripsi').value = project.deskripsi;
            document.getElementById('link').value = project.link;
            
            // Show current image
            document.getElementById('imagePreview').innerHTML = 
                `<img src="../assets/images/${project.gambar}" alt="Current Image">
                 <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">Gambar saat ini (akan diganti jika upload baru)</p>`;
            
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
            form.reset();
            document.getElementById('imagePreview').innerHTML = '';
        }

        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Check file size
                if (file.size > 2 * 1024 * 1024) {
                    showAlert('Ukuran file terlalu besar! Maksimal 2MB', 'error');
                    input.value = '';
                    preview.innerHTML = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        }

        function showAlert(message, type) {
            alertBox.textContent = message;
            alertBox.className = `alert alert-${type} show`;
            
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 5000);

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Handle form submission
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            loadingOverlay.classList.add('active');

            try {
                const response = await fetch('../php/project_crud_supabase.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                loadingOverlay.classList.remove('active');

                if (data.success) {
                    showAlert('✅ ' + data.message, 'success');
                    closeModal();
                    
                    // Reload page after 1 second
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('❌ ' + data.message, 'error');
                }
            } catch (error) {
                loadingOverlay.classList.remove('active');
                showAlert('❌ Terjadi kesalahan: ' + error.message, 'error');
            }
        });

        async function deleteProject(id, judul) {
            if (!confirm(`Apakah Anda yakin ingin menghapus project "${judul}"?\n\nProject yang dihapus tidak bisa dikembalikan!`)) {
                return;
            }

            loadingOverlay.classList.add('active');

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            try {
                const response = await fetch('../php/project_crud_supabase.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                loadingOverlay.classList.remove('active');

                if (data.success) {
                    showAlert('✅ ' + data.message, 'success');
                    
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('❌ ' + data.message, 'error');
                }
            } catch (error) {
                loadingOverlay.classList.remove('active');
                showAlert('❌ Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    </script>
</body>
</html>
