<title>Requests</title>

<?php
require_once '../database/config.php'; 
require_once '../email_config.php';  

if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status'];
    $pickup_time = clean_input($_POST['pickup_time'] ?? '');         
    $pickup_date = clean_input($_POST['pickup_date'] ?? date('Y-m-d'));
    $sql = "SELECT dr.*, r.email, r.full_name, r.id as res_id
            FROM document_requests dr 
            JOIN residents r ON dr.resident_id = r.id 
            WHERE dr.id = '$request_id'";
    $result = mysqli_query($conn, $sql);
    $request = mysqli_fetch_assoc($result);

    if ($request['status'] == $new_status) {
        set_message("Status is already <b>$new_status</b>. No changes made.", "warning");
    } else {

        if ($new_status == 'Completed' && $request['payment_status'] == 'Unpaid') {
            $update = "UPDATE document_requests SET status = '$new_status', payment_status = 'Paid', amount_paid = '{$request['price']}' WHERE id = '$request_id'";
        } elseif (in_array($new_status, ['Pending', 'Processing', 'Ready to Pick Up'])) {
            $update = "UPDATE document_requests SET status = '$new_status', payment_status = 'Unpaid', amount_paid = '0' WHERE id = '$request_id'";
        } else {
            $update = "UPDATE document_requests SET status = '$new_status' WHERE id = '$request_id'";
        }

        if (mysqli_query($conn, $update)) {

            $res2 = mysqli_query($conn, "SELECT * FROM document_requests WHERE id = '$request_id'");
            $request = array_merge($request, mysqli_fetch_assoc($res2));

            $message = "Your request ({$request['tracking_number']}) for {$request['document_type']} is now <b>$new_status</b>.";
            $notify = "INSERT INTO notifications (resident_id, message, type, ref_id) VALUES ('{$request['resident_id']}', '$message', 'requests', '$request_id')";
            mysqli_query($conn, $notify);

            if ($new_status == 'Completed') {
                $earnings_message = "New completed: {$request['tracking_number']} - {$request['document_type']} - ₱" . number_format($request['price'], 2);
                $earnings_notify = "INSERT INTO notifications (resident_id, message, type, ref_id, is_read) VALUES (NULL, '$earnings_message', 'earnings', '$request_id', '0')";
                mysqli_query($conn, $earnings_notify);
            }



            if (in_array($new_status, ['Ready to Pick Up', 'Completed', 'Rejected'])) {

                $price          = $request['price'] > 0 ? '₱' . number_format($request['price'], 2) : 'FREE';
                $payment_status = $request['payment_status'] ?? 'Unpaid';
                $amount_paid    = $request['amount_paid'] > 0 ? '₱' . number_format($request['amount_paid'], 2) : '₱0.00';
                $site_url       = 'http://' . $_SERVER['HTTP_HOST'];
                $download_url   = $site_url . '/barangay_system/Admin/generate_document.php?id=' . $request_id . '&mode=download';
         $request_time        = date('h:i A');
$default_pickup_time = date('h:i A', strtotime('+2 hours'));
$default_pickup_date = date('F d, Y');

                $subject = "Document Request Update - Barangay Document System";


if ($new_status == 'Ready to Pick Up') {

  $formatted_pickup      = $pickup_time ? date('h:i A', strtotime($pickup_time)) : $default_pickup_time;
$formatted_pickup_date = $pickup_date ? date('F d, Y', strtotime($pickup_date)) : $default_pickup_date;
    // ✅ Use full_name_request if available
    $display_name = !empty($request['full_name_request']) ? $request['full_name_request'] : $request['full_name'];

    $body = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>

            <!-- Header -->
            <div style='background:#dc3545;padding:25px 20px;text-align:center;border-radius:8px 8px 0 0;'>
                <h2 style='color:white;margin:0;font-size:20px;'>Barangay Document System</h2>
                <p style='color:rgba(255,255,255,0.85);margin:5px 0 0 0;font-size:13px;'>Barangay Gonzales, Tubao, La Union</p>
            </div>

            <!-- Body -->
            <div style='background:#fff;padding:30px;border:1px solid #ddd;'>

                <p style='color:#333;font-size:15px;margin-bottom:20px;'>Good day, <b>{$display_name}</b>!</p>

                <p style='color:#555;font-size:14px;line-height:1.7;'>
                    Your requested <b>{$request['document_type']}</b> is now 
                    <b style='color:#0d6efd;'>READY FOR PICK-UP</b>.
                </p>

                <!-- Request Details -->
                <div style='background:#f8f9fa;border-left:4px solid #0d6efd;padding:15px;margin:20px 0;border-radius:4px;'>
                    <p style='margin:5px 0;font-size:13px;'><b>Tracking Number:</b> <span style='color:#dc3545;font-weight:bold;'>{$request['tracking_number']}</span></p>
                    <p style='margin:5px 0;font-size:13px;'><b>Document:</b> {$request['document_type']}</p>
                    <p style='margin:5px 0;font-size:13px;'><b>Name:</b> {$display_name}</p>
                    <p style='margin:5px 0;font-size:13px;'><b>Document Price:</b> {$price}</p>
                    <p style='margin:5px 0;font-size:13px;'><b>Payment Status:</b> {$payment_status}</p>
                </div>

                <!-- Pickup Schedule -->
                <div style='background:#fff3cd;border:1px solid #ffc107;padding:15px;border-radius:8px;margin:20px 0;'>
                    <p style='margin:0 0 10px 0;color:#856404;font-weight:bold;font-size:14px;'>
                        <span style='background:#ffc107;color:#000;padding:2px 6px;border-radius:4px;font-size:11px;margin-right:5px;'>SCHEDULE</span>
                        Pickup Schedule
                    </p>
                    <table style='width:100%;color:#856404;font-size:13px;'>
                        <tr>
                            <td style='padding:4px 0;width:50%;'><b>Pickup Date:</b></td>
                            <td><span style='color:#0d6efd;font-weight:bold;'>{$formatted_pickup_date}</span></td>
                        </tr>
                        <tr>
                            <td style='padding:4px 0;'><b>Expected Pickup Time:</b></td>
                            <td><span style='color:#0d6efd;font-weight:bold;'>{$formatted_pickup}</span></td>
                        </tr>
                    </table>
                </div>

                <!-- Instructions -->
                <p style='color:#555;font-size:14px;line-height:1.7;margin-top:15px;'>
                    You may now proceed to the <b>Barangay Office</b> to claim your document and settle the required payment.
                </p>

                <p style='color:#555;font-size:14px;line-height:1.7;'>
                    You can also track your request and view the generated document template by entering your tracking number in our system. You may print a copy for reference.
                </p>

                <!-- Important Notes -->
                <div style='background:#f8d7da;border:1px solid #f5c2c7;padding:15px;border-radius:8px;margin:20px 0;'>
                    <p style='margin:0 0 8px 0;color:#842029;font-weight:bold;font-size:13px;'>
                        <span style='background:#dc3545;color:white;padding:2px 6px;border-radius:4px;font-size:11px;margin-right:5px;'>PLEASE NOTE</span>
                        Important Reminders
                    </p>
                    <ul style='margin:0;padding-left:18px;color:#842029;font-size:13px;line-height:1.8;'>
                        <li>This document is <b>not yet valid</b> without the official seal and signature of the barangay.</li>
                        <li>Kindly bring a <b>valid ID</b> upon claiming.</li>
                        <li>Payment must be settled at the barangay before the document becomes valid.</li>
                    </ul>
                </div>

                <p style='color:#555;font-size:13px;line-height:1.7;'>
                    You will receive another email notification once your request has been marked as 
                    <b style='color:#198754;'>COMPLETED</b> after payment and validation.
                </p>

                <p style='color:#555;font-size:13px;margin-top:20px;'>
                    Thank you for using our Barangay Document Request System.
                </p>

                <p style='color:#333;font-size:13px;margin-top:15px;'>
                    Sincerely,<br>
                    <b>Barangay Office</b><br>
                    <span style='color:#777;'>Barangay Gonzales, Tubao, La Union</span>
                </p>

            </div>

            <!-- Footer -->
            <div style='background:#f8f9fa;padding:15px;text-align:center;border-radius:0 0 8px 8px;border:1px solid #ddd;border-top:none;'>
                <p style='color:#999;font-size:12px;margin:0;'>Barangay Gonzales, Tubao, La Union &nbsp;|&nbsp; Barangay Document Request System</p>
            </div>

        </div>
    ";
}
              
 elseif ($new_status == 'Completed') {
    $body = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
            <div style='background:#dc3545;padding:20px;text-align:center;border-radius:8px 8px 0 0;'>
                <h2 style='color:white;margin:0;'> Barangay Document System</h2>
            </div>
            <div style='background:#fff;padding:30px;border:1px solid #ddd;'>
                <h3 style='color:#333;'>Hello, {$request['full_name']}!</h3>
                <p style='color:#555;'>Your document request is now <b style='color:#198754;'>COMPLETED</b>.</p>
                <div style='background:#f8f9fa;border-left:1px solid #198754;padding:15px;margin:20px 0;border-radius:4px;'>
                    <p style='margin:5px 0;'><b>Tracking Number:</b> {$request['tracking_number']}</p>
                    <p style='margin:5px 0;'><b>Document Type:</b> {$request['document_type']}</p>
                    <p style='margin:5px 0;'><b>Status:</b> <span style='color:#198754;font-weight:bold;'>Completed</span></p>
                    <p style='margin:5px 0;'><b>Document Price:</b> {$price}</p>
                    <p style='margin:5px 0;'><b>Payment Status:</b> {$payment_status}</p>
                    <p style='margin:5px 0;'><b>Amount Paid:</b> {$amount_paid}</p>
                </div>
                <div style='background:#d1e7dd;border:1px solid #198754;padding:15px;border-radius:8px;margin:20px 0;'>
               <p style='margin:0;color:#0f5132;'>
    <span style='background:#198754;color:white;padding:2px 6px;border-radius:4px;font-size:11px;margin-right:5px;'>DONE</span>
    Your document is now <b>completed</b>!<br>
    Thank you for using the Barangay Document Request System.
</p>
                </div>
                <p style='color:#555;'>You can track your request by logging in to the system.</p>
            </div>
            <div style='background:#f8f9fa;padding:15px;text-align:center;border-radius:0 0 8px 8px;border:1px solid #ddd;border-top:none;'>
                <p style='color:#999;font-size:12px;margin:0;'>Barangay Gonzales, Tubao, La Union</p>
            </div>
        </div>
    ";
}
elseif ($new_status == 'Rejected') {
                    $body = "
                        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
                            <div style='background:#dc3545;padding:20px;text-align:center;border-radius:8px 8px 0 0;'>
                            <p style='margin:5px 0;'><b>Status:</b> 
    <span style='background:#dc3545;color:white;padding:2px 8px;border-radius:4px;font-size:11px;'>REJECTED</span>
</p>
                            </div>
                            <div style='background:#fff;padding:30px;border:1px solid #ddd;'>
                                <h3 style='color:#333;'>Hello, {$request['full_name']}!</h3>
                                <p style='color:#555;'>Your document request has been <b style='color:#dc3545;'>REJECTED</b>.</p>
                                <div style='background:#f8f9fa;border-left:1px solid #dc3545;padding:15px;margin:20px 0;border-radius:4px;'>
                                    <p style='margin:5px 0;'><b>Tracking Number:</b> {$request['tracking_number']}</p>
                                    <p style='margin:5px 0;'><b>Document Type:</b> {$request['document_type']}</p>
                                    <p style='margin:5px 0;'><b>Status:</b> <span style='color:#dc3545;font-weight:bold;'>Rejected</span></p>
                                </div>
                                <div style='background:#f8d7da;border:1px solid #dc3545;padding:15px;border-radius:8px;margin:20px 0;'>
                                    <p style='margin:0;color:#842029;'><p style='margin:5px 0;'><b>Status:</b> 
    <span style='background:#dc3545;color:white;padding:2px 8px;border-radius:4px;font-size:11px;'>REJECTED</span>
</p> Your request has been rejected.<br>Please visit the <b>Barangay Hall</b> for more information.</p>
                                </div>
                                <p style='color:#555;'>You can track your request by logging in to the system.</p>
                            </div>
                            <div style='background:#f8f9fa;padding:15px;text-align:center;border-radius:0 0 8px 8px;border:1px solid #ddd;border-top:none;'>
                                <p style='color:#999;font-size:12px;margin:0;'>Barangay Gonzales, Tubao, La Union</p>
                            </div>
                        </div>
                    ";
                }

                send_email($request['email'], $subject, $body);
            }

            set_message("Status updated to <b>$new_status</b> and resident notified!", "success");
        } else {
            set_message("Error updating status.", "danger");
        }
    }

    redirect('admin_requests.php');
}

include '../adminincludes/header.php';
?>

<?php include 'styledash.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../admin_sidebardash.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-center pb-3 mb-4 border-bottom" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">Document Request Management</h4>
                    <p class="text-muted small mb-0">Manage and update all document requests</p>
                </div>
            </div>

            <?php display_message(); ?>

            <?php
            //  Fetch all requests grouped by document type
            $all_requests = [];
            $sql_all = "SELECT dr.*, r.full_name 
                        FROM document_requests dr 
                        JOIN residents r ON dr.resident_id = r.id 
                        ORDER BY dr.request_date DESC";
            $result_all = mysqli_query($conn, $sql_all);
            while ($row = mysqli_fetch_assoc($result_all)) {
                $all_requests[$row['document_type']][] = $row;
            }

            //  Document type configs
            $doc_types = [
                'Barangay Clearance' => [
                    'icon'    => 'fa-file-alt',
                    'color'   => 'danger',
                    'columns' => ['Tracking #', 'Resident', 'Purpose', 'Age', 'Civil Status', 'Payment', 'Status', 'Action'],
                ],
                'Certificate of Residency' => [
                    'icon'    => 'fa-home',
                    'color'   => 'primary',
                    'columns' => ['Tracking #', 'Resident', 'Purpose', 'Years of Residency', 'Payment', 'Status', 'Action'],
                ],
                'Indigency' => [
                    'icon'    => 'fa-hands-helping',
                    'color'   => 'warning',
                    'columns' => ['Tracking #', 'Resident', 'Purpose', 'Additional Info', 'Payment', 'Status', 'Action'],
                ],
            ];

            $requests = []; // for modals

            foreach ($doc_types as $doc_type => $config):
                $rows = $all_requests[$doc_type] ?? [];
                foreach ($rows as $r) $requests[] = $r;
            ?>

            <!--  Table per document type -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-<?php echo $config['color']; ?> bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                            <i class="fas <?php echo $config['icon']; ?> text-<?php echo $config['color']; ?> small"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0"><?php echo $doc_type; ?></h6>
                            <p class="text-muted mb-0" style="font-size:0.75rem;"><?php echo count($rows); ?> request(s)</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
                        <table class="table table-hover align-middle mb-0" style="min-width:900px;">
                            <thead class="table-light">
                                <tr>
                                    <?php foreach ($config['columns'] as $col): ?>
                                    <th class="ps-3 py-3 text-uppercase small text-muted fw-medium"><?php echo $col; ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="<?php echo count($config['columns']); ?>" class="text-center py-5 text-muted">
                                        <i class="fas fa-inbox fs-3 d-block mb-2"></i>No <?php echo $doc_type; ?> requests found
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($rows as $row):
                                    $status_class = 'bg-secondary';
                                    $text_class   = '';
                                    if ($row['status'] == 'Pending')          { $status_class = 'bg-warning'; $text_class = 'text-dark'; }
                                    elseif ($row['status'] == 'Processing')   { $status_class = 'bg-info';    $text_class = 'text-dark'; }
                                    elseif ($row['status'] == 'Ready to Pick Up') { $status_class = 'bg-primary'; }
                                    elseif ($row['status'] == 'Completed')    { $status_class = 'bg-success'; }
                                    elseif ($row['status'] == 'Rejected')     { $status_class = 'bg-danger'; }

                                    $payment_status = $row['payment_status'] ?? 'Unpaid';
                                    $payment_class  = $payment_status == 'Paid' ? 'bg-success' : 'bg-warning text-dark';
                                    $payment_icon   = $payment_status == 'Paid' ? 'fa-check-circle' : 'fa-clock';
                                    $print_allowed  = in_array($row['status'], ['Ready to Pick Up', 'Completed']);
                                ?>
                                <tr>
                                    <!-- Tracking # -->
                                    <td class="ps-3">
                                        <span class="fw-bold text-danger small"><?php echo $row['tracking_number']; ?></span>
                                    </td>

                                    <!-- Resident -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;">
                                                <i class="fas fa-user text-danger small"></i>
                                            </div>
                                            <span class="fw-medium small"><?php echo $row['full_name']; ?></span>
                                        </div>
                                    </td>

                                    <!-- Purpose -->
                                    <td class="text-muted small" style="max-width:130px;">
                                        <span class="text-truncate d-block"><?php echo $row['purpose']; ?></span>
                                    </td>

                                    <!-- Extra column based on document type -->
                                    <?php if ($doc_type == 'Barangay Clearance'): ?>
                                    <td class="text-muted small"><?php echo $row['age'] ?? '—'; ?></td>
                                    <td class="text-muted small"><?php echo $row['civil_status'] ?? '—'; ?></td>

                                    <?php elseif ($doc_type == 'Certificate of Residency'): ?>
                                    <td class="text-muted small"><?php echo $row['years_of_residency'] ?? '—'; ?> yr(s)</td>

                                    <?php elseif ($doc_type == 'Indigency'): ?>
                                    <td class="text-muted small" style="max-width:130px;">
                                        <span class="text-truncate d-block"><?php echo $row['extra_info'] ?? '—'; ?></span>
                                    </td>
                                    <?php endif; ?>

                                    <!-- Payment -->
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge <?php echo $payment_class; ?>">
                                                <i class="fas <?php echo $payment_icon; ?> me-1"></i><?php echo $payment_status; ?>
                                            </span>
                                            <?php if ($payment_status == 'Paid'): ?>
                                            <span class="text-success fw-bold" style="font-size:0.7rem;">₱<?php echo number_format($row['amount_paid'], 2); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        <span class="badge <?php echo $status_class; ?> <?php echo $text_class; ?>"><?php echo $row['status']; ?></span>
                                    </td>

                                    <!-- Action -->
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <?php if ($print_allowed): ?>
                                            <a href="generate_document.php?id=<?php echo $row['id']; ?>&mode=print"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-success rounded-2">
                                                <i class="fas fa-print me-1"></i>Print
                                            </a>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-outline-primary rounded-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#statusModal<?php echo $row['id']; ?>">
                                                <i class="fas fa-edit me-1"></i>Update
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>

            <!-- Modals for all requests -->
            <?php foreach ($requests as $row): ?>
            <div class="modal fade" id="statusModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="admin_requests.php" method="POST">
                        <div class="modal-content border-0 shadow rounded-4">

                            <div class="modal-header border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                        <i class="fas fa-edit text-danger small"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">Update Request Status</h6>
                                        <p class="text-muted mb-0" style="font-size:0.75rem;"><?php echo $row['tracking_number']; ?></p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>


                            <div class="modal-body p-4">
    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">

    <!-- Request Info Summary -->
    <div class="bg-light rounded-3 p-3 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-user text-danger small"></i>
            <span class="small fw-medium"><?php echo $row['full_name']; ?></span>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-file-alt text-danger small"></i>
            <span class="small text-muted"><?php echo $row['document_type']; ?></span>
        </div>

        <?php if ($row['document_type'] == 'Barangay Clearance'): ?>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-user-circle text-info small"></i>
            <span class="small text-muted">Age: <b><?php echo $row['age'] ?? '—'; ?></b> &nbsp;|&nbsp; Civil Status: <b><?php echo $row['civil_status'] ?? '—'; ?></b></span>
        </div>
        <?php elseif ($row['document_type'] == 'Certificate of Residency'): ?>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-calendar text-info small"></i>
            <span class="small text-muted">Years of Residency: <b><?php echo $row['years_of_residency'] ?? '—'; ?></b></span>
        </div>
        <?php elseif ($row['document_type'] == 'Indigency'): ?>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-info-circle text-info small"></i>
            <span class="small text-muted">Additional Info: <b><?php echo $row['extra_info'] ?? '—'; ?></b></span>
        </div>
        <?php endif; ?>

        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-tag text-success small"></i>
            <span class="small text-muted">Price: <span class="fw-bold text-success"><?php echo $row['price'] > 0 ? '₱' . number_format($row['price'], 2) : 'FREE'; ?></span></span>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fas fa-money-bill text-success small"></i>
            <span class="small text-muted">Payment:
                <?php
                $ps = $row['payment_status'] ?? 'Unpaid';
                $pc = $ps == 'Paid' ? 'success' : 'warning';
                echo "<span class='badge bg-{$pc} ms-1'>{$ps}</span>";
                if ($ps == 'Paid') echo "<span class='small text-success ms-1 fw-bold'>₱" . number_format($row['amount_paid'], 2) . " paid</span>";
                ?>
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-info-circle text-danger small"></i>
            <span class="small text-muted">Current Status:
                <?php
                $c = 'secondary';
                if ($row['status'] == 'Pending')          $c = 'warning';
                if ($row['status'] == 'Processing')       $c = 'info';
                if ($row['status'] == 'Ready to Pick Up') $c = 'primary';
                if ($row['status'] == 'Completed')        $c = 'success';
                if ($row['status'] == 'Rejected')         $c = 'danger';
                echo "<span class='badge bg-{$c} ms-1'>{$row['status']}</span>";
                ?>
            </span>
        </div>
    </div>

    <!-- Status Dropdown -->
    <div class="mb-3">
        <label class="form-label fw-medium text-dark small text-uppercase">Change Status To</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-exchange-alt text-muted"></i>
            </span>
            <select name="status" id="statusSelect<?php echo $row['id']; ?>" 
                    class="form-select border-start-0" required
                    onchange="togglePickupFields(<?php echo $row['id']; ?>, this.value)">
                <option value="Pending" <?php echo ($row['status'] == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                <option value="Processing" <?php echo ($row['status'] == 'Processing' ? 'selected' : ''); ?>>Processing</option>
                <option value="Ready to Pick Up" <?php echo ($row['status'] == 'Ready to Pick Up' ? 'selected' : ''); ?>>Ready to Pick Up</option>
                <option value="Completed" <?php echo ($row['status'] == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                <option value="Rejected" <?php echo ($row['status'] == 'Rejected' ? 'selected' : ''); ?>>Rejected</option>
            </select>
        </div>
    </div>
<!-- Pickup Fields -->
    <div id="pickupFields<?php echo $row['id']; ?>" class="<?php echo $row['status'] == 'Ready to Pick Up' ? '' : 'd-none'; ?>">
        <div class="card border-0 bg-warning bg-opacity-10 rounded-3 p-3 mb-3">
            <p class="fw-bold text-dark small text-uppercase mb-3">
                <i class="fas fa-clock text-warning me-1"></i> Pickup Schedule
            </p>
            <!-- Pickup Date -->
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small text-uppercase">Pickup Date</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-calendar text-muted"></i>
                    </span>
                    <input type="date" name="pickup_date" id="pickupDate<?php echo $row['id']; ?>"
                           class="form-control border-start-0"
                           value="<?php echo date('Y-m-d'); ?>">
                </div>
                <p class="text-muted small mt-1">Set the expected date for resident to pick up.</p>
            </div>
            <!-- Expected Pickup Time -->
            <div class="mb-0">
                <label class="form-label fw-medium text-dark small text-uppercase">Expected Pickup Time</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-clock text-muted"></i>
                    </span>
                    <input type="time" name="pickup_time" id="pickupTime<?php echo $row['id']; ?>"
                           class="form-control border-start-0"
                           value="<?php echo date('H:i', strtotime('+2 hours')); ?>">
                </div>
                <p class="text-muted small mt-1">Set the expected time for resident to pick up.</p>
            </div>
        </div>
    </div>

    <!-- Alert -->
    <div class="alert bg-danger bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mb-0">
        <i class="fas fa-info-circle text-danger flex-shrink-0"></i>
        <span class="small text-danger">Status update will reflect immediately on the resident's dashboard.</span>
    </div>

</div> <!-- end modal-body -->                     

                            <div class="modal-footer border-top">
                                <button type="button" class="btn btn-outline-danger rounded-3" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </button>
                                <button type="submit" name="update_status" class="btn btn-outline-primary rounded-3">
                                    <i class="fas fa-save me-1"></i> Update Status
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
<script>
function togglePickupFields(id, value) {
    const fields = document.getElementById('pickupFields' + id);
    if (value === 'Ready to Pick Up') {
        fields.classList.remove('d-none');
    } else {
        fields.classList.add('d-none');
    }
}
</script>
        </main>

    </div>
</div>

<?php include '../adminincludes/footer.php'; ?>