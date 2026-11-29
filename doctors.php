<?php
include 'db.php';
include 'header.php';

$result = mysqli_query($conn, "SELECT * FROM doctors");
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Doctors</h2>

    <div class="row g-4">
        <?php while ($doc = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4">
                <div class="card feature-card text-center p-4 h-100">
                    <h1>👨‍⚕️</h1>
                    <h5><?php echo $doc['name']; ?></h5>
                    <p class="text-primary fw-bold"><?php echo $doc['specialization']; ?></p>
                    <p class="mb-1">🕒 <?php echo $doc['availability']; ?></p>
                    <p class="text-muted">About <?php echo $doc['avg_minutes']; ?> min per patient</p>
                    <a href="get_token.php?doctor_id=<?php echo $doc['id']; ?>" class="btn btn-primary mt-auto">Get Token</a>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>