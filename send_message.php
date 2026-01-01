<?php
// Set JSON header first
header('Content-Type: application/json; charset=utf-8');

include 'config.php';
$query = new Database();

try {
    // Check POST method - accept both $_SERVER and direct check
    $isPost = ($_SERVER['REQUEST_METHOD'] === 'POST') || (!empty($_POST));
    
    if (!$isPost) {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method: ' . $_SERVER['REQUEST_METHOD']]);
        exit;
    }
    
    // Check if all required fields exist
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['subject']) || empty($_POST['message'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }
    
    $name = $query->validate($_POST['name']);
    $email = $query->validate($_POST['email']);
    $subject = $query->validate($_POST['subject']);
    $message = $query->validate($_POST['message']);
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }

    $sql = "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
    $params = [$name, $email, $subject, $message];
    $result = $query->eQuery($sql, $params);

    if ($result) {
        http_response_code(200);
        echo json_encode(['status' => 'success', 'message' => 'Message sent successfully!']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to save message to database.']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
exit;
