<?php
require_once '../php/config_env.php'; // Use environment switcher

if (!is_logged_in()) {
    header('Location: ../login.html');
    exit;
}

// Fetch all contact messages
if (USING_SUPABASE) {
    $result = supabase_query('contact_messages', ['order' => 'created_at.desc']);
    $messages = $result['success'] ? $result['data'] : [];
    
    // Count unread messages
    $unread_result = supabase_query('contact_messages', ['status' => 'eq.unread']);
    $unread_count = $unread_result['success'] ? count($unread_result['data']) : 0;
} else {
    $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    $messages = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $messages[] = $row;
    }
    
    // Count unread messages
    $unread_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM contact_messages WHERE status='unread'"))['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin Dashboard</title>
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
        .badge {
            background: #e74c3c;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-left: 0.5rem;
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
        }
        .messages-list {
            display: grid;
            gap: 1.5rem;
        }
        .message-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            border-left: 4px solid #667eea;
            transition: all 0.3s;
        }
        .message-card.unread {
            background: #e7f1ff;
            border-left-color: #e74c3c;
        }
        .message-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateX(5px);
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .message-info h3 {
            color: #333;
            font-size: 1.2rem;
            margin-bottom: 0.3rem;
        }
        .message-meta {
            color: #666;
            font-size: 0.9rem;
        }
        .message-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-unread {
            background: #ffe7e7;
            color: #e74c3c;
        }
        .status-read {
            background: #d4edda;
            color: #28a745;
        }
        .message-subject {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .message-body {
            color: #555;
            line-height: 1.6;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 10px;
        }
        .message-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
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
        .alert.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            h1 {
                font-size: 1.5rem;
            }
            .message-header {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>📧 Contact Messages 
                    <?php if ($unread_count > 0): ?>
                        <span class="badge"><?php echo $unread_count; ?> Unread</span>
                    <?php endif; ?>
                </h1>
            </div>
            <a href="dashboard.php" class="back-btn">← Dashboard</a>
        </div>

        <div id="alertBox" class="alert alert-success"></div>

        <?php if (count($messages) > 0): ?>
            <div class="messages-list">
                <?php foreach ($messages as $msg): ?>
                    <div class="message-card <?php echo $msg['status'] === 'unread' ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <div class="message-info">
                                <h3><?php echo htmlspecialchars($msg['nama']); ?></h3>
                                <div class="message-meta">
                                    📧 <?php echo htmlspecialchars($msg['email']); ?> | 
                                    🕐 <?php echo date('d M Y, H:i', strtotime($msg['created_at'])); ?>
                                </div>
                            </div>
                            <span class="message-status status-<?php echo $msg['status']; ?>">
                                <?php echo $msg['status'] === 'unread' ? '🔴 Unread' : '✅ Read'; ?>
                            </span>
                        </div>
                        
                        <div class="message-subject">
                            📌 Subject: <?php echo htmlspecialchars($msg['subject']); ?>
                        </div>
                        
                        <div class="message-body">
                            <?php echo nl2br(htmlspecialchars($msg['pesan'])); ?>
                        </div>
                        
                        <div class="message-actions">
                            <?php if ($msg['status'] === 'unread'): ?>
                                <button class="btn btn-success" onclick="markAsRead('<?php echo $msg['id']; ?>')">
                                    ✓ Mark as Read
                                </button>
                            <?php endif; ?>
                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" 
                               class="btn btn-primary">
                                📧 Reply via Email
                            </a>
                            <button class="btn btn-danger" onclick="deleteMessage('<?php echo $msg['id']; ?>', '<?php echo htmlspecialchars(addslashes($msg['nama'])); ?>')">
                                🗑️ Delete
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h2>No Messages Yet</h2>
                <p>Pesan dari contact form akan muncul di sini.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showAlert(message) {
            const alertBox = document.getElementById('alertBox');
            alertBox.textContent = message;
            alertBox.classList.add('show');
            
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 3000);
        }

        async function markAsRead(id) {
            if (!confirm('Mark this message as read?')) return;

            const formData = new FormData();
            formData.append('action', 'mark_read');
            formData.append('id', id);

            try {
                const response = await fetch('../php/contact_crud_supabase.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('✅ Message marked as read!');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('❌ ' + data.message);
                }
            } catch (error) {
                alert('❌ Error: ' + error.message);
            }
        }

        async function deleteMessage(id, nama) {
            if (!confirm(`Delete message from "${nama}"?\n\nThis action cannot be undone!`)) return;

            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            try {
                const response = await fetch('../php/contact_crud_supabase.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('✅ Message deleted!');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('❌ ' + data.message);
                }
            } catch (error) {
                alert('❌ Error: ' + error.message);
            }
        }
    </script>
</body>
</html>
