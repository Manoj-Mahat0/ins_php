<?php
$page_title = "Employees";
include '../includes/header.php';

// Include authentication check
include '../middleware/auth_check.php';

// Include database connection
require_once '../config/database.php';

// Define variables
$message = "";

// Check for success message
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8');
    $type = isset($_GET['message_type']) && $_GET['message_type'] === 'error' ? 'error' : 'success';
    showMessage($message, $type);
}

// Fetch all employees from database
$sql = "SELECT * FROM employees ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generate CSRF token for delete links
$csrf_token = generate_csrf_token();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Employees</h2>
    <a href="create.php" class="btn btn-primary">Add New Employee</a>
</div>

<?php if (count($employees) > 0): ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Designation</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employees as $employee): ?>
        <tr>
            <td><?php echo htmlspecialchars($employee['id'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($employee['name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($employee['email'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($employee['designation'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($employee['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
                <a href="delete.php?id=<?php echo urlencode($employee['id']); ?>&csrf_token=<?php echo urlencode($csrf_token); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<div class="alert alert-info">No employees found.</div>
<?php endif; ?>

<?php
include '../includes/footer.php';
?>