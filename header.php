<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic Waiting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🏥 Clinic Waiting System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="doctors.php">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="get_token.php">Get Token</a></li>
                <li class="nav-item"><a class="nav-link" href="check_token.php">Check Token</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['role'])) { ?>
                <li class="nav-item"><a class="btn btn-light ms-lg-2" href="<?php echo $_SESSION['role'] == 'doctor' ? 'doctor_dashboard.php' : 'receptionist_dashboard.php'; ?>">Dashboard</a></li>
                <li class="nav-item"><a class="btn btn-outline-light ms-lg-2" href="logout.php">Logout</a></li>
                <?php } else { ?>
                <li class="nav-item"><a class="btn btn-light ms-lg-2" href="login.php">Login</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>