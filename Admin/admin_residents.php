   <title>Residents</title>

<?php 
// Include database configuration and start session
require_once '../database/config.php'; 

// Check if admin is logged in, redirect to login page if not
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Handle single resident deletion via GET request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete = "DELETE FROM residents WHERE id = '$delete_id'";
    if (mysqli_query($conn, $delete)) {
        set_message("Resident deleted successfully!", "success");
    } else {
        set_message("Error deleting resident.", "danger");
    }
    redirect('admin_residents.php');
}

// Handle bulk deletion of selected residents via POST request
if (isset($_POST['delete_selected'])) {
    $selected = $_POST['selected_ids'] ?? [];
    if (!empty($selected)) {
        // Sanitize IDs to integers to prevent SQL injection
        $ids = implode(',', array_map('intval', $selected));
        $delete = "DELETE FROM residents WHERE id IN ($ids)";
        if (mysqli_query($conn, $delete)) {
            set_message(count($selected) . " resident(s) deleted successfully!", "success");
        } else {
            set_message("Error deleting residents.", "danger");
        }
    } else {
        set_message("No residents selected.", "warning");
    }
    redirect('admin_residents.php');
}

// Include the admin header (navigation, meta tags, etc.)
include '../adminincludes/header.php';
?>

<?php include 'styledash.php'; // Include dashboard-specific styles ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../admin_sidebardash.php'; // Include the admin sidebar navigation ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- Page Header: Title and description -->
            <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-center pb-3 mb-4 border-bottom" id="topBar">
                <div>
                    <h4 class="fw-bold text-dark mb-0">Residents List</h4>
                    <p class="text-muted small mb-0">All registered residents in the system</p>
                </div>
            </div>

            <!-- Residents Table Card -->
            <div class="card border-0 shadow-sm rounded-1 overflow-hidden">
               <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2">
        <div class="bg-danger bg-opacity-10 rounded-2 p-2 flex-shrink-0">
            <i class="fas fa-users text-danger small"></i>
        </div>
        <div>
            <h6 class="fw-bold text-dark mb-0">All Residents</h6>
            <p class="text-muted mb-0" style="font-size:0.75rem;">
                Total: <?php
                    $total = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM residents"));
                    echo $total;
                ?> residents registered
            </p>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Search Bar -->
        <div class="input-group" style="width:300px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search text-muted small"></i>
            </span>
         <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search by name, email...">
        </div>

        <!-- Delete Selected Button -->
        <button type="button" id="deleteSelectedBtn" class="btn btn-sm btn-danger rounded-2 d-none" onclick="confirmDeleteSelected()">
            <i class="fas fa-trash me-1"></i> Delete Selected
        </button>
    </div>
</div>

                    <!-- Delete Selected button (hidden by default, shown when checkboxes are selected) -->
                    <button type="button" id="deleteSelectedBtn" class="btn btn-sm btn-danger rounded-2 d-none" onclick="confirmDeleteSelected()">
                        <i class="fas fa-trash me-1"></i> Delete Selected
                    </button>
                </div>

                <div class="card-body p-0">
                    <!-- Form wrapping the table to support bulk deletion -->
                    <form id="deleteForm" method="POST" action="admin_residents.php">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">

                                <!-- Table Headers -->
                                <thead class="table-light">
                                    <tr>
                                        <!-- Check All checkbox to select/deselect all rows -->
                                        <th class="ps-4 py-3">
                                            <input type="checkbox" id="checkAll" class="form-check-input" onclick="toggleCheckAll(this)">
                                        </th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Resident</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium d-lg-table-cell">Address</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium d-md-table-cell">Contact</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium d-md-table-cell">Email</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Proof</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium d-lg-table-cell">Registered</th>
                                        <th class="py-3 text-uppercase small text-muted fw-medium">Status</th>
                                    </tr>
                                </thead>

                              <tbody id="residentsTable">
                                    <?php
                                    // Fetch all residents ordered by latest registration date
                                    $sql = "SELECT * FROM residents ORDER BY created_at DESC";
                                    $result = mysqli_query($conn, $sql);

                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            // Check if resident is approved or rejected
                                            $approved = $row['is_approved'] == 1;
                                            $rejected = $row['is_rejected'] == 1;

                                            // Output table row for each resident
                                            echo "
                                            <tr>
                                                <!-- Individual checkbox for bulk selection -->
                                                <td class='ps-4'>
                                                    <input type='checkbox' name='selected_ids[]' value='{$row['id']}' class='form-check-input resident-checkbox' onchange='toggleDeleteBtn()'>
                                                </td>

                                                <!-- Resident name with avatar icon -->
                                                <td>
                                                    <div class='d-flex align-items-center gap-2'>
                                                        <div class='bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0' style='width:38px;height:38px;'>
                                                            <i class='fas fa-user text-danger small'></i>
                                                        </div>
                                                        <div>
                                                            <p class='fw-bold text-dark mb-0 small'>{$row['full_name']}</p>
                                                            <p class='text-muted mb-0 d-md-none' style='font-size:0.7rem;'>{$row['email']}</p>
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Address (hidden on small screens) -->
                                                <td class='d-lg-table-cell text-muted small'>
                                                    <span class='text-truncate d-block'>{$row['address']}</span>
                                                </td>

                                                <!-- Contact number -->
                                                <td class='d-md-table-cell text-muted small'>
                                                    <i class='fas fa-phone text-danger me-1 small'></i>{$row['contact']}
                                                </td>

                                                <!-- Email address -->
                                                <td class='d-md-table-cell text-muted small'>
                                                    <i class='fas fa-envelope text-danger me-1 small'></i>{$row['email']}
                                                </td>

                                                <!-- Link to view proof of residency image -->
                                                <td>
                                                    <a href='../uploads/{$row['proof_image']}' target='_blank' class='btn btn-sm btn-outline-danger rounded-2'>
                                                        <i class='fas fa-image me-1'></i>View
                                                    </a>
                                                </td>

                                                <!-- Registration date -->
                                                <td class='d-lg-table-cell text-muted small'>
                                                    <i class='fas fa-calendar text-danger me-1 small'></i>" . date('M d, Y', strtotime($row['created_at'])) . "
                                                </td>

                                                <!-- Approval status: Approved badge, Rejected badge, or Approve/Reject buttons -->
                                                <td>
                                                    " . ($approved
                                                        ? "<span class='badge bg-success'><i class='fas fa-check-circle me-1'></i>Approved</span>"
                                                        : ($rejected
                                                            ? "<span class='badge bg-danger'><i class='fas fa-times-circle me-1'></i>Rejected</span>"
                                                            : "<div class='d-flex gap-1'>
                                                                    <a href='approve_resident.php?id={$row['id']}' class='btn btn-sm btn-success rounded-2'>
                                                                        <i class='fas fa-check me-1'></i>Approve
                                                                    </a>
                                                                    <a href='reject_resident.php?id={$row['id']}' class='btn btn-sm btn-danger rounded-2'>
                                                                        <i class='fas fa-times me-1'></i>Reject
                                                                    </a>
                                                               </div>")) . "
                                                </td>
                                            </tr>";
                                        }
                                    } else {
                                        // Show empty state if no residents are registered
                                        echo "<tr><td colspan='9' class='text-center py-5 text-muted'>
                                                <i class='fas fa-users fs-3 d-block mb-2'></i>No residents found
                                              </td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Hidden submit button triggered programmatically for bulk delete -->
                        <button type="submit" name="delete_selected" id="submitDeleteSelected" class="d-none"></button>
                    </form>
                </div>
            </div>

        </main>
    </div>
</div>

<?php include '../adminincludes/footer.php'; // Include the admin footer ?>


<script>

// Select or deselect all resident checkboxes when the header checkbox is toggled
function toggleCheckAll(source) {
    const checkboxes = document.querySelectorAll('.resident-checkbox');
    checkboxes.forEach(cb => cb.checked = source.checked);
    toggleDeleteBtn();
}

// Show or hide the Delete Selected button based on how many checkboxes are checked
function toggleDeleteBtn() {
    const checked = document.querySelectorAll('.resident-checkbox:checked');
    const btn = document.getElementById('deleteSelectedBtn');
    if (checked.length > 0) {
        btn.classList.remove('d-none');
        // Update button label to show count of selected residents
        btn.innerHTML = '<i class="fas fa-trash me-1"></i> Delete Selected (' + checked.length + ')';
    } else {
        btn.classList.add('d-none');
    }

    // Sync the "Check All" checkbox state with individual checkboxes
    const all = document.querySelectorAll('.resident-checkbox');
    document.getElementById('checkAll').checked = checked.length === all.length;
}

// Show confirmation dialog before submitting bulk delete
function confirmDeleteSelected() {
    const checked = document.querySelectorAll('.resident-checkbox:checked');
    if (checked.length === 0) {
        alert('Please select at least one resident!');
        return;
    }
    if (confirm('Are you sure you want to delete ' + checked.length + ' resident(s)? This cannot be undone!')) {
        // Trigger the hidden submit button to submit the delete form
        document.getElementById('submitDeleteSelected').click();
    }
}

// Show confirmation dialog before deleting a single resident
function confirmDelete(id, name) {
    if (confirm('Are you sure you want to delete ' + name + '? This cannot be undone!')) {
        window.location.href = 'admin_residents.php?delete_id=' + id;
    }
}

// Search residents
document.getElementById('searchInput').addEventListener('input', function () {
    const search = this.value.toLowerCase();
    const rows = document.querySelectorAll('#residentsTable tr');

    rows.forEach(function(row) {
        const text = row.textContent.toLowerCase();
        if (text.includes(search)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    
    const visible = document.querySelectorAll('#residentsTable tr:not([style*="display: none"])');
    const noResult = document.getElementById('noResultRow');
    if (visible.length === 0) {
        if (!noResult) {
            const tbody = document.getElementById('residentsTable');
            const tr = document.createElement('tr');
            tr.id = 'noResultRow';
            tr.innerHTML = "<td colspan='9' class='text-center py-5 text-muted'><i class='fas fa-search fs-3 d-block mb-2'></i>No residents found matching your search.</td>";
            tbody.appendChild(tr);
        }
    } else {
        if (noResult) noResult.remove();
    }
});
</script>