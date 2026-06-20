<?php
require_once '../database/config.php'; 
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$tracking_result = null;

if (isset($_POST['track'])) {
    $tracking_number = clean_input($_POST['tracking_number']);
    $stmt = $conn->prepare("SELECT * FROM document_requests WHERE tracking_number = ? AND resident_id = ?");
    $stmt->bind_param("si", $tracking_number, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $tracking_result = $result->fetch_assoc();
    } else {
        set_message("Tracking number not found in your records.", "danger");
    }
    $stmt->close();
}

include '../residentincludes/header.php';
?>
<?php include 'styledash.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../user_sidebardash.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="dashboard-header d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                <div>
                    <h4 class="fw-bold text-dark mb-0">Track Request</h4>
                    <p class="text-muted small mb-0">Monitor your document request status</p>
                </div>
            </div>

            <?php display_message(); ?>

            <div class="row g-4">

                <!-- LEFT: Search + History -->
                <div class="col-12 col-lg-5">
                    
                    <!-- Search Card -->
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2 flex-shrink-0">
                                <i class="fas fa-search-location text-danger"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Enter Tracking Number</h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;">Format: BRGY-XXXXXXXX</p>
                            </div>
                        </div>
                        <form action="user_track.php" method="POST">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-hashtag text-muted"></i>
                                </span>
                                <input type="text" name="tracking_number" 
                                       class="form-control border-start-0 ps-0 border-end-0 text-uppercase"
                                       placeholder="e.g. BRGY-XXXXXXXX"
                                       value="<?php echo isset($_POST['tracking_number']) ? htmlspecialchars($_POST['tracking_number']) : ''; ?>"
                                       required>
                                <button class="btn btn-danger px-3" type="submit" name="track">
                                    <i class="fas fa-search me-1"></i> Track
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Recent History -->
                    <?php if ($tracking_result || isset($_POST['track'])): ?>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4">
                        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                <i class="fas fa-history text-danger small"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Recent Tracking History</h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;">Your latest 5 requests</p>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php
                            $sql = "SELECT * FROM document_requests WHERE resident_id = '$user_id' ORDER BY updated_at DESC LIMIT 5";
                            $result = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $s = $row['status'];
                                    $c = 'secondary';
                                    if ($s == 'Pending')          $c = 'warning';
                                    if ($s == 'Processing')       $c = 'info';
                                    if ($s == 'Ready to Pick Up') $c = 'primary';
                                    if ($s == 'Completed')        $c = 'success';
                                    if ($s == 'Rejected')         $c = 'danger';

                                    echo "
                                    <div class='d-flex align-items-start gap-3 p-3 border-bottom'>
                                        <div class='bg-danger bg-opacity-10 rounded-3 p-2 flex-shrink-0'>
                                            <i class='fas fa-file-alt text-danger'></i>
                                        </div>
                                        <div class='flex-grow-1'>
                                            <div class='d-flex justify-content-between align-items-center'>
                                                <p class='fw-bold text-danger mb-0 small'>{$row['tracking_number']}</p>
                                                <small class='text-muted'>" . date('M d', strtotime($row['updated_at'])) . "</small>
                                            </div>
                                            <p class='text-muted mb-1' style='font-size:0.75rem;'>{$row['document_type']}</p>
                                            <span class='badge bg-$c'>{$row['status']}</span>
                                        </div>
                                    </div>";
                                }
                            } else {
                                echo "<div class='text-center py-5 text-muted'>
                                        <i class='fas fa-inbox fs-3 d-block mb-2'></i>
                                        No tracking history yet.
                                      </div>";
                            }
                            ?>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

                <!-- RIGHT: Tracking Result -->
                <?php if ($tracking_result): ?>
                <?php
                $status = $tracking_result['status'];
                $color  = 'secondary';
                $icon   = 'fa-circle';
                if ($status == 'Pending')          { $color = 'warning'; $icon = 'fa-clock'; }
                if ($status == 'Processing')       { $color = 'info';    $icon = 'fa-spinner'; }
                if ($status == 'Ready to Pick Up') { $color = 'primary'; $icon = 'fa-box-open'; }
                if ($status == 'Completed')        { $color = 'success'; $icon = 'fa-check-circle'; }
                if ($status == 'Rejected')         { $color = 'danger';  $icon = 'fa-times-circle'; }

                $res_sql    = "SELECT * FROM residents WHERE id = '$user_id'";
                $res_result = mysqli_query($conn, $res_sql);
                $resident   = mysqli_fetch_assoc($res_result);

                //  Show download only for Ready to Pick Up and Completed
                $show_download = in_array($status, ['Ready to Pick Up', 'Completed']);
                ?>
                <div class="col-12 col-lg-7">

                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

                        <!-- Card Header -->
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-danger bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-file-alt text-danger fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0">Tracking Information</h5>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($tracking_result['tracking_number']); ?></p>
                                </div>
                            </div>
                            <!-- Download button — Ready to Pick Up (no seal) or Completed -->
                        <?php if ($show_download): ?>
<a href="../Admin/generate_document.php?id=<?php echo $tracking_result['id']; ?>&mode=<?php echo $status == 'Completed' ? 'download' : 'print'; ?>"
   target="_blank"
   class="btn btn-<?php echo $status == 'Completed' ? 'success' : 'primary'; ?> rounded-3 btn-sm">
    <i class="fas fa-<?php echo $status == 'Completed' ? 'download' : 'eye'; ?> me-1"></i>
    <?php echo $status == 'Completed' ? 'Download PDF' : 'Preview Document'; ?>
</a>
<?php endif; ?>
                        </div>

                        <div class="d-flex flex-column gap-3">

                            <!-- Document Type -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-file-alt text-danger small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Document Type</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['document_type']); ?></p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-<?php echo $color; ?> bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas <?php echo $icon; ?> text-<?php echo $color; ?> small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Current Status</p>
                                    <span class="badge bg-<?php echo $color; ?> px-3 py-1"><?php echo $status; ?></span>
                                </div>
                            </div>

                            <!-- Purpose -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-pen text-danger small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Purpose</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['purpose']); ?></p>
                                </div>
                            </div>

                            <!-- Full Name on document -->
                            <?php if (!empty($tracking_result['full_name_request'])): ?>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-primary bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-user text-primary small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Full Name (on document)</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['full_name_request']); ?></p>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!--  Sitio / Place -->
                            <?php if (!empty($tracking_result['sitio'])): ?>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-primary bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-primary small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Sitio / Place</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['sitio']); ?></p>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Extra info based on document type -->
                            <?php if ($tracking_result['document_type'] == 'Barangay Clearance'): ?>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-info bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-user text-info small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Age</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['age'] ?? '—'); ?> years old</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-info bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-heart text-info small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Civil Status</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['civil_status'] ?? '—'); ?></p>
                                </div>
                            </div>

                            <?php elseif ($tracking_result['document_type'] == 'Certificate of Residency'): ?>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-info bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-calendar-alt text-info small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Years of Residency</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['years_of_residency'] ?? '—'); ?> year(s)</p>
                                </div>
                            </div>

                            <?php elseif ($tracking_result['document_type'] == 'Indigency'): ?>
                            <?php if (!empty($tracking_result['extra_info'])): ?>
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-info bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-info-circle text-info small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Additional Information</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo htmlspecialchars($tracking_result['extra_info']); ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>

                            <!-- Price -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-success bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-tag text-success small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Document Price</p>
                                    <p class="fw-bold text-success mb-0 small">
                                        <?php echo $tracking_result['price'] > 0 ? '₱' . number_format($tracking_result['price'], 2) : 'FREE'; ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Payment Status -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-<?php echo ($tracking_result['payment_status'] ?? 'Unpaid') == 'Paid' ? 'success' : 'warning'; ?> bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas <?php echo ($tracking_result['payment_status'] ?? 'Unpaid') == 'Paid' ? 'fa-check-circle text-success' : 'fa-clock text-warning'; ?> small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Payment Status</p>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge <?php echo ($tracking_result['payment_status'] ?? 'Unpaid') == 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?> px-3 py-1">
                                            <?php echo $tracking_result['payment_status'] ?? 'Unpaid'; ?>
                                        </span>
                                        <?php if (($tracking_result['payment_status'] ?? 'Unpaid') == 'Paid'): ?>
                                        <span class="small text-success fw-medium">
                                            ₱<?php echo number_format($tracking_result['amount_paid'], 2); ?> paid
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Last Updated -->
                            <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-3">
                                <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                    <i class="fas fa-calendar text-danger small"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Last Updated</p>
                                    <p class="fw-semibold text-dark mb-0 small"><?php echo date('M d, Y h:i A', strtotime($tracking_result['updated_at'])); ?></p>
                                </div>
                            </div>

                        </div>

                        <!-- Status Progress Timeline -->
                        <div class="mt-4">
                            <p class="text-muted small text-uppercase fw-medium mb-2">Request Progress</p>
                            <div class="d-flex justify-content-between align-items-center text-center gap-1">

                                <div class="d-flex flex-column align-items-center gap-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center <?php echo in_array($status, ['Pending','Processing','Ready to Pick Up','Completed']) ? 'bg-danger text-white' : 'bg-light text-muted'; ?>" style="width:36px;height:36px;">
                                        <i class="fas fa-clock small"></i>
                                    </div>
                                    <span style="font-size:0.65rem;" class="<?php echo in_array($status, ['Pending','Processing','Ready to Pick Up','Completed']) ? 'text-danger fw-bold' : 'text-muted'; ?>">Pending</span>
                                </div>

                                <div class="flex-grow-1 border-top border-2 <?php echo in_array($status, ['Processing','Ready to Pick Up','Completed']) ? 'border-danger' : 'border-secondary'; ?> mb-3"></div>

                                <div class="d-flex flex-column align-items-center gap-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center <?php echo in_array($status, ['Processing','Ready to Pick Up','Completed']) ? 'bg-danger text-white' : 'bg-light text-muted'; ?>" style="width:36px;height:36px;">
                                        <i class="fas fa-spinner small"></i>
                                    </div>
                                    <span style="font-size:0.65rem;" class="<?php echo in_array($status, ['Processing','Ready to Pick Up','Completed']) ? 'text-danger fw-bold' : 'text-muted'; ?>">Processing</span>
                                </div>

                                <div class="flex-grow-1 border-top border-2 <?php echo in_array($status, ['Ready to Pick Up','Completed']) ? 'border-danger' : 'border-secondary'; ?> mb-3"></div>

                                <div class="d-flex flex-column align-items-center gap-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center <?php echo in_array($status, ['Ready to Pick Up','Completed']) ? 'bg-danger text-white' : 'bg-light text-muted'; ?>" style="width:36px;height:36px;">
                                        <i class="fas fa-box-open small"></i>
                                    </div>
                                    <span style="font-size:0.65rem;" class="<?php echo in_array($status, ['Ready to Pick Up','Completed']) ? 'text-danger fw-bold' : 'text-muted'; ?>">Ready</span>
                                </div>

                                <div class="flex-grow-1 border-top border-2 <?php echo $status == 'Completed' ? 'border-danger' : 'border-secondary'; ?> mb-3"></div>

                                <div class="d-flex flex-column align-items-center gap-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center <?php echo $status == 'Completed' ? 'bg-danger text-white' : 'bg-light text-muted'; ?>" style="width:36px;height:36px;">
                                        <i class="fas fa-check small"></i>
                                    </div>
                                    <span style="font-size:0.65rem;" class="<?php echo $status == 'Completed' ? 'text-danger fw-bold' : 'text-muted'; ?>">Completed</span>
                                </div>

                            </div>
                        </div>

                        <!-- Notices -->
                        <?php if ($status == 'Ready to Pick Up'): ?>
                        <div class="alert bg-primary bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mt-3 mb-0">
                            <i class="fas fa-info-circle text-primary flex-shrink-0"></i>
                            <span class="small text-primary">Your document is <b>ready to pick up</b> at the Barangay Hall. You can preview the document using the button above.</span>
                        </div>
                        <?php endif; ?>

                        <?php if ($status == 'Completed'): ?>
                        <div class="alert bg-success bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mt-3 mb-0">
                            <i class="fas fa-check-circle text-success flex-shrink-0"></i>
                            <span class="small text-success">Your document is <b>completed</b>! You can download the PDF using the button above.</span>
                        </div>
                        <?php endif; ?>

                        <?php if ($status == 'Rejected'): ?>
                        <div class="alert bg-danger bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mt-3 mb-0">
                            <i class="fas fa-times-circle text-danger flex-shrink-0"></i>
                            <span class="small text-danger">Your request has been <b>rejected</b>. Please visit the Barangay Hall for more information.</span>
                        </div>
                        <?php endif; ?>

                    </div>

                </div>
                <?php endif; ?>

            </div>
        </main>
    </div>
</div>

<?php include '../residentincludes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
});
</script>