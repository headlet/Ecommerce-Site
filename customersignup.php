<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("partials/connect.php");

// Get redirect URL from query parameter or session
$redirect_url = 'index.php';

// If user is already logged in, redirect them BEFORE any output
if(isset($_SESSION['customer_id'])) {
    header('Location: ' . $redirect_url);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include("partials/head.php"); ?>
<link rel="stylesheet" href='css/customersignup.css'>
<body class="animsition">
	<!-- Loading animation -->
	<div class="loading">
		<div class="loading-spinner"></div>
	</div>
	
	<?php include("partials/header.php"); ?>
	<section class="bg-img1 txt-center p-lr-15 p-tb-92" style="background-image: url('images/bg-01.jpg');">
		<h2 class="ltext-105 cl0 txt-center">Customer Register</h2>
	</section>
	<section class="bg0 p-t-104 p-b-116" style="min-height:60vh;display:flex;align-items:center;justify-content:center;">
		<div class="container d-flex justify-content-center align-items-center" style="min-height:50vh;">
			<div class="row w-100 justify-content-center">
				<div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
					<div class="card shadow-sm border-0 p-4" style="border-radius:18px;">
						<form action="handler/customersignup.php?redirect=<?php echo urlencode($redirect_url); ?>" method="POST" id="signupForm" autocomplete="off" novalidate>
							<h4 class="mtext-105 cl2 txt-center p-b-30">Register</h4>
							<div class="mb-3">
								<input class="form-control" type="text" name="name" id="name" placeholder="Your Full Name" required>
								<div class="invalid-feedback"></div>
							</div>
							<div class="mb-3">
								<input class="form-control" type="email" name="email" id="email" placeholder="Your Email Address" required>
								<div class="invalid-feedback"></div>
							</div>
							<div class="mb-3">
								<input class="form-control" type="tel" name="phone" id="phone" placeholder="Your Phone Number">
								<div class="invalid-feedback"></div>
							</div>
							<div class="mb-3">
								<input class="form-control" type="text" name="address" id="address" placeholder="Your Address">
								<div class="invalid-feedback"></div>
							</div>
							<div class="mb-3 position-relative">
								<div class="input-group">
									<input class="form-control" type="password" name="password" id="password" placeholder="Password" required minlength="8" data-bs-toggle="tooltip" data-bs-placement="right" title="Password must have: At least 8 characters, one uppercase, one lowercase, one number">
									<button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1"><i class="fa fa-eye"></i></button>
								</div>
								<div class="invalid-feedback d-block"></div>
							</div>
							<div class="mb-3 position-relative">
								<div class="input-group">
									<input class="form-control" type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required minlength="8">
									<button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword" tabindex="-1"><i class="fa fa-eye"></i></button>
								</div>
								<div class="invalid-feedback d-block"></div>
							</div>
							<button class="btn btn-primary w-100" type="submit">Sign Up</button>
						</form>
						<div style="margin-top:20px;text-align:center;">
							<a href="customerlogin.php?redirect=<?php echo urlencode($redirect_url); ?>">Already have an account? Login</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php include("partials/footer.php"); ?>
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script>
		$(".js-select2").each(function(){
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script>
		$('.js-pscroll').each(function(){
			$(this).css('position','relative');
			$(this).css('overflow','hidden');
			var ps = new PerfectScrollbar(this, {
				wheelSpeed: 1,
				scrollingThreshold: 1000,
				wheelPropagation: false,
			});
			$(window).on('resize', function(){
				ps.update();
			})
		});
	</script>
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAKFWBqlKAGCeS1rMVoaNlwyayu0e0YRes"></script>
	<script src="js/map-custom.js"></script>
	<script src="js/main.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
	<script>
// Enable Bootstrap tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, {html: true});
});

// Live password tooltip feedback
const passwordInput = document.getElementById('password');
let passwordTooltip = bootstrap.Tooltip.getInstance(passwordInput);

function getPasswordFeedbackHTML(value) {
    const checks = {
        length: value.length >= 8,
        uppercase: /[A-Z]/.test(value),
        lowercase: /[a-z]/.test(value),
        number: /[0-9]/.test(value)
    };
    return `
        <div style='font-size:0.97em;'>
            <span style='color:${checks.length ? '#28a745' : '#e44d26'};font-weight:500;'>${checks.length ? '✔' : '✖'} At least 8 characters</span><br>
            <span style='color:${checks.uppercase ? '#28a745' : '#e44d26'};font-weight:500;'>${checks.uppercase ? '✔' : '✖'} At least one uppercase letter</span><br>
            <span style='color:${checks.lowercase ? '#28a745' : '#e44d26'};font-weight:500;'>${checks.lowercase ? '✔' : '✖'} At least one lowercase letter</span><br>
            <span style='color:${checks.number ? '#28a745' : '#e44d26'};font-weight:500;'>${checks.number ? '✔' : '✖'} At least one number</span>
        </div>
    `;
}

passwordInput.addEventListener('focus', function() {
    passwordTooltip.setContent({ '.tooltip-inner': getPasswordFeedbackHTML(passwordInput.value) });
    passwordTooltip.show();
});
passwordInput.addEventListener('input', function() {
    passwordTooltip.setContent({ '.tooltip-inner': getPasswordFeedbackHTML(passwordInput.value) });
    passwordTooltip.show();
});
passwordInput.addEventListener('blur', function() {
    passwordTooltip.hide();
});

// Password visibility toggler
const togglePassword = document.getElementById('togglePassword');
const passwordField = document.getElementById('password');
togglePassword.addEventListener('click', function() {
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);
    this.querySelector('i').classList.toggle('fa-eye');
    this.querySelector('i').classList.toggle('fa-eye-slash');
});
const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
const confirmPasswordField = document.getElementById('confirm_password');
toggleConfirmPassword.addEventListener('click', function() {
    const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
    confirmPasswordField.setAttribute('type', type);
    this.querySelector('i').classList.toggle('fa-eye');
    this.querySelector('i').classList.toggle('fa-eye-slash');
});

// Client-side validation on submit
const signupForm = document.getElementById('signupForm');
signupForm.addEventListener('submit', function(e) {
    let valid = true;
    // Clear all previous errors
    const fields = ['name', 'email', 'phone', 'address', 'password', 'confirm_password'];
    fields.forEach(function(field) {
        const input = document.getElementById(field);
        input.classList.remove('is-invalid');
        const feedback = input.parentElement.querySelector('.invalid-feedback');
        if (feedback) feedback.textContent = '';
    });

    // Name
    const name = document.getElementById('name');
    if (!name.value.trim()) {
        name.classList.add('is-invalid');
        name.parentElement.querySelector('.invalid-feedback').textContent = 'Please enter your name.';
        valid = false;
    }
    // Email
    const email = document.getElementById('email');
    if (!email.value.trim()) {
        email.classList.add('is-invalid');
        email.parentElement.querySelector('.invalid-feedback').textContent = 'Please enter your email address.';
        valid = false;
    } else if (!/^\S+@\S+\.\S+$/.test(email.value)) {
        email.classList.add('is-invalid');
        email.parentElement.querySelector('.invalid-feedback').textContent = 'Please enter a valid email address (e.g. user@example.com).';
        valid = false;
    }
    // Password
    const password = document.getElementById('password');
    const passVal = password.value;
    let passError = '';
    if (!passVal) {
        passError = 'Please enter a password.';
    } else {
        if (passVal.length < 8) passError = 'Password must be at least 8 characters.';
        else if (!/[A-Z]/.test(passVal)) passError = 'Password must include at least one uppercase letter.';
        else if (!/[a-z]/.test(passVal)) passError = 'Password must include at least one lowercase letter.';
        else if (!/[0-9]/.test(passVal)) passError = 'Password must include at least one number.';
    }
    if (passError) {
        password.classList.add('is-invalid');
        password.parentElement.parentElement.querySelector('.invalid-feedback').textContent = passError;
        valid = false;
    }
    // Confirm password
    const confirmPassword = document.getElementById('confirm_password');
    if (!confirmPassword.value) {
        confirmPassword.classList.add('is-invalid');
        confirmPassword.parentElement.parentElement.querySelector('.invalid-feedback').textContent = 'Please confirm your password.';
        valid = false;
    } else if (confirmPassword.value !== passVal) {
        confirmPassword.classList.add('is-invalid');
        confirmPassword.parentElement.parentElement.querySelector('.invalid-feedback').textContent = 'Passwords do not match.';
        valid = false;
    }
    // If not valid, prevent submit
    if (!valid) {
        e.preventDefault();
    }
});
</script>
</body>
</html> 