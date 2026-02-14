<?php
// Include database connection
require_once '../config/database.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get action from POST data
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add_task':
        handleAddTask();
        break;
    case 'get_tasks':
        handleGetTasks();
        break;
    case 'toggle_status':
        handleToggleStatus();
        break;
    case 'delete_task':
        handleDeleteTask();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function handleAddTask() {
    global $pdo;
    
    $title = trim($_POST['title'] ?? '');
    
    if (empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Task title is required']);
        return;
    }
    
    try {
        $sql = "INSERT INTO tasks (title) VALUES (:title)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Task added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding task']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function handleGetTasks() {
    global $pdo;
    
    try {
        $sql = "SELECT * FROM tasks ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($tasks) > 0) {
            $html = '<div class="list-group">';
            
            foreach ($tasks as $task) {
                $statusClass = $task['status'] === 'completed' ? 'list-group-item-success' : '';
                $statusText = $task['status'] === 'completed' ? 'Completed' : 'Pending';
                $statusBtnText = $task['status'] === 'completed' ? 'Mark Incomplete' : 'Mark Complete';
                
                $html .= '<div class="list-group-item ' . $statusClass . '">';
                $html .= '<div class="d-flex w-100 justify-content-between">';
                $html .= '<h6 class="mb-1">' . htmlspecialchars($task['title']) . '</h6>';
                $html .= '<small>' . htmlspecialchars($task['created_at']) . '</small>';
                $html .= '</div>';
                $html .= '<p class="mb-1">Status: <span class="badge ' . ($task['status'] === 'completed' ? 'bg-success' : 'bg-warning') . '">' . $statusText . '</span></p>';
                $html .= '<div class="btn-group" role="group">';
                $html .= '<button type="button" class="btn btn-sm ' . ($task['status'] === 'completed' ? 'btn-warning' : 'btn-success') . '" id="statusToggle_' . $task['id'] . '" onclick="toggleTaskStatus(' . $task['id'] . ', \'' . $task['status'] . '\')">' . $statusBtnText . '</button>';
                $html .= '<button type="button" class="btn btn-sm btn-danger" id="deleteBtn_' . $task['id'] . '" onclick="deleteTask(' . $task['id'] . ')">Delete</button>';
                $html .= '<span id="loading_' . $task['id'] . '" class="d-none spinner-border spinner-border-sm ms-1" role="status"></span>';
                $html .= '<span id="loading_delete_' . $task['id'] . '" class="d-none spinner-border spinner-border-sm ms-1" role="status"></span>';
                $html .= '</div>';
                $html .= '</div>';
            }
            
            $html .= '</div>';
        } else {
            $html = '<div class="alert alert-info">No tasks found.</div>';
        }
        
        echo $html;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error loading tasks: ' . $e->getMessage() . '</div>';
    }
}

function handleToggleStatus() {
    global $pdo;
    
    $id = $_POST['id'] ?? 0;
    $currentStatus = $_POST['status'] ?? '';
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
        return;
    }
    
    try {
        // Determine new status based on current status
        $newStatus = ($currentStatus === 'completed') ? 'pending' : 'completed';
        
        $sql = "UPDATE tasks SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':status', $newStatus, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Task status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating task status']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function handleDeleteTask() {
    global $pdo;
    
    $id = $_POST['id'] ?? 0;
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
        return;
    }
    
    try {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Task deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting task']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>