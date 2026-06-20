<?php
// Count total pending document requests (shown as badge on sidebar)
$unread_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM document_requests WHERE status = 'Pending'"))['total'] ?? 0;

// Count residents that are neither approved nor rejected (pending approval)
$unread_residents = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM residents WHERE is_approved = 0 AND is_rejected = 0"))['total'] ?? 0;

// Count unread earnings notifications
$new_earnings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notifications WHERE type = 'earnings' AND is_read = 0"))['total'] ?? 0;
?>

<!-- Dark overlay background shown when sidebar is open on mobile -->
<div id="sidebarOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index: 9998;"></div>

<!-- Mobile toggle button to open/close the sidebar -->
<div class="d-flex justify-content-end align-items-center p-3 d-md-none">
    <button class="btn btn-outline-danger" type="button" id="baricon" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
        <i class="fas fa-bars"></i>
        <!-- Show a red dot indicator if there are pending requests or unapproved residents -->
        <?php if ($unread_requests > 0 || $unread_residents > 0): ?>
            <span class="position-absolute top-0 end-0 translate-middle badge rounded-pill bg-danger" style="font-size:0.55rem;">●</span>
        <?php endif; ?>
    </button>
</div>

<!-- Sidebar Navigation Menu -->
<div class="collapse d-md-block sidebar p-0 position-fixed position-md-relative top-0 start-0 vh-100 bg-light shadow col-md-3 col-lg-2" id="sidebarMenu" style="z-index: 9999; overflow-y: auto;">
    <div class="pt-3">

        <!-- Sidebar Header with title and close button (mobile only) -->
        <div class="d-flex align-items-center justify-content-between px-3 mb-2">
            <h5 class="text-primary-red fw-bold mb-0">ADMIN PANEL</h5>
            <button class="btn btn-sm btn-outline-danger d-md-none" type="button" id="closeBtn" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <hr>

        <ul class="nav flex-column">

            <!-- Dashboard link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Admin/admin_dashboard.php' ? 'active' : ''; ?>" href="../Admin/admin_dashboard.php">
                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                </a>
            </li>

            <!-- Document Requests link with pending count badge -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Admin/admin_requests.php' ? 'active' : ''; ?>" href="../Admin/admin_requests.php">
                    <i class="fas fa-file-alt me-1"></i> Document Requests
                    <!-- Show badge with count if there are pending requests -->
                    <?php if ($unread_requests > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-1"><?php echo $unread_requests; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Residents link with unapproved count badge -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Admin/admin_residents.php' ? 'active' : ''; ?>" href="../Admin/admin_residents.php">
                    <i class="fas fa-users me-1"></i> Residents
                    <!-- Show badge with count if there are residents pending approval -->
                    <?php if ($unread_residents > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-1"><?php echo $unread_residents; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Earnings link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Admin/admin_earnings.php' ? 'active' : ''; ?>" href="../Admin/admin_earnings.php">
                    <i class="fas fa-peso-sign me-1"></i> Earnings
                </a>
            </li>

            <!-- Reports link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Admin/admin_reports.php' ? 'active' : ''; ?>" href="../Admin/admin_reports.php">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </li>

            <!-- Logout link -->
            <li class="nav-item mt-5">
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </li>

        </ul>
    </div>
</div>

<script>
    const sidebarMenu = document.getElementById('sidebarMenu');
    const baricon     = document.getElementById('baricon');
    const overlay     = document.getElementById('sidebarOverlay');

    // When sidebar opens on mobile: hide the toggle button and show the dark overlay
    sidebarMenu.addEventListener('show.bs.collapse', function () {
        baricon.style.display = 'none';
        overlay.classList.remove('d-none');
    });

    // When sidebar closes on mobile: show the toggle button again and hide the overlay
    sidebarMenu.addEventListener('hide.bs.collapse', function () {
        baricon.style.display = 'block';
        overlay.classList.add('d-none');
    });

    // Close the sidebar when the dark overlay is clicked
    overlay.addEventListener('click', function () {
        const bsCollapse = bootstrap.Collapse.getInstance(sidebarMenu);
        bsCollapse.hide();
    });
</script>