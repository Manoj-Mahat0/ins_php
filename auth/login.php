<?php
$page_title = "Login";
include '../includes/header.php';

// Check if user is already logged in
if (isset($_SESSION["user_logged_in"]) && $_SESSION["user_logged_in"] === true) {
    header("location: ../dashboard.php");
    exit;
}

// Initialize variables
$email = $password = "";
$email_err = $password_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter email.";
    } else {
        $email = sanitize_input($_POST["email"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        showMessage("Invalid security token. Please try again.", "error");
    } elseif (empty($email_err) && empty($password_err)) {
        // Include database connection
        require_once '../config/database.php';

        // Prepare select statement
        $sql = "SELECT id, name, email, password FROM users WHERE email = :email";

        if ($stmt = $pdo->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(":email", $param_email, PDO::PARAM_STR);
            $param_email = $email;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Check if email exists, if yes then verify password
                if ($stmt->rowCount() == 1) {
                    if ($row = $stmt->fetch()) {
                        $id = $row["id"];
                        $name = $row["name"];
                        $hashed_password = $row["password"];
                        
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, regenerate session ID to prevent fixation
                            session_regenerate_id(true);

                            // Store data in session variables
                            $_SESSION["user_id"] = $id;
                            $_SESSION["user_name"] = $name;
                            $_SESSION["user_email"] = $email;
                            $_SESSION["user_logged_in"] = true;
                            $_SESSION['created'] = time();
                            $_SESSION['last_activity'] = time();

                            // Redirect user to dashboard page
                            redirect("../dashboard.php");
                        } else {
                            // Display an error message if password is not valid
                            $password_err = "Invalid email or password.";
                        }
                    }
                } else {
                    // Display an error message if email doesn't exist
                    $email_err = "Invalid email or password.";
                }
            } else {
                showMessage("Oops! Something went wrong. Please try again later.", "error");
                log_error("Login query execution failed for email: " . $email);
            }

            // Close statement
            unset($stmt);
        }
    }

    // Close connection
    unset($pdo);
}
?>

<h2>Login</h2>
<p>Please fill in your credentials to login.</p>

<?php 
// Check for success message
if (isset($_GET['message'])) {
    showMessage($_GET['message'], 'success');
}
?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <?php echo csrf_token_field(); ?>
    <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
        <span class="invalid-feedback"><?php echo htmlspecialchars($email_err, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="form-group mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" required>
        <span class="invalid-feedback"><?php echo htmlspecialchars($password_err, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="form-group mb-3">
        <input type="submit" class="btn btn-primary" value="Login">
    </div>
    <p>Don't have an account? <a href="register.php">Sign up now</a>.</p>
</form>

<?php
include '../includes/footer.php';
?>