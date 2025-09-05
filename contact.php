<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$successMsg = $errorMsg = '';
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isLoggedIn = isset($_SESSION['customer_id']);
    $name = $isLoggedIn ? $_SESSION['customer_name'] : trim($_POST['name'] ?? '');
    $email = $isLoggedIn ? $_SESSION['customer_email'] : trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $adminEmail = 'admin@example.com';
    if (!$isLoggedIn && (empty($name) || empty($email))) {
        $errorMsg = 'Name and email are required.';
    } elseif (empty($subject) || empty($body)) {
        $errorMsg = 'Subject and message are required.';
    } else {
        // Send to admin
        $adminSubject = "[Contact Form] $subject";
        $adminBody = "You have received a new message from the contact form.\n\nName: $name\nEmail: $email\nSubject: $subject\nMessage:\n$body";
        $adminHeaders = "From: admin@example.com\r\nReply-To: $email";
        mail($adminEmail, $adminSubject, $adminBody, $adminHeaders);
        // Send to user
        $userSubject = "We received your message at PHPStore";
        $userBody = "Dear $name,\n\nThank you for contacting us. We have received your message and will get back to you soon.\n\nYour message:\n$body\n\nBest regards,\nPHPStore Team";
        $userHeaders = "From: admin@example.com";
        mail($email, $userSubject, $userBody, $userHeaders);
        $successMsg = 'Your message has been sent successfully!';
    }
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => (bool)$successMsg,
            'message' => $successMsg ?: $errorMsg
        ]);
        exit();
    }
}
include("partials/head.php");
?>
<!DOCTYPE html>
<html lang="en">
<body class="animsition">
<?php include("partials/header.php"); ?>
<!-- Leaflet Map Full Width -->
<div style="width:100vw;position:relative;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;background:#f4f6f9;">
    <div id="map" style="width:100%;height:400px;"></div>
</div>
<div class="container p-t-60 p-b-60" style="max-width: 1000px;">
    <div class="row g-4">
        <!-- Store Info Block -->
        <div class="col-md-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="mb-4 text-center">Store Information</h4>
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        <strong>Address:</strong><br>
                        BMC CSIT Block, Bhaktapur
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <strong>Phone:</strong><br>
                        +977-9861287654
                    </div>
                    <div class="mb-3">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <strong>Email:</strong><br>
                        admin@example.com
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact Form -->
        <div class="col-md-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="mb-4 text-center">Contact Us</h4>
                    <div id="contact-alert">
                        <?php if ($successMsg): ?>
                            <div class="alert alert-success"> <?php echo $successMsg; ?> </div>
                        <?php elseif ($errorMsg): ?>
                            <div class="alert alert-danger"> <?php echo $errorMsg; ?> </div>
                        <?php endif; ?>
                    </div>
                    <form id="contactForm" method="post" autocomplete="off">
                        <?php if (!isset($_SESSION['customer_id'])): ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required value="">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required value="">
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required value="">
                        </div>
                        <div class="mb-3">
                            <label for="body" class="form-label">Message</label>
                            <textarea class="form-control" id="body" name="body" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include("partials/footer.php"); ?>
<div class="btn-back-to-top" id="myBtn">
    <span class="symbol-btn-back-to-top">
        <i class="zmdi zmdi-chevron-up"></i>
    </span>
</div>
<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([27.6719, 85.4291], 17);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);
    L.marker([27.6719, 85.4291]).addTo(map)
        .bindPopup('BMC CSIT Block, Bhaktapur')
        .openPopup();
</script>
<!-- AJAX Contact Form -->
<script>
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const alertDiv = document.getElementById('contact-alert');
        alertDiv.innerHTML = '';
        const res = await fetch('', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            alertDiv.innerHTML = `<div class='alert alert-success'>${data.message}</div>`;
            form.reset();
        } else {
            alertDiv.innerHTML = `<div class='alert alert-danger'>${data.message}</div>`;
        }
    });
</script>
<!-- Other JS -->
<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<script src="vendor/animsition/js/animsition.min.js"></script>
<script src="vendor/bootstrap/js/popper.js"></script>
<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="vendor/select2/select2.min.js"></script>
<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>