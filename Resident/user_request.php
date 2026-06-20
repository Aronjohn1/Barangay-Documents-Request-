<?php
require_once '../database/config.php'; 
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id']; 

$res_sql    = "SELECT * FROM residents WHERE id = '$user_id'";
$res_result = mysqli_query($conn, $res_sql);
$resident   = mysqli_fetch_assoc($res_result);

if (isset($_POST['submit_request'])) {
    $document_type      = clean_input($_POST['document_type']);
    $purpose            = clean_input($_POST['purpose']);
    $full_name_request  = clean_input($_POST['full_name_request'] ?? '');
    $years_of_residency = clean_input($_POST['years_of_residency'] ?? '');
    $extra_info         = clean_input($_POST['extra_info'] ?? '');
    $age                = intval($_POST['age'] ?? 0);
    $civil_status       = clean_input($_POST['civil_status'] ?? '');
    $sitio              = clean_input($_POST['sitio'] ?? '');

    $tracking_number = "BRGY-" . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));

    $prices = [
        'Barangay Clearance'       => 50.00,
        'Certificate of Residency' => 30.00,
        'Indigency'                => 20.00,
    ];
    $price = $prices[$document_type] ?? 0.00;

    $sql = "INSERT INTO document_requests 
            (resident_id, tracking_number, document_type, purpose, price, extra_info, years_of_residency, age, civil_status, sitio, full_name_request) 
            VALUES ('$user_id', '$tracking_number', '$document_type', '$purpose', '$price', '$extra_info', '$years_of_residency', '$age', '$civil_status', '$sitio', '$full_name_request')";

  if (mysqli_query($conn, $sql)) {
    set_message("Request submitted! Tracking Number: <b>$tracking_number</b>", "success");
    redirect('user_dashboard.php');
} else {
    //  Show actual error for debugging
    set_message("Error: " . mysqli_error($conn) . "<br>SQL: " . $sql, "danger");
}
}

include '../residentincludes/header.php';
?>

<?php include 'styledash.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../user_sidebardash.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="dashboard-header d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">Request Document</h4>
                    <p class="text-muted small mb-0">Submit a new document request</p>
                </div>
            </div>

            <?php display_message(); ?>

            <div class="row g-4">

                <!-- LEFT: Form -->
                <div class="col-12 col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 flex-shrink-0">
                                <i class="fas fa-file-signature text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-0">Document Request Form</h5>
                                <p class="text-muted small mb-0">Fill in all required fields</p>
                            </div>
                        </div>

                        <form id="requestForm" action="user_request.php" method="POST" class="needs-validation" novalidate>

    <input type="hidden" name="submit_request" value="1">
                            <!-- Document Type -->
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Document Type</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-file-alt text-muted"></i>
                                    </span>
                                    <select name="document_type" id="documentType" class="form-select border-start-0" required onchange="updateFormFields()">
                                        <option value="" selected disabled>Select document...</option>
                                        <option value="Barangay Clearance">Barangay Clearance — ₱50.00</option>
                                        <option value="Certificate of Residency">Certificate of Residency — ₱30.00</option>
                                        <option value="Indigency">Indigency — ₱20.00</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Price Display -->
                            <div id="priceDisplay" class="d-none mb-3">
                                <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-success bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                                            <i class="fas fa-tag text-success"></i>
                                        </div>
                                        <div>
                                            <p class="text-muted mb-0" style="font-size:0.75rem;">Document Price</p>
                                            <p class="fw-bold text-dark mb-0 small" id="priceText">₱0.00</p>
                                        </div>
                                    </div>
                                    <h4 class="fw-bold text-success mb-0" id="priceBig">₱0.00</h4>
                                </div>
                            </div>

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text" name="full_name_request" id="fullNameField"
                                           class="form-control border-start-0 ps-0"
                                           placeholder="Enter your full name"
                                           value="<?php echo htmlspecialchars($resident['full_name']); ?>"
                                           required>
                                </div>
                                <p class="text-muted small mt-1">Enter your full name as it will appear on the document.</p>
                            </div>

                            <!-- Purpose -->
                            <div class="mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Purpose</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 align-items-start pt-2">
                                        <i class="fas fa-pen text-muted"></i>
                                    </span>
                                    <textarea name="purpose" id="purposeField" class="form-control border-start-0 ps-0" rows="3" required placeholder="State your purpose for requesting this document"></textarea>
                                </div>
                            </div>

                            <!-- Sitio / Place -->
                            <div id="fieldSitio" class="d-none mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Sitio / Place</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-map-marker-alt text-muted"></i>
                                    </span>
                                    <input type="text" name="sitio" id="sitioField"
                                           class="form-control border-start-0 ps-0"
                                           placeholder="e.g. Sitio Mabini, Brgy. Gonzales">
                                </div>
                                <p class="text-muted small mt-1">Enter your specific sitio or place within the barangay.</p>
                            </div>

                            <!-- Barangay Clearance: Age + Civil Status -->
                            <div id="fieldClearance" class="d-none">
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-medium text-dark small text-uppercase">Age</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fas fa-user text-muted"></i>
                                            </span>
                                            <input type="number" name="age" id="ageField"
                                                   class="form-control border-start-0 ps-0"
                                                   placeholder="e.g. 25" min="1" max="120">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-medium text-dark small text-uppercase">Civil Status</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fas fa-heart text-muted"></i>
                                            </span>
                                            <select name="civil_status" id="civilStatus" class="form-select border-start-0">
                                                <option value="" disabled selected>Select status...</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Widowed">Widowed</option>
                                                <option value="Separated">Separated</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Certificate of Residency: Years of Residency -->
                            <div id="fieldResidency" class="d-none mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Years of Residency</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-calendar text-muted"></i>
                                    </span>
                                    <input type="number" name="years_of_residency" id="yearsOfResidency"
                                           class="form-control border-start-0 ps-0"
                                           placeholder="e.g. 5" min="1" max="100">
                                </div>
                                <p class="text-muted small mt-1">How many years have you been residing in the barangay?</p>
                            </div>

                            <!-- Indigency: Extra info -->
                            <div id="fieldIndigency" class="d-none mb-3">
                                <label class="form-label fw-medium text-dark small text-uppercase">Additional Information</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 align-items-start pt-2">
                                        <i class="fas fa-info-circle text-muted"></i>
                                    </span>
                                    <textarea name="extra_info" id="extraInfo"
                                              class="form-control border-start-0 ps-0" rows="2"
                                              placeholder="e.g. For hospital assistance, scholarship, etc."></textarea>
                                </div>
                                <p class="text-muted small mt-1">Please provide additional details about your indigency request.</p>
                            </div>

                            <!-- Notice -->
                            <div class="alert bg-danger bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mt-3 mb-3">
                                <i class="fas fa-info-circle text-danger flex-shrink-0"></i>
                                <span class="small text-danger">Payment is collected upon <strong>pickup</strong> of your document.</span>
                            </div>

                            <hr class="my-3">

                            <div class="d-grid">
                                <button type="button" id="reviewBtn" class="btn btn-danger btn-lg py-2 fw-medium" disabled onclick="showReviewModal()">
                                    <i class="fas fa-eye me-2"></i> Review & Submit
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- RIGHT -->
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="bg-danger bg-opacity-10 rounded-3 p-2 flex-shrink-0">
                                <i class="fas fa-info-circle text-danger"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-0">Instructions</h6>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle flex-shrink-0 bg-danger" id="badge1" style="width:28px;height:28px;line-height:18px;font-size:0.8rem;">1</span>
                                <div>
                                    <p class="fw-semibold text-dark mb-0 small" id="step1title">Select Document Type</p>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Choose the type of document you need.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle flex-shrink-0 bg-secondary" id="badge2" style="width:28px;height:28px;line-height:18px;font-size:0.8rem;">2</span>
                                <div>
                                    <p class="fw-semibold text-muted mb-0 small" id="step2title">Fill in Required Info</p>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Fill in your purpose and required fields.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle flex-shrink-0 bg-secondary" id="badge3" style="width:28px;height:28px;line-height:18px;font-size:0.8rem;">3</span>
                                <div>
                                    <p class="fw-semibold text-muted mb-0 small" id="step3title">Review & Submit</p>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Review your info before submitting.</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-circle flex-shrink-0 bg-secondary" id="badge4" style="width:28px;height:28px;line-height:18px;font-size:0.8rem;">4</span>
                                <div>
                                    <p class="fw-semibold text-muted mb-0 small" id="step4title">Get Tracking Number</p>
                                    <p class="text-muted mb-0" style="font-size:0.75rem;">Use your tracking number to monitor request.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted small">Progress</span>
                                <span class="text-danger small fw-bold" id="progressLabel">0%</span>
                            </div>
                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar bg-danger" id="progressBar" role="progressbar" style="width:0%;transition:width 0.4s ease;"></div>
                            </div>
                        </div>
                    </div>

                   
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
                        <i class="fas fa-eye text-danger small"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Review Your Request</h6>
                        <p class="text-muted mb-0" style="font-size:0.75rem;">Please review before submitting</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="bg-light rounded-3 p-3 mb-3">
                    <p class="fw-bold text-dark small text-uppercase mb-2">
                        <i class="fas fa-file-alt text-danger me-1"></i> Request Details
                    </p>
                    <div class="row g-2">

                        <!--  Full Name -->
                        <div class="col-6">
                            <p class="text-muted small mb-0">Full Name</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_fullname">—</p>
                        </div>

                        <!-- Document Type -->
                        <div class="col-6">
                            <p class="text-muted small mb-0">Document Type</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_doctype">—</p>
                        </div>

                        <!-- Price -->
                        <div class="col-6 mt-2">
                            <p class="text-muted small mb-0">Price</p>
                            <p class="fw-semibold text-success small mb-0" id="review_price">—</p>
                        </div>

                        <!-- Sitio -->
                        <div class="col-6 mt-2">
                            <p class="text-muted small mb-0">Sitio / Place</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_sitio">—</p>
                        </div>

                        <!-- Purpose -->
                        <div class="col-12 mt-2">
                            <p class="text-muted small mb-0">Purpose</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_purpose">—</p>
                        </div>

                        <!-- Clearance specific -->
                        <div class="col-6 mt-2 d-none" id="review_age_box">
                            <p class="text-muted small mb-0">Age</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_age">—</p>
                        </div>
                        <div class="col-6 mt-2 d-none" id="review_civil_box">
                            <p class="text-muted small mb-0">Civil Status</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_civil">—</p>
                        </div>

                        <!-- Residency specific -->
                        <div class="col-6 mt-2 d-none" id="review_years_box">
                            <p class="text-muted small mb-0">Years of Residency</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_years">—</p>
                        </div>

                        <!-- Indigency specific -->
                        <div class="col-12 mt-2 d-none" id="review_extra_box">
                            <p class="text-muted small mb-0">Additional Info</p>
                            <p class="fw-semibold text-dark small mb-0" id="review_extra">—</p>
                        </div>

                    </div>
                </div>

                <div class="alert bg-warning bg-opacity-10 border-0 rounded-3 d-flex align-items-center gap-2 mb-0">
                    <i class="fas fa-exclamation-triangle text-warning flex-shrink-0"></i>
                    <span class="small text-warning">Please make sure all information is correct before submitting. You cannot edit after submission.</span>
                </div>
            </div>

            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">
                    <i class="fas fa-arrow-left me-1"></i> Back to Edit
                </button>
                <button type="button" class="btn btn-danger rounded-3" onclick="confirmSubmit()">
                    <i class="fas fa-paper-plane me-1"></i> Confirm & Submit
                </button>
            </div>
        </div>
    </div>
</div>

<?php include '../residentincludes/footer.php'; ?>

<script>
const prices = {
    'Barangay Clearance':       50.00,
    'Certificate of Residency': 30.00,
    'Indigency':                20.00,
};

function updateFormFields() {
    const docType = document.getElementById('documentType').value;
    const price   = prices[docType] ?? 0;

    if (docType) {
        document.getElementById('priceDisplay').classList.remove('d-none');
        document.getElementById('priceText').textContent = '₱' + price.toFixed(2);
        document.getElementById('priceBig').textContent  = '₱' + price.toFixed(2);
    } else {
        document.getElementById('priceDisplay').classList.add('d-none');
    }

    document.getElementById('fieldClearance').classList.add('d-none');
    document.getElementById('fieldResidency').classList.add('d-none');
    document.getElementById('fieldIndigency').classList.add('d-none');
    document.getElementById('fieldSitio').classList.add('d-none');

    document.getElementById('yearsOfResidency').removeAttribute('required');
    document.getElementById('ageField').removeAttribute('required');
    document.getElementById('civilStatus').removeAttribute('required');

    if (docType === 'Barangay Clearance') {
        document.getElementById('fieldClearance').classList.remove('d-none');
        document.getElementById('fieldSitio').classList.remove('d-none');
        document.getElementById('ageField').setAttribute('required', 'required');
        document.getElementById('civilStatus').setAttribute('required', 'required');
    } else if (docType === 'Certificate of Residency') {
        document.getElementById('fieldResidency').classList.remove('d-none');
        document.getElementById('fieldSitio').classList.remove('d-none');
        document.getElementById('yearsOfResidency').setAttribute('required', 'required');
    } else if (docType === 'Indigency') {
        document.getElementById('fieldIndigency').classList.remove('d-none');
        document.getElementById('fieldSitio').classList.remove('d-none');
    }

    updateSteps();
}

function updateSteps() {
    const docType = document.getElementById('documentType').value;
    const purpose = document.getElementById('purposeField').value.trim();

    let step = 0;
    if (docType) step = 1;
    if (docType && purpose.length > 3) step = 2;

    for (let i = 1; i <= 4; i++) {
        document.getElementById('badge' + i).className = 'badge rounded-circle flex-shrink-0 bg-secondary';
        document.getElementById('badge' + i).innerHTML = i;
        document.getElementById('step' + i + 'title').className = 'fw-semibold text-muted mb-0 small';
    }

    for (let i = 1; i <= step; i++) {
        const badge = document.getElementById('badge' + i);
        badge.className = 'badge rounded-circle flex-shrink-0 bg-success';
        badge.innerHTML = '<i class="fas fa-check" style="font-size:0.6rem;"></i>';
        document.getElementById('step' + i + 'title').className = 'fw-semibold text-success mb-0 small';
    }

    const activeStep = step + 1;
    if (activeStep <= 3) {
        document.getElementById('badge' + activeStep).className = 'badge rounded-circle flex-shrink-0 bg-danger';
        document.getElementById('step' + activeStep + 'title').className = 'fw-semibold text-dark mb-0 small';
    }

    const progressMap = { 0: 0, 1: 33, 2: 66 };
    const pct = progressMap[step] ?? 0;
    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressLabel').textContent = pct + '%';

    document.getElementById('reviewBtn').disabled = !(docType && purpose.length > 3);
}

function showReviewModal() {
    const docType  = document.getElementById('documentType').value;
    const purpose  = document.getElementById('purposeField').value;
    const sitio    = document.getElementById('sitioField').value;
    const fullName = document.getElementById('fullNameField').value; 
    const price    = prices[docType] ?? 0;

    document.getElementById('review_doctype').textContent   = docType || '—';
    document.getElementById('review_price').textContent     = '₱' + price.toFixed(2);
    document.getElementById('review_purpose').textContent   = purpose || '—';
    document.getElementById('review_sitio').textContent     = sitio || '—';
    document.getElementById('review_fullname').textContent  = fullName || '—'; 
    

    // Hide all specific boxes
    document.getElementById('review_age_box').classList.add('d-none');
    document.getElementById('review_civil_box').classList.add('d-none');
    document.getElementById('review_years_box').classList.add('d-none');
    document.getElementById('review_extra_box').classList.add('d-none');

    if (docType === 'Barangay Clearance') {
        document.getElementById('review_age').textContent   = document.getElementById('ageField').value || '—';
        document.getElementById('review_civil').textContent = document.getElementById('civilStatus').value || '—';
        document.getElementById('review_age_box').classList.remove('d-none');
        document.getElementById('review_civil_box').classList.remove('d-none');
    } else if (docType === 'Certificate of Residency') {
        document.getElementById('review_years').textContent = document.getElementById('yearsOfResidency').value || '—';
        document.getElementById('review_years_box').classList.remove('d-none');
    } else if (docType === 'Indigency') {
        document.getElementById('review_extra').textContent = document.getElementById('extraInfo').value || '—';
        document.getElementById('review_extra_box').classList.remove('d-none');
    }

    const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
    modal.show();
}

function confirmSubmit() {
    document.getElementById('progressBar').style.width = '100%';
    document.getElementById('progressLabel').textContent = '100%';
    for (let i = 1; i <= 4; i++) {
        const badge = document.getElementById('badge' + i);
        badge.className = 'badge rounded-circle flex-shrink-0 bg-success';
        badge.innerHTML = '<i class="fas fa-check" style="font-size:0.6rem;"></i>';
        document.getElementById('step' + i + 'title').className = 'fw-semibold text-success mb-0 small';
    }
    document.getElementById('requestForm').submit();
}

document.getElementById('purposeField').addEventListener('input', updateSteps);
updateSteps();
</script>