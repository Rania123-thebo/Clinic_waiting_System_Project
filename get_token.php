<?php
// Include the database connection and the common header (navbar)
include 'db.php';
include 'header.php';

// Fetch all doctors to show in the dropdown list
$doctors = mysqli_query($conn, "SELECT id, name, specialization FROM doctors");

// If the user came from the Doctors page, pre-select that doctor (doctor_id comes from the URL)
$selected = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

$token_info = null; // Will hold token details after a successful booking
$error = "";        // Will hold a validation error message, if any

// Run this block only when the form has been submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Read and clean the form data
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $age = (int)$_POST['age'];
    $doctor_id = (int)$_POST['doctor_id'];

    // Basic validation: required fields must not be empty
    if ($name == "" || $phone == "" || $doctor_id == 0) {
        $error = "Please fill in your name, phone number and choose a doctor.";
    } else {

        // STEP 1: Save the patient in the patients table
        // Prepared statements protect the database from SQL injection
        $stmt = mysqli_prepare($conn, "INSERT INTO patients (name, phone, age) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $age);
        mysqli_stmt_execute($stmt);
        $patient_id = mysqli_insert_id($conn); // ID of the patient we just inserted

        // STEP 2: Generate the next token number for this doctor for today
        // Each doctor has separate numbering, and it restarts from 1 every day
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $res = mysqli_query($conn, "SELECT MAX(token_number) AS last_no FROM tokens WHERE doctor_id = $doctor_id AND token_date = '$today'");
        $row = mysqli_fetch_assoc($res);
        $token_number = ($row['last_no'] ?? 0) + 1; // If no token exists yet, start from 1

        // STEP 3: Save the token in the tokens table with the default status "Waiting"
        $stmt2 = mysqli_prepare($conn, "INSERT INTO tokens (token_number, patient_id, doctor_id, token_date, token_time, status) VALUES (?, ?, ?, ?, ?, 'Waiting')");
        mysqli_stmt_bind_param($stmt2, "iiiss", $token_number, $patient_id, $doctor_id, $today, $now);
        mysqli_stmt_execute($stmt2);

        // STEP 4: Get the doctor's details and count how many patients are waiting ahead
        $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name, avg_minutes FROM doctors WHERE id = $doctor_id"));
        $a = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS ahead FROM tokens WHERE doctor_id = $doctor_id AND token_date = '$today' AND status = 'Waiting' AND token_number < $token_number"));

        // Estimated waiting time = patients ahead x average minutes per patient
        $token_info = [
            'number' => $token_number,
            'doctor' => $d['name'],
            'ahead'  => $a['ahead'],
            'wait'   => $a['ahead'] * $d['avg_minutes'],
            'phone'  => $phone
        ];
    }
}
?>

<div class="container mt-5" style="max-width: 600px;">

<?php if ($token_info) { ?>

    <!-- Success card: shown after the token is generated -->
    <div class="card feature-card text-center p-4">
        <h5 class="text-success">✅ Your token has been generated!</h5>
        <h1 class="display-1 fw-bold text-primary">#<?php echo $token_info['number']; ?></h1>
        <p class="mb-1"><strong>Doctor:</strong> <?php echo $token_info['doctor']; ?></p>
        <p class="mb-1"><strong>Patients ahead of you:</strong> <?php echo $token_info['ahead']; ?></p>
        <p class="mb-3"><strong>Estimated waiting time:</strong> <?php echo $token_info['wait']; ?> minutes</p>
        <a href="get_token.php" class="btn btn-outline-primary">Get Another Token</a>
    </div>

<?php } else { ?>

    <!-- Token form: shown when the page is opened for the first time -->
    <h2 class="text-center mb-4">Get Your Token</h2>

    <!-- Show validation error if there is one -->
    <?php if ($error != "") { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <div class="card feature-card p-4">
        <!-- POST method keeps the patient data out of the URL -->
        <form method="POST" action="get_token.php">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control" min="0" max="120">
            </div>
            <div class="mb-3">
                <label class="form-label">Select Doctor</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">-- Choose a doctor --</option>
                    <?php
                    // Loop through all doctors and create one dropdown option for each
                    while ($d = mysqli_fetch_assoc($doctors)) { ?>
                        <option value="<?php echo $d['id']; ?>" <?php if ($d['id'] == $selected) echo 'selected'; ?>>
                            <?php echo $d['name'] . ' (' . $d['specialization'] . ')'; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Get Token</button>
        </form>
    </div>

<?php } ?>

</div>

<?php
// Include the common footer
include 'footer.php';
?>