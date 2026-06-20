   <title>Profile</title>
<?php
// Include database configuration and start session
require_once '../database/config.php'; 

// Check if resident is logged in, redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Get the logged-in resident's ID from the session
$user_id = $_SESSION['user_id'];

// Handle profile update form submission
if (isset($_POST['update_profile'])) {
    // Sanitize input fields before saving to the database
    $full_name = clean_input($_POST['full_name']);
    $email = clean_input($_POST['email']);
    $contact = clean_input($_POST['contact']);
    $address = clean_input($_POST['address']);

    // Update the resident's profile (email is excluded since it cannot be changed)
    $sql = "UPDATE residents SET full_name='$full_name', contact='$contact', address='$address' WHERE id='$user_id'";
    if (mysqli_query($conn, $sql)) {
        // Update the session name to reflect the new full name
        $_SESSION['user_name'] = $full_name;
        set_message("Profile updated successfully!", "success");
    } else {
        set_message("Error updating profile.", "danger");
    }
}

// Handle password change form submission
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Fetch the current password from the database for verification
    $res = mysqli_query($conn, "SELECT password FROM residents WHERE id = '$user_id'");
    $row = mysqli_fetch_assoc($res);

    // Check if the entered current password matches the stored password
    if ($current_pass === $row['password']) {
        // Check if the new password and confirmation match
        if ($new_pass === $confirm_pass) {
            // Update the password in the database
            $update_sql = "UPDATE residents SET password='$new_pass' WHERE id='$user_id'";
            if (mysqli_query($conn, $update_sql)) {
                set_message("Password updated successfully!", "success");
            } else {
                set_message("Error updating database.", "danger");
            }
        } else {
            set_message("New passwords do not match.", "danger");
        }
    } else {
        set_message("Incorrect current password.", "danger");
    }
}

// Fetch the resident's full profile data to populate the form fields
$sql = "SELECT * FROM residents WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Include the resident header (navigation, meta tags, etc.)
include '../residentincludes/header.php';
?>

<?php include 'styledash.php'; // Include dashboard-specific styles ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../user_sidebardash.php'; // Include the resident sidebar navigation ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- Page Header: Title and description -->
            <div class="dashboard-header d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">My Profile</h4>
                    <p class="text-muted small mb-0">View and manage your personal information</p>
                </div>
            </div>

            <?php display_message(); // Display success, warning, or error flash messages ?>

            <div class="row g-4 justify-content-center">

                <!-- Left Column: Profile Card with Photo and Basic Info -->
                <div class="col-12 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-4">

                        <!-- Proof of residency image used as profile photo -->
                        <div class="mb-3">
                            <img src="../uploads/<?php echo $user['proof_image']; ?>"
                                 class="img-fluid rounded-3 shadow-sm w-100"
                                 style="object-fit:cover; max-height:180px;"
                                 alt="Proof of Residency">
                        </div>

                        <!-- Resident's full name -->
                        <h5 class="fw-bold text-dark mb-1"><?php echo $user['full_name']; ?></h5>

                        <!-- Role badge -->
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3">
                            <i class="fas fa-user me-1"></i> Resident
                        </span>

                        <hr class="my-2">

                        <!-- Member since date based on account creation -->
                        <p class="text-muted small mb-0">
                            <i class="fas fa-check-circle text-success me-1"></i>
                            Member since <?php echo date('M Y', strtotime($user['created_at'])); ?>
                        </p>

                    </div>
                </div>

                <!-- Middle Column: Personal Information Form -->
                <div class="col-12 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold text-dark mb-0">Personal Information</h5>
                        <p class="text-muted small mb-4">Update your account details</p>

                        <form action="user_profile.php" method="POST">

                            <!-- Full Name field -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">FULL NAME</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                            </div>

                            <!-- Email field (read-only, cannot be changed) -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-lock text-muted small"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-start-0 bg-light text-muted" 
                                           value="<?php echo $user['email']; ?>" readonly>
                                </div>
                                <p class="text-muted small mt-1 mb-0">
                                    <i class="fas fa-info-circle me-1"></i> Email cannot be changed as it is your registered account email.
                                </p>
                            </div>

                            <!-- Contact number field -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">CONTACT</label>
                                <input type="text" name="contact" class="form-control" value="<?php echo $user['contact']; ?>" required>
                            </div>

                            <!-- Address field -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold">ADDRESS</label>
                                <textarea name="address" class="form-control" rows="2" required><?php echo $user['address']; ?></textarea>
                            </div>

                            <!-- Submit button to save profile changes -->
                            <button type="submit" name="update_profile" class="btn btn-primary w-100">Save Changes</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Change Password Form -->
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <h5 class="fw-bold text-dark mb-0">Security</h5>
                        <p class="text-muted small mb-4">Change your password</p>

                        <form action="user_profile.php" method="POST">

                            <!-- Current password field for verification -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">Current Password</label>
                                <input type="password" name="current_password" class="form-control bg-light" placeholder="••••••••" required>
                            </div>

                            <hr>

                            <!-- New password field -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase">New Password</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
                            </div>

                            <!-- Confirm new password field -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password" required>
                            </div>

                            <!-- Submit button to update password -->
                            <button type="submit" name="change_password" class="btn btn-outline-danger w-100 fw-medium">
                                <i class="fas fa-key me-2"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<?php include '../residentincludes/footer.php'; // Include the resident footer ?>