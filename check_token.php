<?php
// Include the database connection and the common header (navbar)
include 'db.php';
include 'header.php';

// Fetch all doctors for the dropdown list
$doctors = mysqli_query($conn, "SELECT id, name, specialization FROM doctors");

$info = null;        // Will hold the token details if the token is found
$searched = false;   // Becomes true once the patient has searched
$today = date('Y-m-d');

// Run this block only when the search form is submitted (GET method)
if (isset($_GET['doctor_id']) && isset($_GET['token_number'])) {
    $searched = true;
    $doctor_id = (int)$_GET['doctor_id'];
    $token_number = (int)$_GET['token_number'];

    // Find today's token of this doctor (JOIN combines data from 3 tables)
    $stmt = mysqli_prepare($conn, "SELECT t.token_number, t.status, p.name AS patient_name, d.name AS doctor_name, d.avg_minutes
        FROM tokens t
        JOIN patients p ON t.patient_id = p.id
        JOIN doctors d ON t.doctor_id = d.id
        WHERE t.doctor_id = ? AND t.token_number = ? AND t.token_date = ?");
    mysqli_stmt_bind_param($stmt, "iis", $doctor_id, $token_number, $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $token = mysqli_fetch_assoc($result);

    if ($token) {
        // Which token is the doctor serving right now? (latest token with status "Called")
        $r1 = mysqli_query($conn, "SELECT MAX(token_number) AS current_no FROM tokens WHERE doctor_id = $doctor_id AND token_date = '$today' AND status = 'Called'");
        $current = mysqli_fetch_assoc($r1)['current_no'];

        // How many patients are still waiting before this token?
        $r2 = mysqli_query($conn, "SELECT COUNT(*) AS ahead FROM tokens WHERE doctor_id = $doctor_id AND token_date = '$today' AND status = 'Waiting' AND token_number < $token_number");
        $ahead = (int)mysqli_fetch_assoc($r2)['ahead'];

        $info = [
            'number'  => $token['token_number'],
            'status'  => $token['status'],
            'patient' => $token['patient_name'],
            'doctor'  => $token['doctor_name'],
            'current' => $current ? '#' . $current : 'None yet',
            'ahead'   => $ahead,
            'wait'    => $ahead * $token['avg_minutes']  // patients ahead x average minutes
        ];
    }
}
?>

<div class="container mt-5" style="max-width: 600px;">
    <h2 class="text-center mb-4">Check Your Token</h2>

    <!-- Search form: patient selects the doctor and enters the token number -->
    <div class="card feature-card p-4 mb-4">
        <form method="GET" action="check_token.php">
            <div class="mb-3">
                <label class="form-label">Select Doctor</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">-- Choose a doctor --</option>
                    <?php while ($d = mysqli_fetch_assoc($doctors)) { ?>
                        <option value="<?php echo $d['id']; ?>"
                            <?php if (isset($_GET['doctor_id']) && $_GET['doctor_id'] == $d['id']) echo 'selected'; ?>>
                            <?php echo $d['name'] . ' (' . $d['specialization'] . ')'; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Token Number</label>
                <input type="number" name="token_number" class="form-control" min="1"
                       value="<?php echo isset($_GET['token_number']) ? (int)$_GET['token_number'] : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Check Status</button>
        </form>
    </div>

    <?php if ($searched && !$info) { ?>
        <!-- Token was not found for today -->
        <div class="alert alert-danger">No token found for today with these details. Please check the doctor and the token number.</div>
    <?php } ?>

    <?php if ($info) { ?>
        <!-- Token result card -->
        <div class="card feature-card text-center p-4">
            <h1 class="display-3 fw-bold text-primary">#<?php echo $info['number']; ?></h1>
            <p class="mb-1"><strong>Patient:</strong> <?php echo htmlspecialchars($info['patient']); ?></p>
            <p class="mb-2"><strong>Doctor:</strong> <?php echo $info['doctor']; ?></p>

            <!-- Status label: color changes with the token status -->
            <p>
                <?php if ($info['status'] == 'Waiting') { ?>
                    <span class="badge bg-warning text-dark fs-6">Waiting</span>
                <?php } elseif ($info['status'] == 'Called') { ?>
                    <span class="badge bg-success fs-6">Called</span>
                <?php } else { ?>
                    <span class="badge bg-secondary fs-6">Completed</span>
                <?php } ?>
            </p>

            <p class="mb-1"><strong>Now serving:</strong> <?php echo $info['current']; ?></p>

            <?php if ($info['status'] == 'Waiting') { ?>
                <p class="mb-1"><strong>Patients ahead of you:</strong> <?php echo $info['ahead']; ?></p>
                <p class="mb-3"><strong>Estimated waiting time:</strong> <?php echo $info['wait']; ?> minutes</p>

                <?php if ($info['ahead'] <= 2) { ?>
                    <!-- Alert: the patient's turn is near -->
                    <div class="alert alert-warning mb-0">⏰ Your turn is near! Please be ready.</div>
                <?php } ?>

            <?php } elseif ($info['status'] == 'Called') { ?>
                <div class="alert alert-success mb-0">✅ It is your turn! Please go to the doctor now.</div>
            <?php } else { ?>
                <div class="alert alert-secondary mb-0">Your consultation is completed. Thank you!</div>
            <?php } ?>
        </div>

        <!-- JavaScript: refresh the page every 15 seconds so the patient sees the latest status -->
        <script>
            setTimeout(function () {
                location.reload();
            }, 15000);
        </script>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>