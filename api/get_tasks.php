<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;
$search = $_GET['search'] ?? '';
$statusFilter = $_GET['status'] ?? 'all';
$sort = $_GET['sort'] ?? 'newest';

try {
    if ($id) {
        // Get single task for editing
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        $task = $stmt->fetch();
        
        if ($task) {
            echo json_encode(['success' => true, 'task' => $task]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Task not found']);
        }
        exit;
    }

    // Build query for listing tasks
    $query = "SELECT * FROM tasks WHERE user_id = :user_id";
    $params = [':user_id' => $user_id];

    if ($search !== '') {
        $query .= " AND (title LIKE :search OR description LIKE :search)";
        $params[':search'] = "%$search%";
    }

    if ($statusFilter !== 'all') {
        if ($statusFilter === 'high') {
            $query .= " AND priority = 'High' AND status != 'completed'";
        } elseif ($statusFilter === 'today') {
            $query .= " AND due_date = CURDATE() AND status != 'completed'";
        } elseif ($statusFilter === 'overdue') {
            $query .= " AND due_date < CURDATE() AND status != 'completed'";
        } else {
            $query .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }
    }

    switch ($sort) {
        case 'oldest': $query .= " ORDER BY created_at ASC"; break;
        case 'alpha': $query .= " ORDER BY title ASC"; break;
        case 'due': $query .= " ORDER BY due_date ASC"; break;
        case 'priority': 
            $query .= " ORDER BY FIELD(priority, 'High', 'Medium', 'Low'), created_at DESC"; 
            break;
        case 'newest':
        default: 
            $query .= " ORDER BY created_at DESC"; break;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $tasks = $stmt->fetchAll();

    // Get stats
    $statsStmt = $pdo->prepare("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending
        FROM tasks WHERE user_id = ?");
    $statsStmt->execute([$user_id]);
    $stats = $statsStmt->fetch();
    
    // Convert null sums to 0
    $stats['total'] = (int)$stats['total'];
    $stats['completed'] = (int)$stats['completed'];
    $stats['pending'] = (int)$stats['pending'];

    echo json_encode([
        'success' => true, 
        'tasks' => $tasks,
        'stats' => $stats
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
