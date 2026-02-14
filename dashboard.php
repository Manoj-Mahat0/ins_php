<?php
// Include authentication check
include 'middleware/auth_check.php';

$page_title = "Dashboard";
include 'includes/header.php';
?>

<h2>Welcome to Your Dashboard, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Employee Management</h5>
            </div>
            <div class="card-body">
                <p>Manage employee records with full CRUD operations.</p>
                <a href="employees/index.php" class="btn btn-primary">Go to Employees</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Task Management</h5>
            </div>
            <div class="card-body">
                <p>Real-time task management with AJAX functionality.</p>
                <a href="tasks/index.php" class="btn btn-primary">Go to Tasks</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Your Profile</h5>
            </div>
            <div class="card-body">
                <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                <p>Status: Active</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h4>About This System</h4>
    <p>This is a comprehensive PHP application system featuring:</p>
    <ul>
        <li>Employee Registration System with full CRUD operations</li>
        <li>Task Management System with AJAX-powered real-time updates</li>
        <li>Secure User Authentication System with session management</li>
    </ul>
    <p>All components are built with security best practices including prepared statements, password hashing, and input validation.</p>
</div>

<?php
include 'includes/footer.php';
?>