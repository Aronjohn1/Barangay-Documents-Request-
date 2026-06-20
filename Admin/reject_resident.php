   <title>Reject</title>

<?php
// Include database configuration and start session
require_once '../database/config.php'; 

// Include email configuration for sending notifications
require_once '../email_config.php'; 

// Check if admin is logged in, redirect to login page if not
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Handle resident rejection when an ID is passed via GET request
if (isset($_GET['id'])) {
    // Sanitize the ID to integer to prevent SQL injection
    $id = intval($_GET['id']); 

    // Fetch the resident's details using a prepared statement
    $stmt = $conn->prepare("SELECT * FROM residents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resident = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($resident) {
        // Update the resident's status: set as rejected, remove pending and approved flags
        $update = $conn->prepare("UPDATE residents SET is_rejected = 1, is_pending = 0, is_approved = 0 WHERE id = ?");
        $update->bind_param("i", $id);

        if ($update->execute()) {
            // Build and send rejection email notifying the resident of the decision
            $subject = "Account Rejected - Barangay Document System";
            $body = "
                <h2>Hello, {$resident['full_name']}.</h2>
                <p>We regret to inform you that your account registration has been <b>rejected</b> by the barangay administrator.</p>
                <p>If you believe this is a mistake, please visit the barangay office for assistance.</p>
                <p>You may also register again with valid proof of residency.</p>
            ";
            send_email($resident['email'], $subject, $body);

            set_message("Resident <b>{$resident['full_name']}</b> has been rejected and notified via email.", "warning");
        } else {
            set_message("Error rejecting resident.", "danger");
        }

        $update->close();
    } else {
        // Show error if no resident was found with the given ID
        set_message("Resident not found.", "danger");
    }
}

// Redirect back to the residents list after processing
redirect('admin_residents.php');
?>