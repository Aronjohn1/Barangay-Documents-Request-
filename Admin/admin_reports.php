<title>Reports</title>

<?php
require_once '../database/config.php';

if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// ✅ Get filter — default is daily
$filter = $_GET['filter'] ?? 'daily';

if ($filter == 'daily') {
    $date_condition = "DATE(request_date) = CURDATE()";
    $filter_label   = "Daily Report — " . date('F d, Y');
} elseif ($filter == 'weekly') {
    $date_condition = "YEARWEEK(request_date, 1) = YEARWEEK(CURDATE(), 1)";
    $filter_label   = "Weekly Report — " . date('F d', strtotime('monday this week')) . ' to ' . date('F d, Y', strtotime('sunday this week'));
} else {
    $date_condition = "MONTH(request_date) = MONTH(NOW()) AND YEAR(request_date) = YEAR(NOW())";
    $filter_label   = "Monthly Report — " . date('F Y');
}

// ✅ Summary Stats
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE $date_condition"))['total'] ?? 0;
$completed      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status='Completed' AND $date_condition"))['total'] ?? 0;
$pending        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status='Pending' AND $date_condition"))['total'] ?? 0;
$processing     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status='Processing' AND $date_condition"))['total'] ?? 0;
$ready          = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status='Ready to Pick Up' AND $date_condition"))['total'] ?? 0;
$rejected       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status='Rejected' AND $date_condition"))['total'] ?? 0;
$total_earnings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM document_requests WHERE status='Completed' AND $date_condition"))['total'] ?? 0;

// ✅ Requests list
$requests_result = mysqli_query($conn, "
    SELECT dr.*, r.full_name 
    FROM document_requests dr 
    JOIN residents r ON dr.resident_id = r.id 
    WHERE $date_condition 
    ORDER BY dr.request_date DESC
");

include '../adminincludes/header.php';
?>

<?php include 'styledash.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../admin_sidebardash.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- Top Bar -->
            <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-center pb-3 mb-4 border-bottom d-print-none" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">System Reports</h4>
                    <p class="text-muted small mb-0">Generate Daily, Weekly, Monthly Reports</p>
                </div>
                <!-- ✅ Print Button -->
                <button onclick="window.print()" class="btn btn-danger rounded-3">
                    <i class="fas fa-print me-2"></i> Print Report
                </button>
            </div>

            <!-- ✅ Filter Buttons -->
            <div class="d-flex gap-2 mb-4 d-print-none">
                <a href="?filter=daily" class="btn <?php echo $filter == 'daily' ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-3">
                    <i class="fas fa-calendar-day me-1"></i> Daily
                </a>
                <a href="?filter=weekly" class="btn <?php echo $filter == 'weekly' ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-3">
                    <i class="fas fa-calendar-week me-1"></i> Weekly
                </a>
                <a href="?filter=monthly" class="btn <?php echo $filter == 'monthly' ? 'btn-danger' : 'btn-outline-danger'; ?> rounded-3">
                    <i class="fas fa-calendar-alt me-1"></i> Monthly
                </a>
            </div>

            <!-- ✅ PRINT AREA START -->
            <div id="printArea">

                <!-- Print Header (only visible when printing) -->
                <div class="d-none d-print-block text-center mb-4">
                    <img src="../images/logo.webp" style="width:80px;height:80px;border-radius:50%;object-fit:cover;" alt="Logo">
                    <h4 class="fw-bold text-dark mt-2 mb-0">BARANGAY GONZALES</h4>
                    <p class="text-muted small mb-0">Tubao, La Union</p>
                    <hr>
                    <h5 class="fw-bold"><?php echo $filter_label; ?></h5>
                    <p class="text-muted small">Printed on: <?php echo date('F d, Y h:i A'); ?></p>
                </div>

                <!-- ✅ PART 1: Detailed Records Table -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                <i class="fas fa-list text-danger small"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Detailed Request Records</h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;"><?php echo $filter_label; ?></p>
                            </div>
                        </div>
                        <span class="badge bg-danger rounded-pill px-3"><?php echo $total_requests; ?> requests</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3 text-uppercase small text-muted fw-medium">Date</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Tracking #</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Name</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Document</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Status</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($requests_result) > 0) {
                                        while ($row = mysqli_fetch_assoc($requests_result)) {
                                            $s = $row['status'];
                                            $c = 'secondary';
                                            if ($s == 'Pending')          { $c = 'warning'; }
                                            elseif ($s == 'Processing')   { $c = 'info'; }
                                            elseif ($s == 'Ready to Pick Up') { $c = 'primary'; }
                                            elseif ($s == 'Completed')    { $c = 'success'; }
                                            elseif ($s == 'Rejected')     { $c = 'danger'; }

                                            echo "
                                            <tr>
                                                <td class='ps-4 text-muted small'>" . date('M d, Y', strtotime($row['request_date'])) . "</td>
                                                <td>
                                                    <span class='fw-bold text-danger small'>{$row['tracking_number']}</span>
                                                </td>
                                                <td>
                                                    <div class='d-flex align-items-center gap-2'>
                                                        <div class='bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0' style='width:32px;height:32px;'>
                                                            <i class='fas fa-user text-danger small'></i>
                                                        </div>
                                                        <span class='fw-medium small'>{$row['full_name']}</span>
                                                    </div>
                                                </td>
                                                <td class='text-muted small'>{$row['document_type']}</td>
                                                <td><span class='badge bg-{$c}'>{$row['status']}</span></td>
                                                <td class='fw-bold small " . ($row['price'] > 0 ? 'text-success' : 'text-muted') . "'>
                                                    " . ($row['price'] > 0 ? '₱' . number_format($row['price'], 2) : 'FREE') . "
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>
                                                <i class='fas fa-inbox fs-3 d-block mb-2'></i>No requests found for this period.
                                              </td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ✅ PART 2: Summary Section -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
                        <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                            <i class="fas fa-chart-pie text-danger small"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Summary</h6>
                            <p class="text-muted mb-0" style="font-size:0.75rem;"><?php echo $filter_label; ?></p>
                        </div>
                    </div>
                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-6 col-md-4">
                                <div class="bg-light rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Total Requests</p>
                                    <h3 class="fw-bold text-dark mb-0"><?php echo $total_requests; ?></h3>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Completed</p>
                                    <h3 class="fw-bold text-success mb-0"><?php echo $completed; ?></h3>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Pending</p>
                                    <h3 class="fw-bold text-warning mb-0"><?php echo $pending; ?></h3>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Processing</p>
                                    <h3 class="fw-bold text-info mb-0"><?php echo $processing; ?></h3>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="bg-primary bg-opacity-10 rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Ready to Pick Up</p>
                                    <h3 class="fw-bold text-primary mb-0"><?php echo $ready; ?></h3>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="bg-danger bg-opacity-10 rounded-3 p-3 text-center">
                                    <p class="text-muted small text-uppercase fw-medium mb-1">Rejected</p>
                                    <h3 class="fw-bold text-danger mb-0"><?php echo $rejected; ?></h3>
                                </div>
                            </div>

                        </div>

                        <!-- ✅ Total Earnings — highlighted -->
                        <div class="mt-3 bg-success bg-opacity-10 rounded-3 p-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-peso-sign text-success fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small text-uppercase fw-medium mb-0">Total Earnings</p>
                                    <p class="text-muted small mb-0">From completed requests only</p>
                                </div>
                            </div>
                            <h2 class="fw-bold text-success mb-0">₱<?php echo number_format($total_earnings, 2); ?></h2>
                        </div>

                    </div>
                </div>

            </div>
            <!-- ✅ PRINT AREA END -->

        </main>
    </div>
</div>

<!-- ✅ Print Styles -->
<style>
@media print {
    .d-print-none  { display: none !important; }
    .d-print-block { display: block !important; }
    #printArea     { padding: 10px; }
    .card          { border: 1px solid #ddd !important; box-shadow: none !important; margin-bottom: 20px; }
    .badge         { border: 1px solid #ccc; }
    body           { background: white !important; }
    .sidebar, nav  { display: none !important; }
}
</style>

<?php include '../adminincludes/footer.php'; ?>
