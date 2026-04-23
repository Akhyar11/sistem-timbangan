<?php
// Sesuaikan path dengan struktur folder Anda
require_once '../../koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['penimbang_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing penimbang_id']);
    exit;
}

$penimbang_id = $input['penimbang_id'];

try {
    // Delete all conversations for this penimbang using PDO
    $stmt = $pdo->prepare("DELETE FROM conversation WHERE penimbang_id = ?");
    $result = $stmt->execute([$penimbang_id]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Conversations cleared successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to clear conversations']);
    }
} catch (PDOException $e) {
    error_log('Clear conversation error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error occurred']);
}
?>