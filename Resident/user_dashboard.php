   <title>Dashboard</title>

<?php
// Include database configuration and start session
require_once '../database/config.php'; 

// Check if resident is logged in, redirect to login page if not
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

// Get the logged-in resident's ID from the session
$user_id = $_SESSION['user_id'];

// Count total number of document requests made by this resident
$total_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE resident_id = '$user_id'"));

// Count requests with 'Pending' status for this resident
$pending_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE resident_id = '$user_id' AND status='Pending'"));

// Count requests with 'Completed' status for this resident
$completed_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE resident_id = '$user_id' AND status='Completed'"));

// Include the resident header (navigation, meta tags, etc.)
include '../residentincludes/header.php';
?>

<?php include 'styledash.php'; // Include dashboard-specific styles ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../user_sidebardash.php'; // Include the resident sidebar navigation ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- Page Header: Title and welcome badge -->
            <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Resident Dashboard</h4>
                    <p class="text-muted small mb-0">Manage your document requests</p>
                </div>
                <!-- Display the logged-in resident's name -->
                <div class="welcome-badge">
                    <i class="fas fa-user me-1"></i> Welcome, <?php echo $_SESSION['user_name']; ?>
                </div>
            </div>

            <div class="row g-4">

                <!-- Left Column: Latest Tracking Numbers -->
                <div class="col-12 col-lg-4">
                    <div class="tracking-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="fas fa-hashtag text-danger me-1"></i> Tracking Numbers
                                </h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;">Latest 5 requests</p>
                            </div>
                            <!-- Button to navigate to the new request page -->
                            <a href="user_request.php" class="btn btn-danger btn-sm rounded-pill px-3" style="font-size:0.78rem;">
                                <i class="fas fa-plus me-1"></i> New
                            </a>
                        </div>
                        <div class="p-0">
                            <?php
                            // Fetch the 5 most recent tracking numbers for this resident
                            $sql = "SELECT id, tracking_number FROM document_requests WHERE resident_id = '$user_id' ORDER BY request_date DESC LIMIT 5";
                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                $i = 1;
                                // Loop through and display each tracking number with an index
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<div class='tracking-row'>
                                        <span class='tracking-index'>#{$i}</span>
                                        <span class='tracking-badge'>{$row['tracking_number']}</span>
                                    </div>";
                                    $i++;
                                }
                            } else {
                                // Show empty state if no requests have been made yet
                                echo "<div class='empty-state'>
                                    <i class='fas fa-folder-open'></i>
                                    <p class='small mb-1'>No requests yet.</p>
                                    <a href='user_request.php' class='text-danger fw-bold small text-decoration-none'>Make your first request</a>
                                </div>";
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Summary Stat Cards -->
                <div class="col-12 col-lg-8">
                    <div class="row g-3 align-content-start">

                        <!-- Card: Total Requests -->
                        <div class="col-12 col-sm-4">
                            <div class="card stat-card">
                                <div class="card-body p-3 d-flex align-items-center gap-3">
                                    <div class="stat-icon" style="background:#fff8e1;">
                                        <i class="fas fa-file-invoice" style="color:#f59e0b;"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.78rem;">My Requests</p>
                                        <div class="stat-number text-dark"><?php echo $total_requests; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Pending Requests -->
                        <div class="col-12 col-sm-4">
                            <div class="card stat-card">
                                <div class="card-body p-3 d-flex align-items-center gap-3">
                                    <div class="stat-icon" style="background:#e0f7fa;">
                                        <i class="fas fa-clock" style="color:#0891b2;"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.78rem;">Pending</p>
                                        <div class="stat-number text-dark"><?php echo $pending_requests; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Completed Requests -->
                        <div class="col-12 col-sm-4">
                            <div class="card stat-card">
                                <div class="card-body p-3 d-flex align-items-center gap-3">
                                    <div class="stat-icon" style="background:#e8f5e9;">
                                        <i class="fas fa-check-circle" style="color:#16a34a;"></i>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-1" style="font-size:0.78rem;">Completed</p>
                                        <div class="stat-number text-dark"><?php echo $completed_requests; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    /* Custom styles placeholder */
</style>

<?php include '../residentincludes/footer.php'; // Include the resident footer ?>