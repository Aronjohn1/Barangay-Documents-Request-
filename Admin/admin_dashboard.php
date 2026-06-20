   <title>Dashboard</title>
<?php

// Include database configuration and start session
require_once '../database/config.php'; 

// Check if admin is logged in, redirect to login if not
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Count total number of registered residents
$total_residents = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM residents"));

// Count total number of document requests
$total_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests"));

// Count requests with 'Pending' status
$pending_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE status='Pending'"));

// Count requests with 'Processing' status
$processing_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE status='Processing'"));

// Count requests with 'Ready to Pick Up' status
$ready_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE status='Ready to Pick Up'"));

// Count requests with 'Completed' status
$completed_requests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM document_requests WHERE status='Completed'"));

// Include the admin header (navigation, meta tags, etc.)
include '../adminincludes/header.php';
?>

  <?php include 'styledash.php'; // Include dashboard-specific styles ?>


<div class="container-fluid">
    <div class="row">
        <?php include '../admin_sidebardash.php'; // Include the admin sidebar navigation ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- Dashboard Header: Title and Welcome Badge -->
            <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom" id="topBar">
                <div class="mb-3 mb-md-0">
                    <h4 class="fw-bold text-dark mb-0" id="dashTitle">Admin Dashboard</h4>
                    <p class="text-muted small mb-0">Overview of the barangay document system</p>
                </div>

                <!-- Display logged-in admin's name -->
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger px-3 py-2 shadow-sm">
                        <i class="fas fa-user-shield me-1"></i> Welcome, <?php echo $_SESSION['admin_name']; ?>
                    </span>
                </div>
            </div>

          
            <!-- Summary Cards Row: Shows counts of residents and request statuses -->
            <div class="row g-3 mb-4">
             
                <!-- Card: Total Residents -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-danger bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-users text-danger fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Total Residents</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $total_residents; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: Total Document Requests -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-file-invoice text-warning fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Total Requests</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $total_requests; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: Pending Requests -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-clock text-info fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Pending</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $pending_requests; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: Processing Requests -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-spinner text-primary fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Processing</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $processing_requests; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: Ready to Pick Up Requests -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary rounded-3 p-3 flex-shrink-0 shadow-sm">
                                    <i class="fas fa-box-open text-white fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Ready to Pick Up</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $ready_requests; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: Completed Requests -->
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Completed</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $completed_requests; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- End of Summary Cards Row -->

    
            <!-- Recent Document Requests Table -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Recent Document Requests</h5>
                        <p class="text-muted small mb-0">Latest 5 document requests</p>
                    </div>
                    <!-- Button to navigate to full requests page -->
                    <a href="admin_requests.php" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-eye me-1"></i> View All
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <!-- Table Headers -->
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase small text-muted fw-medium">Tracking #</th>
                                    <th class="py-3 text-uppercase small text-muted fw-medium">Resident</th>
                                    <th class="py-3 text-uppercase small text-muted fw-medium d-none d-md-table-cell">Document Type</th>
                                    <th class="py-3 text-uppercase small text-muted fw-medium">Status</th>
                                    <th class="py-3 text-uppercase small text-muted fw-medium d-none d-md-table-cell">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Fetch the 5 most recent document requests joined with resident info
                                $sql = "SELECT r.tracking_number, res.full_name, r.document_type, r.status, r.request_date 
                                        FROM document_requests r 
                                        JOIN residents res ON r.resident_id = res.id 
                                        ORDER BY r.request_date DESC LIMIT 5";
                                $result = mysqli_query($conn, $sql);

                                if (mysqli_num_rows($result) > 0) {
                                    // Loop through each request and display as a table row
                                    while ($row = mysqli_fetch_assoc($result)) {

                                        // Determine badge color based on request status
                                        $status_class = 'bg-secondary'; // Default
                                        if ($row['status'] == 'Pending') $status_class = 'bg-warning text-dark';
                                        elseif ($row['status'] == 'Processing') $status_class = 'bg-info text-dark';
                                        elseif ($row['status'] == 'Ready to Pick Up') $status_class = 'bg-info text-dark';
                                        elseif ($row['status'] == 'Completed') $status_class = 'bg-success';
                                        elseif ($row['status'] == 'Rejected') $status_class = 'bg-danger';

                                        // Output table row with tracking number, resident name, document type, status badge, and date
                                        echo "<tr>
                                            <td class='ps-4'>
                                                <span class='fw-bold text-danger'>{$row['tracking_number']}</span>
                                            </td>
                                            <td>
                                                <div class='d-flex align-items-center gap-2'>
                                                    <div class='bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0' style='width:32px;height:32px;'>
                                                        <i class='fas fa-user text-danger small'></i>
                                                    </div>
                                                    <span class='fw-medium'>{$row['full_name']}</span>
                                                </div>
                                            </td>
                                            <td class='d-none d-md-table-cell text-muted small'>{$row['document_type']}</td>
                                            <td><span class='badge $status_class'>{$row['status']}</span></td>
                                            <td class='d-none d-md-table-cell text-muted small'>" . date('M d, Y', strtotime($row['request_date'])) . "</td>
                                        </tr>";
                                    }
                                } else {
                                    // Show message if no requests found
                                    echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                            <i class='fas fa-inbox fs-3 d-block mb-2'></i>No requests found
                                          </td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- End of Recent Document Requests Table -->

        </main>
    </div>
</div>

<?php include '../adminincludes/footer.php'; // Include the admin footer ?>