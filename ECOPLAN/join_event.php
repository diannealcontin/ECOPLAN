<?php
session_start();
require_once 'connection.php';
require_once 'functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$event_id = (int)($_POST['event_id'] ?? 0);
$user_id  = $_SESSION['user_id'];

if (!$event_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid event.']);
    exit;
}

// Use stored procedure sp_join_event
$result = joinEvent($conn, $user_id, $event_id);

if (str_starts_with($result, 'SUCCESS')) {
    logActivity($conn, $user_id, 'joined_event', 'participants', $event_id,
                'User joined event ID: ' . $event_id);
    echo json_encode(['success' => true,
                      'message' => str_replace('SUCCESS: ', '', $result)]);
} else {
    echo json_encode(['success' => false,
                      'message' => str_replace('ERROR: ', '', $result)]);
}
?>