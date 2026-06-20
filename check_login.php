<?php
// Include database configuration and start session
require_once 'database/config.php';

// Set response type to JSON since this file is called via AJAX (fetch)
header('Content-Type: application/json');

// Check if all required fields are present in the POST request
if (!isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['role'])) {
    echo json_encode(['success' => false, 'error' => 'missing fields']);
    exit;
}

// Sanitize email and role inputs (password is not sanitized to preserve special characters)
$email    = clean_input($_POST['email']);
$password = $_POST['password'];
$role     = $_POST['role'];

// Check credentials based on the selected role
if ($role == 'admin') {
    // Query the admin table using the provided username and password
    $sql    = "SELECT * FROM admin WHERE username = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        // Admin credentials are valid — return success
        echo json_encode(['success' => true]);
    } else {
        // Admin credentials are invalid — return debug info for troubleshooting
        $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username, password FROM admin LIMIT 1"));
        echo json_encode([
            'success'      => false,
            'db_user'      => $check['username'],   // Stored username in DB
            'db_pass'      => $check['password'],   // Stored password in DB
            'entered'      => $email,               // What the user typed as username
            'entered_pass' => $password             // What the user typed as password
        ]);
    }
} else {
    // Query the residents table using the provided email and password
    $sql    = "SELECT * FROM residents WHERE email = '$email' AND password = '$password' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if ($user['is_approved'] == 1) {
            // Resident account is approved — return success
            echo json_encode(['success' => true]);
        } else {
            // Resident account exists but is not yet approved by admin
            echo json_encode(['success' => false, 'error' => 'not approved']);
        }
    } else {
        // No matching resident account found
        echo json_encode(['success' => false, 'error' => 'not found']);
    }
}
?>