<?php
require_once '../php/config_env.php'; // Use environment switcher

if (!is_logged_in()) {
    header('Location: ../login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - 3D Portfolio</title>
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
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 2rem;
            text-align: center;
        }
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .menu-item {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-decoration: none;
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .menu-item h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            display: block;
            margin: 2rem auto 0;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card h4 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .stat-card p {
            color: #666;
        }
        .profile-preview {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .profile-preview h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .profile-info {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .profile-avatar {
            flex-shrink: 0;
        }
        .profile-avatar img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .profile-details {
            flex: 1;
        }
        .profile-details h3 {
            color: #333;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        .profile-details p {
            color: #666;
            line-height: 1.6;
            font-size: 1rem;
        }
        .system-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .system-info p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }
        .system-info strong {
            color: #667eea;
        }
        @media (max-width: 768px) {
            .profile-info {
                flex-direction: column;
                text-align: center;
            }
            .system-info {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>🎛️ Admin Dashboard</h1>
        <p style="text-align: center; color: #666; margin-bottom: 2rem;">
            Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></strong>!
        </p>

        <div class="stats">
            <?php
            // Get dashboard statistics
            if (USING_SUPABASE) {
                // Supabase
                $projectResult = supabase_query('project', ['status' => 'eq.active']);
                $project_count = $projectResult['success'] ? count($projectResult['data']) : 0;
                
                $profileResult = supabase_query('profile', ['limit' => 1]);
                $profile_count = $profileResult['success'] && !empty($profileResult['data']) ? 1 : 0;
                
                $msgResult = supabase_query('contact_messages', ['status' => 'eq.unread']);
                $msg_count = $msgResult['success'] ? count($msgResult['data']) : 0;
                
                $profile = $profileResult['success'] && !empty($profileResult['data']) ? $profileResult['data'][0] : null;
            } else {
                // MySQL fallback
                $project_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM project WHERE status='active'"))['total'];
                $profile_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM profile"))['total'];
                $msg_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages WHERE status='unread'"))['total'];
                $profile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profile LIMIT 1"));
            }
            ?>
            <div class="stat-card">
                <h4><?php echo $project_count; ?></h4>
                <p>Active Projects</p>
            </div>
            <div class="stat-card">
                <h4><?php echo $profile_count; ?></h4>
                <p>Profile Data</p>
            </div>
            <div class="stat-card">
                <h4><?php echo $msg_count; ?></h4>
                <p>Unread Messages</p>
            </div>
            <div class="stat-card">
                <h4><?php echo date('d M Y'); ?></h4>
                <p>Today's Date</p>
            </div>
        </div>

        <!-- Profile Preview Section -->
        <?php if ($profile): ?>
        <div class="profile-preview">
            <h2>📋 Profile Overview</h2>
            <div class="profile-info">
                <div class="profile-avatar">
                    <?php 
                    $profileImage = USING_SUPABASE 
                        ? (SUPABASE_URL . '/storage/v1/object/public/' . STORAGE_BUCKET . '/' . $profile['foto'])
                        : '../assets/images/' . $profile['foto'];
                    ?>
                    <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile">
                </div>
                <div class="profile-details">
                    <h3><?php echo htmlspecialchars($profile['nama']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($profile['deskripsi'], 0, 150)); ?><?php echo strlen($profile['deskripsi']) > 150 ? '...' : ''; ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="menu">
            <a href="edit_profile.php" class="menu-item">
                <h3>👤 Edit Profile</h3>
                <p>Update biodata dan foto profil</p>
            </a>
            <a href="manage_projects.php" class="menu-item">
                <h3>📁 Manage Projects</h3>
                <p>Tambah, edit, hapus projects</p>
                <?php if ($project_count > 0): ?>
                <span style="position: absolute; top: 1rem; right: 1rem; background: #667eea; color: white; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem;"><?php echo $project_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="view_messages.php" class="menu-item" style="background: linear-gradient(135deg, #f093fb, #f5576c); position: relative;">
                <h3>📧 Contact Messages</h3>
                <p>Lihat pesan dari contact form</p>
                <?php if ($msg_count > 0): ?>
                <span style="position: absolute; top: 1rem; right: 1rem; background: #e74c3c; color: white; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.9rem;"><?php echo $msg_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="../index.html" class="menu-item" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                <h3>🌐 View Website</h3>
                <p>Lihat website live</p>
            </a>
        </div>

        <div class="system-info">
            <p><strong>Backend:</strong> <?php echo BACKEND_TYPE; ?></p>
            <p><strong>Environment:</strong> <?php echo APP_ENV; ?></p>
        </div>

        <button class="logout-btn" onclick="logout()">🚪 Logout</button>
        
        <!-- Live Clock -->
        <div style="text-align: center; margin-top: 1rem; color: #999; font-size: 0.9rem;">
            <span id="liveClock"></span>
        </div>
        
        <!-- Keyboard Shortcuts Hint -->
        <div style="text-align: center; margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 10px;">
            <small style="color: #666;">
                💡 <strong>Keyboard Shortcuts:</strong> 
                Alt+D (Dashboard) | Alt+P (Profile) | Alt+J (Projects) | Alt+M (Messages) | Alt+L (Logout)
            </small>
        </div>
    </div>

    <script src="dashboard.js"></script>
    <script>
        function logout() {
            const logoutUrl = <?php echo USING_SUPABASE ? "'../php/logout_supabase.php'" : "'../php/logout.php'"; ?>;
            
            fetch(logoutUrl)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '../login.html';
                    } else {
                        alert('Logout failed. Redirecting anyway...');
                        window.location.href = '../login.html';
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    window.location.href = '../login.html';
                });
        }

        // Auto-refresh stats every 30 seconds
        setTimeout(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>