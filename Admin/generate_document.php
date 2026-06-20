<?php
require_once '../database/config.php';

$is_admin    = isset($_SESSION['admin_id']);
$is_resident = isset($_SESSION['user_id']);

if (!$is_admin && !$is_resident) {
    redirect('login.php');
}

$request_id = intval($_GET['id'] ?? 0);
$mode       = $_GET['mode'] ?? 'download';

if (!$request_id) die("Invalid request.");

$sql    = "SELECT dr.*, r.full_name, r.address, r.email, r.contact FROM document_requests dr JOIN residents r ON dr.resident_id = r.id WHERE dr.id = '$request_id'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) die("Request not found.");

$req = mysqli_fetch_assoc($result);

if ($is_resident && !$is_admin) {
    if ($req['resident_id'] != $_SESSION['user_id']) die("Access denied.");
    if (!in_array($req['status'], ['Ready to Pick Up', 'Completed'])) die("Document is not yet ready.");
    //  Resident NEVER gets seal — no matter what status
    $sealed = '0';
} elseif ($is_admin) {
    if (!in_array($req['status'], ['Ready to Pick Up', 'Completed'])) die("Document is not ready for printing yet.");
    //  Admin ALWAYS gets seal
    $sealed = '1';
} else {
    $sealed = '0';
}

//  Use full_name_request if available, fallback to profile full_name
$full_name = htmlspecialchars(!empty($req['full_name_request']) ? $req['full_name_request'] : $req['full_name']);
$address            = htmlspecialchars($req['address']);
$purpose            = htmlspecialchars($req['purpose']);
$document_type      = $req['document_type'];
$tracking           = $req['tracking_number'];
$extra_info         = htmlspecialchars($req['extra_info'] ?? '');
$years_of_residency = htmlspecialchars($req['years_of_residency'] ?? '');
$age                = htmlspecialchars($req['age'] ?? '');
$civil_status       = htmlspecialchars($req['civil_status'] ?? '');

$day                = date('d');
$month              = date('F');
$year               = date('Y');

if ($document_type == 'Barangay Clearance') {
    $doc_title         = 'BARANGAY CLEARANCE';
    $age_text          = $age ? "<strong>$age</strong>" : "_____";
    $civil_status_text = $civil_status ? "<strong>$civil_status</strong>" : "_____";
    $doc_body          = "
        <p>This is to certify that <strong>$full_name</strong>, 
        $age_text years of age, $civil_status_text, 
        residing at <strong>$address</strong>, is a resident of this barangay.</p>
        <p>This further certifies that the above-named individual has no derogatory 
        record filed in this barangay.</p>
        <p>Issued this <strong>$day</strong> day of <strong>$month</strong>, 
        <strong>$year</strong> at Barangay Gonzales, Tubao, La Union for the purpose of 
        <strong>$purpose</strong>.</p>
    ";
} elseif ($document_type == 'Certificate of Residency') {
    $doc_title  = 'CERTIFICATE OF RESIDENCY';
    $years_text = $years_of_residency ? "<strong>$years_of_residency</strong>" : "_____";
    $doc_body   = "
        <p>This is to certify that <strong>$full_name</strong>, residing at 
        <strong>$address</strong>, is a bonafide resident of this barangay for 
        $years_text year(s).</p>
        <p>This certification is issued upon request for the purpose of 
        <strong>$purpose</strong>.</p>
        <p>Issued this <strong>$day</strong> day of <strong>$month</strong>, 
        <strong>$year</strong> at Barangay Gonzales, Tubao, La Union.</p>
    ";
} elseif ($document_type == 'Indigency') {
    $doc_title  = 'CERTIFICATE OF INDIGENCY';
    $extra_text = $extra_info ? "<p>Additional Information: <strong>$extra_info</strong></p>" : '';
    $doc_body   = "
        <p>This is to certify that <strong>$full_name</strong>, residing at 
        <strong>$address</strong>, is one of the indigent residents of this barangay.</p>
        <p>This certification is issued upon request for the purpose of 
        <strong>$purpose</strong>.</p>
        $extra_text
        <p>Issued this <strong>$day</strong> day of <strong>$month</strong>, 
        <strong>$year</strong> at Barangay Gonzales, Tubao, La Union.</p>
    ";
} else {
    die("Unknown document type.");
}

$logo_path   = __DIR__ . '/../images/logo.webp';
$logo_base64 = '';
if (file_exists($logo_path)) {
    $logo_data   = file_get_contents($logo_path);
    $logo_base64 = 'data:image/webp;base64,' . base64_encode($logo_data);
}

$seal_label = $document_type == 'Barangay Clearance'        ? 'BARANGAY CLEARANCE'
            : ($document_type == 'Certificate of Residency'  ? 'CERT. OF RESIDENCY'
            : 'CERT. OF INDIGENCY');
$html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: "Times New Roman", serif;
    font-size: 12pt;
    color: #000;
    padding: 50px 70px;
    background: #fff;
}

/* HEADER */
.header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 15px;
    margin-bottom: 20px;
    position: relative;
}

.header img {
    position: absolute;
    left: 0;
    top: 0;
    width: 80px;
}

.header .small {
    font-size: 10pt;
}

.header .title {
    font-size: 18pt;
    font-weight: bold;
    letter-spacing: 1px;
}

/* TITLE */
.doc-title {
    text-align: center;
    font-size: 15pt;
    font-weight: bold;
    text-decoration: underline;
    margin-top: 20px;
    letter-spacing: 2px;
}

.to-whom {
    margin-top: 10px;
    font-weight: bold;
}

/* BODY */
.body-content {
    margin-top: 20px;
    text-align: justify;
    line-height: 2;
}

.body-content p {
    text-indent: 50px;
    margin-bottom: 15px;
}

/* SIGNATURE */
.signature-section {
    margin-top: 70px;
    display: flex;
    justify-content: space-between;
}

.sig-box {
    width: 40%;
    text-align: center;
}

.sig-line {
    border-top: 1px solid #000;
    margin-top: 40px;
}

.sig-name {
    font-weight: bold;
    margin-top: 5px;
}

.sig-title {
    font-size: 10pt;
    font-style: italic;
}

/*  REALISTIC DRY SEAL */
.seal {
    position: absolute;
    left: 80px;
    bottom: 120px;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 3px solid rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    transform: rotate(-15deg);
    opacity: 0.7;
}

.seal-inner {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    border: 2px dashed rgba(0,0,0,0.6);
    text-align: center;
    font-size: 8pt;
    font-weight: bold;
    display: flex;
    flex-direction: column;
    justify-content: center;
    line-height: 1.3;
}
@media print {
    body { padding: 40px; }

    /* Hide browser print */
    @page {
        margin: 0;
        size: A4;
    }

    body {
        padding: 40px 60px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
</head>

<body>
<div class="document-wrapper">

<div class="header">
    ' . ($logo_base64 ? '<img src="' . $logo_base64 . '">' : '') . '
    <div class="small">Republic of the Philippines</div>
    <div class="small">Province of La Union</div>
    <div class="small">Municipality of Tubao</div>
    <div class="title">BARANGAY GONZALES</div>
</div>

<div class="doc-title">' . $doc_title . '</div>
<div class="to-whom">TO WHOM IT MAY CONCERN:</div>

<div class="body-content">
' . $doc_body . '
</div>

<div class="signature-section">

    <!-- Barangay Captain -->
    <div class="sig-box">
        <div class="sig-label">Signature</div>
        <div class="sig-line"></div>
        <div class="sig-name">EMMANUEL D. ASPURIA</div>
        <div class="sig-title">Barangay Captain</div>
    </div>

     <div class="sig-box">
        <div class="sig-label">Signature</div>
        <div class="sig-line"></div>
        <div class="sig-name">MARILYN SELGA</div>
        <div class="sig-title">Barangay Secretary</div>
    </div>

</div>

' . ($sealed == '1' ? '
<!--  DRY SEAL — only when Completed or Admin print -->
<div class="seal">
    <div class="seal-inner">
        BARANGAY<br>
        GONZALES<br><br>
        ' . $seal_label . '<br><br>
        NOT VALID<br>WITHOUT<br>DRY SEAL
    </div>
</div>
   </div>
' : '') . '

</div> <!-- end document-wrapper -->
</body>




</html>';

$filename = strtolower(str_replace(' ', '_', $document_type)) . '_' . $tracking . '.pdf';
$tmp_html = sys_get_temp_dir() . '/doc_' . $tracking . '.html';
$tmp_pdf  = sys_get_temp_dir() . '/doc_' . $tracking . '.pdf';
file_put_contents($tmp_html, $html);

$cmd = "wkhtmltopdf --quiet --page-size A4 --margin-top 15 --margin-bottom 15 --margin-left 20 --margin-right 20 '$tmp_html' '$tmp_pdf' 2>/dev/null";
exec($cmd, $output, $return_code);

if ($return_code === 0 && file_exists($tmp_pdf)) {
    if ($mode == 'download') {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
    } else {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $filename . '"');
    }
    header('Content-Length: ' . filesize($tmp_pdf));
    readfile($tmp_pdf);
    unlink($tmp_html);
    unlink($tmp_pdf);
    exit;
}

unlink($tmp_html);

if ($mode == 'print') {
    echo $html . '<script>window.onload = function(){ window.print(); }</script>';
} else {
    echo $html . '
  <div style="position:fixed;bottom:20px;right:20px;z-index:9999;text-align:right;" class="no-print">
    <p style="font-size:11px;color:#666;margin-bottom:5px;background:white;padding:4px 8px;border-radius:4px;box-shadow:0 1px 4px rgba(0,0,0,0.1);">
        Tip: Uncheck <b>Headers and footers</b> in print dialog
    </p>
    <button onclick="window.print()" style="background:#198754;color:white;border:none;padding:10px 20px;border-radius:8px;cursor:pointer;font-size:14px;font-family:Arial,sans-serif;box-shadow:0 2px 8px rgba(0,0,0,0.2);">
        Print / Save as PDF
    </button>
</div>
    <style>@media print { .no-print { display:none !important; } }</style>
    <script>
        window.onload = function() {
            setTimeout(function() { window.print(); }, 800);
        };
    </script>';
}
?>
