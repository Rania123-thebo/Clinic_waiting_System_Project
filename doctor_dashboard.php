<?php
// Start the session only if it is not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// Protect the page: only a logged-in doctor can open it
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit;
}

$doctor_id = (int)$_SESSION['doctor_id'];
$today = date('Y-m-d');

// Handle the buttons (Call Next / Completed) when a form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['call_next'])) {
        // Find the smallest waiting token of this doctor for today
        $stmt = mysqli_prepare($conn, "SELECT id FROM tokens WHERE doctor_id = ? AND token_date = ? AND status = 'Waiting' ORDER BY token_number ASC LIMIT 1");
        mysqli_stmt_bind_param($stmt, "is", $doctor_id, $today);
        mysqli_stmt_execute($stmt);
        $next = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($next) {
            // Change its status from Waiting to Called
            $upd = mysqli_prepare($conn, "UPDATE tokens SET status = 'Called' WHERE id = ?");
            mysqli_stmt_bind_param($upd, "i", $next['id']);
            mysqli_stmt_execute($upd);
        }
    }

    if (isset($_POST['complete'])) {
        // Mark the selected token as Completed (only if it belongs to this doctor)
        $token_id = (int)$_POST['token_id'];
        $upd = mysqli_prepare($conn, "UPDATE tokens SET status = 'Completed' WHERE id = ? AND doctor_id = ?");
        mysqli_stmt_bind_param($upd, "ii", $token_id, $doctor_id);
        mysqli_stmt_execute($upd);
    }

    // Redirect so that refreshing the page does not repeat the action
    header("Location: doctor_dashboard.php");
    exit;
}

include 'header.php';

// Get today's tokens of this doctor
$stmt = mysqli_prepare($conn, "SELECT t.id, t.token_number, t.status, p.name AS patient_name
    FROM tokens t
    JOIN patients p ON t.patient_id = p.id
    WHERE t.doctor_id = ? AND t.token_date = ?
    ORDER BY t.token_number");
mysqli_stmt_bind_param($stmt, "is", $doctor_id, $today);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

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
        <h2>Doctor Dashboard</h2>
        <div>
            <!-- Call Next button -->
            <form method="POST" action="doctor_dashboard.php" class="d-inline">
                <button type="submit" name="call_next" class="btn btn-success">Call Next</button>
            </form>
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

    <!-- My patients table -->
    <div class="card p-3">
        <h5 class="mb-3">My Patients Today</h5>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Token #</th>
                    <th>Patient</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) == 0) { ?>
                    <tr><td colspan="4" class="text-center">No patients today.</td></tr>
                <?php } ?>
                <?php foreach ($rows as $r) { ?>
                    <tr>
                        <td>#<?php echo $r['token_number']; ?></td>
                        <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                        <td>
                            <?php if ($r['status'] == 'Waiting') { ?>
                                <span class="badge bg-warning text-dark">Waiting</span>
                            <?php } elseif ($r['status'] == 'Called') { ?>
                                <span class="badge bg-success">Called</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary">Completed</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($r['status'] == 'Called') { ?>
                                <!-- Completed button appears only for the called patient -->
                                <form method="POST" action="doctor_dashboard.php">
                                    <input type="hidden" name="token_id" value="<?php echo $r['id']; ?>">
                                    <button type="submit" name="complete" class="btn btn-sm btn-primary">Completed</button>
                                </form>
                            <?php } else { echo '-'; } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JavaScript: refresh every 20 seconds -->
<script>
    setTimeout(function () { location.reload(); }, 20000);
</script>

<?php include 'footer.php'; ?>