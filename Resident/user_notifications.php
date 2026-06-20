   <title>Notifications</title>
<?php
// Include database configuration and start session
require_once '../database/config.php';

// Check if resident is logged in, redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Get the logged-in resident's ID from the session
$user_id = $_SESSION['user_id'];

// Mark all unread notifications as read when resident visits this page
mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE resident_id = '$user_id'");

// Fetch all notifications for this resident, ordered by latest first
$sql = "SELECT * FROM notifications WHERE resident_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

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
                    <h4 class="fw-bold text-dark mb-0">Notifications</h4>
                    <p class="text-muted small mb-0">Your request status updates</p>
                </div>
            </div>

            <!-- Notifications List Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                            <i class="fas fa-bell text-danger small"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">All Notifications</h6>
                            <!-- Display total number of notifications -->
                            <p class="text-muted mb-0" style="font-size:0.75rem;">
                                Total: <?php echo mysqli_num_rows($result); ?> notifications
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        // Reset result pointer to the beginning before looping
                        mysqli_data_seek($result, 0);

                        // Loop through each notification and display it
                        while ($row = mysqli_fetch_assoc($result)) {

                            // Format the notification timestamp to a readable date and time
                            $time_ago = date('M d, Y h:i A', strtotime($row['created_at']));

                            // Determine icon and color based on the status keyword in the message
                            $color = 'danger';
                            $icon = 'fa-bell';
                            if (strpos($row['message'], 'Completed') !== false) { $color = 'success'; $icon = 'fa-check-circle'; }
                            elseif (strpos($row['message'], 'Processing') !== false) { $color = 'info'; $icon = 'fa-spinner'; }
                            elseif (strpos($row['message'], 'Rejected') !== false) { $color = 'danger'; $icon = 'fa-times-circle'; }
                            elseif (strpos($row['message'], 'Pending') !== false) { $color = 'warning'; $icon = 'fa-clock'; }

                            // Output each notification row with icon, message, and timestamp
                            echo "
                            <div class='d-flex align-items-start gap-3 p-3 border-bottom'>
                                <div class='bg-{$color} bg-opacity-10 rounded-3 p-2 flex-shrink-0 mt-1'>
                                    <i class='fas {$icon} text-{$color}'></i>
                                </div>
                                <div class='flex-grow-1'>
                                    <p class='text-dark mb-0 small'>{$row['message']}</p>
                                    <p class='text-muted mb-0' style='font-size:0.75rem;'>
                                        <i class='fas fa-clock me-1'></i>{$time_ago}
                                    </p>
                                </div>
                            </div>";
                        }
                    } else {
                        // Show empty state if no notifications exist yet
                        echo "
                        <div class='text-center py-5 text-muted'>
                            <i class='fas fa-bell-slash fs-3 d-block mb-2'></i>
                            No notifications yet.
                        </div>";
                    }
                    ?>
                </div>
            </div>

        </main>
    </div>
</div>

<?php include '../residentincludes/footer.php'; // Include the resident footer ?>