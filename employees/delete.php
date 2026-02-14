<?php
// Include authentication check
include '../middleware/auth_check.php';

// Include database connection
require_once '../config/database.php';

// Check if ID parameter is set and valid
if (!isset($_GET['id']) || empty($_GET['id']) || !validate_int($_GET['id'])) {
    header("Location: index.php?message=Invalid request&message_type=error");
    exit();
}

// Verify CSRF token for GET requests (using token in URL)
if (!isset($_GET['csrf_token']) || !verify_csrf_token($_GET['csrf_token'])) {
    header("Location: index.php?message=Invalid security token&message_type=error");
    exit();
}

$id = intval($_GET['id']);

// Prepare delete statement
$sql = "DELETE FROM employees WHERE id = :id";

if ($stmt = $pdo->prepare($sql)) {
    // Bind variables to the prepared statement as parameters
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Attempt to execute the prepared statement
    if ($stmt->execute()) {
        // Records deleted successfully. Redirect to employees page
        header("Location: index.php?message=Employee deleted successfully");
        exit();
    } else {
        // If there was an error, redirect with error message
        log_error("Failed to delete employee ID: " . $id);
        header("Location: index.php?message=Error deleting employee&message_type=error");
        exit();
    }

    // Close statement
    unset($stmt);
}

// Close connection
unset($pdo);
?>