<?php
require_once 'config_supabase.php';
header('Content-Type: application/json');

// Mark message as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_read') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = clean_input($_POST['id']);
    
    if (!is_valid_uuid($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
        exit;
    }
    
    try {
        $result = supabase_update('contact_messages', $id, ['status' => 'read']);
        
        if ($result['success']) {
            echo json_encode(['success' => true, 'message' => 'Message marked as read']);
        } else {
            echo json_encode(handle_api_error($result));
        }
    } catch (Exception $e) {
        log_error('Mark read error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    }
    exit;
}

// Delete message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $id = clean_input($_POST['id']);
    
    if (!is_valid_uuid($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
        exit;
    }
    
    try {
        $result = supabase_delete('contact_messages', $id);
        
        if ($result['success']) {
            echo json_encode(['success' => true, 'message' => 'Message deleted successfully']);
        } else {
            echo json_encode(handle_api_error($result));
        }
    } catch (Exception $e) {
        log_error('Delete message error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Failed to delete message']);
    }
    exit;
}

// Get all messages (Admin only)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    try {
        $response = supabase_query('contact_messages', [
            'order' => 'created_at.desc'
        ]);
        
        if ($response['success']) {
            echo json_encode([
                'success' => true,
                'data' => $response['data']
            ]);
        } else {
            echo json_encode(handle_api_error($response));
        }
    } catch (Exception $e) {
        log_error('Get messages error: ' . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error fetching messages']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
