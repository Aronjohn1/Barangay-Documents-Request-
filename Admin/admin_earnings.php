   <title>Eaarnings</title>

<?php

require_once '../database/config.php'; 


if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}


mysqli_query($conn, "UPDATE notifications SET is_read = 1 WHERE type = 'earnings' AND is_read = 0");


$total_earnings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM document_requests WHERE status = 'Completed'"))['total'] ?? 0;


$month_earnings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price) as total FROM document_requests WHERE status = 'Completed' AND MONTH(request_date) = MONTH(NOW()) AND YEAR(request_date) = YEAR(NOW())"))['total'] ?? 0;


$type_earnings = mysqli_query($conn, "SELECT document_type, COUNT(*) as count, SUM(price) as total FROM document_requests WHERE status = 'Completed' GROUP BY document_type");


$recent = mysqli_query($conn, "SELECT dr.*, r.full_name FROM document_requests dr JOIN residents r ON dr.resident_id = r.id WHERE dr.status = 'Completed' ORDER BY dr.updated_at DESC LIMIT 10");


include '../adminincludes/header.php';
?>

<?php include 'styledash.php';  ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../admin_sidebardash.php';  ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

     
            <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-center pb-3 mb-4 border-bottom" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">Earnings Tracking</h4>
                    <p class="text-muted small mb-0">Track barangay document request earnings</p>
                </div>
            </div>

           
            <div class="row g-3 mb-4">

           >
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-peso-sign text-success fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Total Earnings</p>
                                    <h3 class="fw-bold text-dark mb-0">₱<?php echo number_format($total_earnings, 2); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-danger bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-calendar text-danger fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">This Month</p>
                                    <h3 class="fw-bold text-dark mb-0">₱<?php echo number_format($month_earnings, 2); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                    <i class="fas fa-check-circle text-success fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-muted small mb-0">Completed Requests</p>
                                    <h3 class="fw-bold text-dark mb-0">
                                        <?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status = 'Completed'"))['total']; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 

            <div class="row g-4">

       
                <div class="col-12 col-md-5">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                <i class="fas fa-folder-open text-danger small"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Earnings by Document Type</h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;">Completed requests only</p>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-column gap-3">
                                <?php
                        
                                $prices_list = [
                                    'Barangay Clearance' => 50.00,
                                    'Certificate of Residency' => 30.00,
                                    'Indigency' => 0.00,
                                    'Business Clearance' => 100.00
                                ];

                         
                                mysqli_data_seek($type_earnings, 0);

                   
                                while ($row = mysqli_fetch_assoc($type_earnings)) {
                           
                                    $price = $prices_list[$row['document_type']] ?? 0;

                                    echo "
                                    <div class='d-flex align-items-center gap-3 bg-light rounded-3 p-3'>
                                        <div class='bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0'>
                                            <i class='fas fa-file-alt text-danger small'></i>
                                        </div>
                                        <div class='flex-grow-1'>
                                            <p class='fw-medium text-dark mb-0 small'>{$row['document_type']}</p>
                                            <p class='text-muted mb-0' style='font-size:0.75rem;'>{$row['count']} requests × ₱" . number_format($price, 2) . "</p>
                                        </div>
                                        <span class='fw-bold text-success'>₱" . number_format($row['total'], 2) . "</span>
                                    </div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-md-7">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom py-3 d-flex align-items-center gap-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                <i class="fas fa-history text-danger small"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Recent Completed Requests</h6>
                                <p class="text-muted mb-0" style="font-size:0.75rem;">Latest 10 completed requests</p>
                            </div>
                        </div>
                        <div class="card-body p-0">
                       
                            <div style="overflow-x: auto;">
                                <table class="table table-hover align-middle mb-0" style="min-width: 750px;">
                        
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4 py-3 text-uppercase small text-muted fw-medium">Resident</th>
                                            <th class="py-3 text-uppercase small text-muted fw-medium">Document</th>
                                            <th class="py-3 text-uppercase small text-muted fw-medium">Purpose</th>
                                            <th class="py-3 text-uppercase small text-muted fw-medium">Amount</th>
                                            <th class="py-3 text-uppercase small text-muted fw-medium">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($recent) > 0) {
                                        
                                            while ($row = mysqli_fetch_assoc($recent)) {

                                          
                                                $purpose_display = strlen($row['purpose']) > 40
                                                    ? htmlspecialchars(substr($row['purpose'], 0, 40)) . '...'
                                                    : htmlspecialchars($row['purpose']);

                                         
                                                echo "
                                                <tr>
                                                    <td class='ps-4'>
                                                        <div class='d-flex align-items-center gap-2'>
                                                            <div class='bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0' style='width:32px;height:32px;'>
                                                                <i class='fas fa-user text-danger small'></i>
                                                            </div>
                                                            <span class='fw-medium small'>{$row['full_name']}</span>
                                                        </div>
                                                    </td>
                                                    <td class='text-muted small'>{$row['document_type']}</td>
                                                    <td class='text-muted small' title='" . htmlspecialchars($row['purpose']) . "'>$purpose_display</td>
                                                    <td class='fw-bold text-success small'>₱" . number_format($row['price'], 2) . "</td>
                                                    <td class='text-muted small'>" . date('M d, Y', strtotime($row['updated_at'])) . "</td>
                                                </tr>";
                                            }
                                        } else {
                                    
                                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>
                                                    <i class='fas fa-inbox fs-3 d-block mb-2'></i>No completed requests yet
                                                  </td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 

        </main>
    </div>
</div>

<?php include '../adminincludes/footer.php'; // Include the admin footer ?>