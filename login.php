<?php
// Sessions remember who is logged in. This must be the first line before any output.
session_start();
include 'db.php';

$error = "";

// If the user is already logged in, send them directly to their dashboard
if (isset($_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] == 'doctor' ? 'doctor_dashboard.php' : 'receptionist_dashboard.php'));
    exit;
}

// Run this block only when the login form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Find the user by username (prepared statement prevents SQL injection)
    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role, doctor_id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // password_verify() compares the typed password with the saved hash
    if ($user && password_verify($password, $user['password'])) {

        // Save the user's details in the session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['name']      = $user['name'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['doctor_id'] = $user['doctor_id'];

        // Redirect to the correct dashboard based on the role
        if ($user['role'] == 'doctor') {
            header("Location: doctor_dashboard.php");
        } else {
            header("Location: receptionist_dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}

include 'header.php';
?>

<div class="container mt-5" style="max-width: 450px;">
    <h2 class="text-center mb-4">Staff Login</h2>

    <?php if ($error != "") { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <div class="card feature-card p-4">
        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>