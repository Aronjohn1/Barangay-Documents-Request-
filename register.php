<title>Register</title>
<?php
// Include database configuration and start session
require_once 'database/config.php';

// Include email configuration for sending registration confirmation
require_once 'email_config.php';

// Handle registration form submission
if (isset($_POST['register'])) {

    // Sanitize all submitted form fields
    $full_name = clean_input($_POST['full_name']);
    $address   = clean_input($_POST['address']);
    $contact   = clean_input($_POST['contact']);
    $email     = clean_input($_POST['email']);

    // Set a default temporary password for all new residents
    $password  = 'user123';

    // Validate that the email is a Gmail address
    if (!preg_match('/@gmail\.com$/i', $email)) {
        set_message("Only Gmail addresses (@gmail.com) are allowed.", "danger");
        header("Location: register.php");
        exit();
    }

    // Validate that the contact number contains only digits
    if (!preg_match('/^[0-9]+$/', $contact)) {
        set_message("Contact number must contain numbers only.", "danger");
        header("Location: register.php");
        exit();
    }

    // Validate that contact number is exactly 11 digits (Philippine mobile format)
    if (strlen($contact) !== 11) {
        set_message("Contact number must be exactly 11 digits (e.g. 09123456789).", "danger");
        header("Location: register.php");
        exit();
    }

    // Check if the email is already registered in the system
    $check_stmt = $conn->prepare("SELECT id, is_approved, is_rejected, is_pending FROM residents WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $existing = $check_result->fetch_assoc();

        if ($existing['is_approved'] == 1) {
            // Email is already registered and approved — redirect to login
            set_message("This email is already registered and approved. Please <a href='login.php'>login</a> instead.", "danger");
            $check_stmt->close();
            header("Location: register.php");
            exit();

        } elseif ($existing['is_pending'] == 1) {
            // Email is already submitted and awaiting admin approval
            set_message("This email is already pending approval. Please wait for the administrator to review your account.", "warning");
            $check_stmt->close();
            header("Location: register.php");
            exit();

        } elseif ($existing['is_rejected'] == 1) {
            // Email was previously rejected — delete old record to allow re-registration
            $delete_stmt = $conn->prepare("DELETE FROM residents WHERE email = ?");
            $delete_stmt->bind_param("s", $email);
            $delete_stmt->execute();
            $delete_stmt->close();
        }
    }
    $check_stmt->close();

    // Handle proof of residency image upload
    $target_dir = "uploads/";

    // Create the uploads directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Generate a unique filename using timestamp and uniqid to avoid conflicts
    $file_extension = pathinfo($_FILES["proof_image"]["name"], PATHINFO_EXTENSION);
    $new_filename   = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file    = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["proof_image"]["tmp_name"], $target_file)) {

        // Insert the new resident into the database with is_pending = 1
        $stmt = $conn->prepare("INSERT INTO residents (full_name, address, contact, email, proof_image, password, is_pending) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("ssssss", $full_name, $address, $contact, $email, $new_filename, $password);

        if ($stmt->execute()) {
            // Build and send a registration confirmation email to the resident
            $subject = "Registration Received - Barangay Document System";
            $message = "
                <h2>Welcome, $full_name!</h2>
                <p>Your registration has been <b>received</b> and is currently being reviewed by the barangay administrator.</p>
                <p>You will receive another email once your account has been <b>approved</b>.</p>
                <p><b>Your Login Credentials (after approval):</b><br>
                Email: $email</p>
            ";

            if (send_email($email, $subject, $message)) {
                // Email sent successfully
                set_message("Registration successful! Please wait for approval. A confirmation email has been sent to <b>$email</b>.", "success");
            } else {
                // Email failed — show temporary password as fallback
                set_message("Registration successful! Please wait for approval. Your temporary password is: <b>$password</b>", "warning");
            }

            $stmt->close();

            // Redirect to login page after successful registration
            redirect('login.php');

        } else {
            set_message("Error saving to database: " . $stmt->error, "danger");
        }

    } else {
        // Show error if the proof image upload failed
        set_message("Sorry, there was an error uploading your proof of residency.", "danger");
    }
}

// Include the public header (navigation, meta tags, etc.)
include 'includes/header.php';
?>

<!-- Registration Form -->
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="w-100" style="max-width: 540px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

            <!-- Back button to return to home page -->
            <a href="index.php" class="btn btn-outline-secondary btn-sm mb-4" style="width:fit-content;">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>

            <!-- Registration form header -->
            <div class="mb-4">
                <span class="badge bg-danger text-uppercase px-3 py-2 mb-3">New Account</span>
                <h2 class="fw-bold text-dark">Resident Registration</h2>
                <p class="text-muted small">Create your account to request documents</p>
            </div>

            <?php display_message(); // Display success, warning, or error flash messages ?>

            <!-- Registration form with file upload support -->
            <form action="register.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>

                <!-- Full Name input field -->
                <div class="mb-3">
                    <label class="form-label fw-medium text-dark small text-uppercase">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-user text-muted"></i>
                        </span>
                        <input type="text" name="full_name" class="form-control border-start-0 ps-0" required placeholder="Enter your full name">
                    </div>
                </div>

                <!-- Complete Address textarea -->
                <div class="mb-3">
                    <label class="form-label fw-medium text-dark small text-uppercase">Complete Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 align-items-start pt-2">
                            <i class="fas fa-map-marker-alt text-muted"></i>
                        </span>
                        <textarea name="address" class="form-control border-start-0 ps-0" rows="2" required placeholder="Enter your full address"></textarea>
                    </div>
                </div>

                <!-- Contact number input field (numbers only, max 11 digits) -->
                <div class="mb-3">
                    <label class="form-label fw-medium text-dark small text-uppercase">Contact Number</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-phone text-muted"></i>
                        </span>
                        <!-- oninput strips any non-numeric characters in real time -->
                        <input type="text" name="contact" class="form-control border-start-0 ps-0"
                               required
                               placeholder="e.g. 09123456789"
                               maxlength="11"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                               pattern="[0-9]{11}"
                               title="Contact number must be exactly 11 digits">
                    </div>
                    <p class="text-muted small mt-1 mb-0">
                        <i class="fas fa-info-circle me-1"></i> Numbers only, exactly 11 digits (e.g. 09123456789)
                    </p>
                </div>

                <!-- Email address input field (Gmail only) -->
                <div class="mb-3">
                    <label class="form-label fw-medium text-dark small text-uppercase">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <!-- pattern restricts input to @gmail.com addresses only -->
                        <input type="email" name="email" class="form-control border-start-0 ps-0"
                               required
                               placeholder="Enter your Gmail (e.g. juan@gmail.com)"
                               pattern="[a-zA-Z0-9._%+\-]+@gmail\.com"
                               title="Only Gmail addresses are allowed (e.g. juan@gmail.com)">
                    </div>
                    <p class="text-muted small mt-1 mb-0">
                        <i class="fas fa-info-circle me-1"></i> Only Gmail accounts (@gmail.com) are accepted
                    </p>
                </div>

                <!-- Proof of residency file upload (accepts images only) -->
                <div class="mb-4">
                    <label class="form-label fw-medium text-dark small text-uppercase">Proof of Residency</label>
                    <div class="border border-2 border-dashed rounded-3 p-4 text-center bg-white">
                        <i class="fas fa-cloud-upload-alt text-danger fs-2 mb-2"></i>
                        <p class="text-muted small mb-2">Upload your ID or Utility Bill</p>
                        <input type="file" name="proof_image" class="form-control" required accept="image/*">
                    </div>
                </div>

                <!-- Submit button -->
                <div class="d-grid mb-3">
                    <button type="submit" name="register" class="btn btn-danger btn-lg py-2 fw-medium">
                        <i class="fas fa-user-plus me-2"></i>Register Now
                    </button>
                </div>

                <!-- Link to login page for existing users -->
                <div class="text-center">
                    <p class="text-muted small">Already have an account?
                        <a href="login.php" class="text-danger fw-bold text-decoration-none">Login here</a>
                    </p>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; // Include the public footer ?>