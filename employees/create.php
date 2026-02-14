<?php
// Include authentication check
include '../middleware/auth_check.php';

$page_title = "Add Employee";
include '../includes/header.php';

// Initialize variables
$name = $email = $designation = "";
$name_err = $email_err = $designation_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        showMessage("Invalid security token. Please try again.", "error");
    } else {
        // Validate name
        if (empty(trim($_POST["name"]))) {
            $name_err = "Please enter a name.";
        } elseif (strlen(trim($_POST["name"])) > 100) {
            $name_err = "Name must not exceed 100 characters.";
        } else {
            $name = sanitize_input($_POST["name"]);
        }

        // Validate email
        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter an email.";
        } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $email_err = "Invalid email format.";
        } elseif (strlen(trim($_POST["email"])) > 100) {
            $email_err = "Email must not exceed 100 characters.";
        } else {
            $email = sanitize_input($_POST["email"]);
        }

        // Validate designation
        if (empty(trim($_POST["designation"]))) {
            $designation_err = "Please enter a designation.";
        } elseif (strlen(trim($_POST["designation"])) > 100) {
            $designation_err = "Designation must not exceed 100 characters.";
        } else {
            $designation = sanitize_input($_POST["designation"]);
        }

    // Check input errors before inserting into database
    if (empty($name_err) && empty($email_err) && empty($designation_err)) {
        // Include database connection
        require_once '../config/database.php';

        // Prepare an insert statement
        $sql = "INSERT INTO employees (name, email, designation) VALUES (:name, :email, :designation)";

        if ($stmt = $pdo->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(":name", $param_name, PDO::PARAM_STR);
            $stmt->bindParam(":email", $param_email, PDO::PARAM_STR);
            $stmt->bindParam(":designation", $param_designation, PDO::PARAM_STR);

            // Set parameters
            $param_name = $name;
            $param_email = $email;
            $param_designation = $designation;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Records created successfully. Redirect to landing page
                redirect("index.php?message=Employee added successfully");
            } else {
                showMessage("Something went wrong. Please try again later.", "error");
            }

            // Close statement
            unset($stmt);
        }
    }

    // Close connection
    unset($pdo);
}
?>

<h2>Add New Employee</h2>
<p>Please fill this form to add a new employee.</p>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <?php echo csrf_token_field(); ?>
    <div class="form-group mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required maxlength="100">
        <span class="invalid-feedback"><?php echo htmlspecialchars($name_err, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required maxlength="100">
        <span class="invalid-feedback"><?php echo htmlspecialchars($email_err, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="form-group mb-3">
        <label>Designation</label>
        <input type="text" name="designation" class="form-control <?php echo (!empty($designation_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($designation, ENT_QUOTES, 'UTF-8'); ?>" required maxlength="100">
        <span class="invalid-feedback"><?php echo htmlspecialchars($designation_err, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="form-group mb-3">
        <input type="submit" class="btn btn-primary" value="Submit">
        <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
    </div>
</form>

<?php
include '../includes/footer.php';
?>