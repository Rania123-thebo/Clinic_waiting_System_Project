<?php
// Start the session only if it is not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// Protect the page: only receptionist (or admin) can open it
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'receptionist' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit;
}

include 'header.php';

$today = date('Y-m-d');

// Get all of today's tokens with patient and doctor names (JOIN)
$query = "SELECT t.token_number, t.status, p.name AS patient_name, d.name AS doctor_name
          FROM tokens t
          JOIN patients p ON t.patient_id = p.id
          JOIN doctors d ON t.doctor_id = d.id
          WHERE t.token_date = '$today'
          ORDER BY d.name, t.token_number";
$result = mysqli_query($conn, $query);

// Store rows in an array and count each status for the summary cards
$rows = [];
$waiting = 0; $called = 0; $completed = 0;
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
    if ($r['status'] == 'Waiting') $waiting++;
    elseif ($r['status'] == 'Called') $called++;
    else $completed++;
}
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Receptionist Dashboard</h2>
        <div>
            <a href="get_token.php" class="btn btn-success">+ Create Walk-in Token</a>
        </div>
    </div>

    <p class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> | Date: <?php echo $today; ?></p>

    <!-- Summary cards -->
    <div class="row mb-4 text-center">
        <div class="col-md-4 mb-2">
            <div class="card p-3"><h3 class="text-warning"><?php echo $waiting; ?></h3><p class="mb-0">Waiting</p></div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card p-3"><h3 class="text-success"><?php echo $called; ?></h3><p class="mb-0">Called</p></div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card p-3"><h3 class="text-secondary"><?php echo $completed; ?></h3><p class="mb-0">Completed</p></div>
        </div>
    </div>

    <!-- Today's tokens table -->
    <div class="card p-3">
        <h5 class="mb-3">Today's Tokens</h5>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Token #</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) == 0) { ?>
                    <tr><td colspan="4" class="text-center">No tokens created today.</td></tr>
                <?php } ?>
                <?php foreach ($rows as $r) { ?>
                    <tr>
                        <td>#<?php echo $r['token_number']; ?></td>
                        <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                        <td><?php echo $r['doctor_name']; ?></td>
                        <td>
                            <?php if ($r['status'] == 'Waiting') { ?>
                                <span class="badge bg-warning text-dark">Waiting</span>
                            <?php } elseif ($r['status'] == 'Called') { ?>
                                <span class="badge bg-success">Called</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary">Completed</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JavaScript: refresh every 20 seconds to show the latest queue -->
<script>
    setTimeout(function () { location.reload(); }, 20000);
</script>

<?php include 'footer.php'; ?>