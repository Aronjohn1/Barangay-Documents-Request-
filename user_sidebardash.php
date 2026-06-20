<?php
// Count unread notifications for the logged-in resident (used for badge display)
$unread = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM notifications WHERE resident_id = '$user_id' AND is_read = 0"));
?>

<!-- Dark overlay background shown when sidebar is open on mobile -->
<div id="sidebarOverlay" class="d-none d-md-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index: 9998;"></div>

<!-- Mobile top bar with sidebar toggle button -->
<div class="d-flex justify-content-end align-items-center p-3 d-md-none" id="topBar">
    <!-- Hamburger button to open the sidebar on mobile -->
    <button class="btn btn-outline-primary" type="button" id="baricon" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
        <i class="fas fa-bars"></i>
    </button>
</div>

<!-- Sidebar Navigation Menu -->
<div class="collapse d-md-block sidebar p-0 position-fixed top-0 start-0 vh-100 bg-light shadow col-md-3 col-lg-2" id="sidebarMenu" style="z-index: 9999; overflow-y: auto;">
    <div class="pt-3">

        <!-- Sidebar header with panel title and close button (mobile only) -->
        <div class="d-flex align-items-center justify-content-between px-3 mb-2">
            <h5 class="text-primary fw-bold mb-0">RESIDENT PANEL</h5>
            <!-- Close button to collapse sidebar on mobile -->
            <button class="btn btn-sm btn-outline-danger d-md-none" type="button" id="closeBtn" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <hr>

        <ul class="nav flex-column">

            <!-- Dashboard link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Resident/user_dashboard.php' ? 'active' : ''; ?>" href="../Resident/user_dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <!-- Request Document link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Resident/user_request.php' ? 'active' : ''; ?>" href="../Resident/user_request.php">
                    <i class="fas fa-file-signature"></i> Request Document
                </a>
            </li>

            <!-- Track Request link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Resident/user_track.php' ? 'active' : ''; ?>" href="../Resident/user_track.php">
                    <i class="fas fa-search-location"></i> Track Request
                </a>
            </li>

            <!-- Notifications link with unread count badge -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Resident/user_notifications.php' ? 'active' : ''; ?>" href="../Resident/user_notifications.php">
                    <i class="fas fa-bell"></i> Notifications
                    <!-- Show badge with unread count if there are unread notifications -->
                    <?php if ($unread > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-1"><?php echo $unread; ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- My Profile link (highlighted if currently on this page) -->
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == '../Resident/user_profile.php' ? 'active' : ''; ?>" href="../Resident/user_profile.php">
                    <i class="fas fa-user-circle"></i> My Profile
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
    const title       = document.getElementById('title');
    const overlay     = document.getElementById('sidebarOverlay');

    // When sidebar opens on mobile: hide the title and toggle button, show the dark overlay
    sidebarMenu.addEventListener('show.bs.collapse', function () {
        title.style.display  = 'none';
        baricon.style.display = 'none';
        overlay.classList.remove('d-none');
    });

    // When sidebar closes on mobile: show the title and toggle button again, hide the overlay
    sidebarMenu.addEventListener('hide.bs.collapse', function () {
        title.style.display  = 'block';
        baricon.style.display = 'block';
        overlay.classList.add('d-none');
    });

    // Close the sidebar when the dark overlay is clicked
    overlay.addEventListener('click', function () {
        const bsCollapse = bootstrap.Collapse.getInstance(sidebarMenu);
        bsCollapse.hide();
    });
</script>