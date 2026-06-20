   <title>Approve</title>
<?php
// Include database configuration and start session
require_once '../database/config.php'; 

// Include email configuration for sending notifications
require_once '../email_config.php'; 

// Check if admin is logged in, redirect to login page if not
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Handle resident approval when an ID is passed via GET request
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
        // Update the resident's status: set as approved, remove pending and rejected flags
        $update = $conn->prepare("UPDATE residents SET is_approved = 1, is_pending = 0, is_rejected = 0 WHERE id = ?");
        $update->bind_param("i", $id);

        if ($update->execute()) {
            // Build and send approval email with login credentials to the resident
            $subject = "Account Approved - Barangay Document System";
            $body = "
                <h2>Good news, {$resident['full_name']}!</h2>
                <p>Your account has been <b>approved</b> by the barangay administrator.</p>
                <p>You can now login and start requesting documents.</p>
                <p><b>Your Login Credentials:</b><br>
                Email: <b>{$resident['email']}</b><br>
                Password: <b>{$resident['password']}</b></p>
                <p>Please change your password after logging in for security.</p>
            ";
            send_email($resident['email'], $subject, $body);

            set_message("Resident <b>{$resident['full_name']}</b> approved and notified via email!", "success");
        } else {
            set_message("Error approving resident.", "danger");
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