<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$dbname = "barangay_db";

// Create connection using mysqli procedural style
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Session start if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Global constants
define('SITE_NAME', 'Barangay Document System');
define('PRIMARY_RED', '#B22222');
define('BG_BEIGE', '#F5F5DC');

// Helper functions
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function set_message($msg, $type = 'success') {
    $_SESSION['message'] = $msg;
    $_SESSION['message_type'] = $type;
}

function display_message() {
    if (isset($_SESSION['message'])) {
        $msg = $_SESSION['message'];
        $type = $_SESSION['message_type'];
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $msg . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}
?>
