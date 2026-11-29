<?php
include 'header.php';

$success = false;

// Run this block only when the contact form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $success = true;
}
?>

<div class="container mt-5" style="max-width: 600px;">
    <h2 class="text-center mb-4">Contact Us</h2>

    <?php if ($success) { ?>
        <div class="alert alert-success">Thank you! Your message has been received.</div>
    <?php } ?>

    <div class="card feature-card p-4 mb-4">
        <form method="POST" action="contact.php">
            <div class="mb-3">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
    </div>

    <div class="card feature-card p-4 text-center">
        <p class="mb-1"><strong>Clinic Address:</strong> Sukkur IBA University, Sukkur</p>
        <p class="mb-1"><strong>Phone:</strong> 0300-0000000</p>
        <p class="mb-0"><strong>Email:</strong> info@clinicwaiting.com</p>
    </div>
</div>

<?php include 'footer.php'; ?>