<?php
// Include database configuration and start session
require_once 'database/config.php';

// Include email configuration for sending password recovery email
require_once 'email_config.php';

// Handle password recovery form submission
if (isset($_POST['reset'])) {
    // Sanitize the submitted email address
    $email = clean_input($_POST['email']);

    // Search for a resident account with the given email
    $sql = "SELECT * FROM residents WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        // Fetch the resident's account details
        $user = mysqli_fetch_assoc($result);
        $password = $user['password'];
        
        // Build the password recovery email subject and body
        $subject = "Password Recovery - Barangay Document System";
        $body = "<h3>Hello, " . $user['full_name'] . "!</h3>
                 <p>You requested for your password recovery.</p>
                 <p>Your current password is: <b>" . $password . "</b></p>
                 <p>Please login and keep your password safe.</p>";
        
        // Send the recovery email and display result message
        if (send_email($email, $subject, $body)) {
            set_message("Password has been sent to your email.", "success");
        } else {
            set_message("Failed to send email. Please check your email configuration.", "danger");
        }
    } else {
        // Show error if no account is found with the given email
        set_message("Email address not found.", "danger");
    }
}

// Include the public header (navigation, meta tags, etc.)
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">

                <!-- Page Title and description -->
                <div class="text-center mb-4">
                    <h2 class="text-primary-red fw-bold">Forgot Password</h2>
                    <p class="text-muted">Enter your registered email to recover your password</p>
                </div>

                <?php display_message(); // Display success or error flash messages ?>

                <!-- Password Recovery Form -->
                <form action="forgot_password.php" method="POST" class="needs-validation" novalidate>

                    <!-- Email input field -->
                    <div class="mb-3">
                        <label class="form-label">Gmail Account</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter your Gmail">
                    </div>

                    <!-- Submit button -->
                    <div class="d-grid gap-2">
                        <button type="submit" name="reset" class="btn btn-primary py-2">Recover Password</button>
                    </div>

                    <!-- Link back to login page -->
                    <div class="text-center mt-3">
                        <p>Remembered your password? <a href="login.php" class="text-primary-red text-decoration-none fw-bold">Login here</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; // Include the public footer ?>