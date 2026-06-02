<?php
// ============================================================
//  EcoPlan — Reusable Functions
//  Place this file at: ECOPLAN/db/functions.php
// ============================================================

// ---- AUTH FUNCTIONS ----------------------------------------

function loginUser($conn, $email, $password) {
    $stmt = $conn->prepare("SELECT id, full_name, email, password, role, status FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'inactive') {
            return ['success' => false, 'message' => 'Your account is inactive. Please contact admin.'];
        }
        return ['success' => true, 'user' => $user];
    }
    return ['success' => false, 'message' => 'Invalid email or password.'];
}

function registerUser($conn, $full_name, $email, $password) {
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email is already registered.'];
    }
    $stmt->close();

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param('sss', $full_name, $email, $hashed);
    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'user_id' => $new_id];
    }
    $stmt->close();
    return ['success' => false, 'message' => 'Registration failed. Please try again.'];
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: Login.php');
        exit;
    }
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: Login.php');
        exit;
    }
}

// ---- DASHBOARD FUNCTIONS -----------------------------------

function getDashboardSummary($conn) {
    $result = $conn->query("SELECT * FROM view_dashboard_summary");
    return $result->fetch_assoc();
}

function getRecentParticipants($conn, $limit = 5) {
    $stmt = $conn->prepare("
        SELECT p.id, u.full_name, e.title AS event_title,
               b.barangay_name, p.attendance, p.joined_at
        FROM participants p
        JOIN users u     ON p.user_id   = u.id
        JOIN events e    ON p.event_id  = e.id
        JOIN barangays b ON e.barangay_id = b.id
        ORDER BY p.joined_at DESC
        LIMIT ?
    ");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getUpcomingEventsSidebar($conn, $limit = 4) {
    $stmt = $conn->prepare("
        SELECT e.id, e.title, e.event_date, b.barangay_name,
               ec.color_hex, e.current_volunteers
        FROM events e
        JOIN barangays b        ON e.barangay_id  = b.id
        JOIN event_categories ec ON e.category_id = ec.id
        WHERE e.status = 'upcoming' AND e.event_date >= CURDATE()
        ORDER BY e.event_date ASC
        LIMIT ?
    ");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// ---- EVENT FUNCTIONS ---------------------------------------

function getAllEvents($conn, $status = null) {
    if ($status) {
        $stmt = $conn->prepare("SELECT * FROM view_events_full WHERE status = ? ORDER BY event_date ASC");
        $stmt->bind_param('s', $status);
    } else {
        $stmt = $conn->prepare("SELECT * FROM view_events_full ORDER BY event_date DESC");
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getUpcomingEvents($conn, $limit = null) {
    if ($limit) {
        $stmt = $conn->prepare("SELECT * FROM view_upcoming_events LIMIT ?");
        $stmt->bind_param('i', $limit);
    } else {
        $stmt = $conn->prepare("SELECT * FROM view_upcoming_events");
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getEventById($conn, $event_id) {
    $stmt = $conn->prepare("SELECT * FROM view_events_full WHERE id = ?");
    $stmt->bind_param('i', $event_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function createEvent($conn, $data, $admin_id) {
    $stmt = $conn->prepare("
        INSERT INTO events
          (title, category_id, description, barangay_id, purok,
           full_address, event_date, event_time, max_volunteers, image_path, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        'sisissssisi',
        $data['title'], $data['category_id'], $data['description'],
        $data['barangay_id'], $data['purok'], $data['full_address'],
        $data['event_date'], $data['event_time'], $data['max_volunteers'],
        $data['image_path'], $admin_id
    );
    if ($stmt->execute()) {
        $id = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'event_id' => $id];
    }
    $stmt->close();
    return ['success' => false, 'message' => 'Failed to create event.'];
}

function updateEventStatus($conn, $event_id, $status, $admin_id) {
    $result = '';
    $stmt = $conn->prepare("CALL sp_update_event_status(?, ?, ?, @result)");
    $stmt->bind_param('isi', $event_id, $status, $admin_id);
    $stmt->execute();
    $stmt->close();
    $row = $conn->query("SELECT @result AS result")->fetch_assoc();
    return $row['result'];
}

function deleteEvent($conn, $event_id) {
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param('i', $event_id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// ---- PARTICIPANT FUNCTIONS ---------------------------------

function getEventParticipants($conn, $event_id) {
    $stmt = $conn->prepare("CALL sp_get_event_participants(?)");
    $stmt->bind_param('i', $event_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function joinEvent($conn, $user_id, $event_id) {
    $stmt = $conn->prepare("CALL sp_join_event(?, ?, @result)");
    $stmt->bind_param('ii', $user_id, $event_id);
    $stmt->execute();
    $stmt->close();
    $row = $conn->query("SELECT @result AS result")->fetch_assoc();
    return $row['result'];
}

function markAttendance($conn, $participant_id, $attendance, $admin_id, $notes = '') {
    $stmt = $conn->prepare("CALL sp_mark_attendance(?, ?, ?, ?, @result)");
    $stmt->bind_param('isis', $participant_id, $attendance, $admin_id, $notes);
    $stmt->execute();
    $stmt->close();
    $row = $conn->query("SELECT @result AS result")->fetch_assoc();
    return $row['result'];
}

function getUserEvents($conn, $user_id) {
    $stmt = $conn->prepare("
        SELECT p.id AS participant_id, e.id AS event_id, e.title,
               ec.name AS category_name, ec.color_hex,
               b.barangay_name, e.purok, e.event_date, e.event_time,
               e.image_path, e.status AS event_status, p.attendance,
               p.joined_at, p.confirmed
        FROM participants p
        JOIN events e           ON p.event_id    = e.id
        JOIN event_categories ec ON e.category_id = ec.id
        JOIN barangays b        ON e.barangay_id  = b.id
        WHERE p.user_id = ?
        ORDER BY e.event_date DESC
    ");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function hasUserJoined($conn, $user_id, $event_id) {
    $stmt = $conn->prepare("SELECT id FROM participants WHERE user_id = ? AND event_id = ?");
    $stmt->bind_param('ii', $user_id, $event_id);
    $stmt->execute();
    $stmt->store_result();
    $count = $stmt->num_rows;
    $stmt->close();
    return $count > 0;
}

// ---- BARANGAY FUNCTIONS ------------------------------------

function getAllBarangays($conn) {
    $result = $conn->query("SELECT * FROM barangays ORDER BY municipality, barangay_name");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllCategories($conn) {
    $result = $conn->query("SELECT * FROM event_categories ORDER BY id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ---- NOTIFICATION FUNCTIONS --------------------------------

function getUnreadNotifications($conn, $user_id) {
    $stmt = $conn->prepare("
        SELECT * FROM notifications
        WHERE user_id = ? AND is_read = 0
        ORDER BY created_at DESC LIMIT 10
    ");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function markNotificationsRead($conn, $user_id) {
    $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->close();
}

function countUnreadNotifications($conn, $user_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['cnt'];
}

// ---- UTILITY FUNCTIONS -------------------------------------

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

function formatTime($time) {
    return date('g:i A', strtotime($time));
}

function formatDateTime($date, $time) {
    return formatDate($date) . ' at ' . formatTime($time);
}

function getStatusBadgeClass($status) {
    $map = [
        'upcoming'  => 'b-blue',
        'ongoing'   => 'b-green',
        'completed' => 'b-green',
        'cancelled' => 'b-red',
        'pending'   => 'b-amber',
    ];
    return $map[$status] ?? 'b-amber';
}

function getAttendanceBadgeClass($attendance) {
    $map = [
        'completed'  => 'b-green',
        'incomplete' => 'b-red',
        'pending'    => 'b-amber',
    ];
    return $map[$attendance] ?? 'b-amber';
}

function logActivity($conn, $user_id, $action, $table, $record_id, $details) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $stmt = $conn->prepare("
        INSERT INTO activity_logs (user_id, action, table_affected, record_id, details, ip_address)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param('ississ', $user_id, $action, $table, $record_id, $details, $ip);
    $stmt->execute();
    $stmt->close();
}
?>