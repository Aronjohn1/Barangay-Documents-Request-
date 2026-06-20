<title>Login</title>
<?php
// Include database configuration and start session
require_once 'database/config.php'; 

// Handle login form submission
if (isset($_POST['login'])) {
    // Sanitize email input (password is not sanitized to preserve special characters)
    $email = clean_input($_POST['email']);
    $password = $_POST['password']; 
    $role = $_POST['role'];

    // Check if logging in as admin
    if ($role == 'admin') {
        // Query admin table using username and password
        $sql = "SELECT * FROM admin WHERE username = '$email' AND password = '$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            // Store admin session data and redirect to admin dashboard
            $admin = mysqli_fetch_assoc($result);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            redirect('Admin/admin_dashboard.php');
        } else {
            set_message("Invalid Admin credentials", "danger");
        }
    } else {
        // Query residents table using email and password, get most recent match
        $sql = "SELECT * FROM residents WHERE email = '$email' AND password = '$password' ORDER BY id DESC LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Check resident account approval status
            if ($user['is_approved'] == 1) {
                // Account is approved — store session data and redirect to resident dashboard
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                redirect('Resident/user_dashboard.php');
            } elseif ($user['is_approved'] == 2) {
                // Account was rejected — prompt to register again
                set_message("Your previous application was rejected. Please register again with correct details.", "danger");
                redirect('register.php');
            } else {
                // Account is still pending admin approval
                set_message("Your account is pending approval by the administrator.", "warning");
            }
        } else {
            set_message("Invalid Email or Password", "danger");
        }
    }
}

// Include the public header (navigation, meta tags, etc.)
include 'includes/header.php';
?>

<!-- Login Form -->
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="w-100" style="max-width: 480px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">

            <!-- Back button to return to home page -->
            <a href="index.php" class="btn btn-outline-secondary btn-sm mb-4 align-self-start" style="width:fit-content;">
                <i class="fas fa-arrow-left me-1"></i> Back to Home
            </a>

            <!-- Login form header -->
            <div class="mb-4">
                <span class="badge bg-danger text-uppercase px-3 py-2 mb-3">Welcome Back</span>
                <h2 class="fw-bold text-dark">Login to your account</h2>
                <p class="text-muted small">Enter your credentials to continue</p>
            </div>

            <?php display_message(); // Display success, warning, or error flash messages ?>

            <form action="login.php" method="POST" class="needs-validation" novalidate>
                <!-- Hidden field to identify this as a login form submission -->
                <input type="hidden" name="login" value="1">

                <!-- Role selector: Resident or Admin -->
                <div class="mb-4">
                    <label class="form-label fw-medium text-dark small text-uppercase">Login As</label>
                    <div class="d-flex gap-2">
                        <!-- Default selected role is Resident -->
                        <input type="radio" class="btn-check" name="role" id="roleUser" value="user" checked>
                        <label class="btn btn-outline-primary w-50" for="roleUser">
                            <i class="fas fa-user me-2"></i>Resident
                        </label>
                        <input type="radio" class="btn-check" name="role" id="roleAdmin" value="admin">
                        <label class="btn btn-outline-danger w-50" for="roleAdmin">
                            <i class="fas fa-user-shield me-2"></i>Admin
                        </label>
                    </div>
                </div>

     <!-- Email / Username input field with missing format warning -->
<div class="mb-3">
    <label class="form-label fw-medium text-dark small text-uppercase">Email / Username</label>
    <div class="input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="fas fa-envelope text-muted"></i>
        </span>
        <input type="text" name="email" id="emailInput"
               class="form-control border-start-0 ps-0"
               required
               placeholder="Enter your Gmail (e.g. juan@gmail.com)"
               autocomplete="off">
    </div>

    <!-- Warning message shown when email format is incomplete -->
    <div id="emailWarning" class="d-none mt-2">
        <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 rounded-3">
            <i class="fas fa-exclamation-triangle text-warning flex-shrink-0"></i>
            <span class="small" id="emailWarningText"></span>
        </div>
    </div>
</div>
                <!-- Password input field -->
                <div class="mb-4">
                    <label class="form-label fw-medium text-dark small text-uppercase">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" id="passwordInput" class="form-control border-start-0 ps-0 border-end-0" required placeholder="Enter your password">
                    </div>
                </div>
<!-- Login button (triggers loading overlay before submitting) -->
<div class="d-grid mb-3">
    <button type="button" id="loginBtn" class="btn btn-danger btn-lg py-2 fw-medium" onclick="triggerLoading()">
        <i class="fas fa-sign-in-alt me-2"></i>Login
    </button>
</div>

<!-- Warning message shown after clicking Login if email format is incomplete -->
<div id="emailWarning" class="d-none mt-2 mb-2">
    <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 rounded-3">
        <i class="fas fa-exclamation-triangle text-warning flex-shrink-0"></i>
        <span class="small" id="emailWarningText"></span>
    </div>
</div>

                <!-- Link to registration page -->
                <div class="text-center">
                    <p class="text-muted small">Don't have an account?
                        <a href="register.php" class="text-danger fw-bold text-decoration-none">Register here</a>
                    </p>
                </div>

                <!-- Link to forgot password page -->
                <div class="text-end mb-3 d-flex justify-content-center">
                    <a href="forgot_password.php" class="text-danger small text-decoration-none">
                        <i class="fas fa-lock me-1"></i> Forgot Password?
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; // Include the public footer ?>

<!-- Full-screen loading overlay shown during login verification -->
<div id="loadingOverlay" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.95);
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 99999;
">
    <!-- Spinning ring with pulsing barangay logo in the center -->
    <div style="position: relative; display: flex; align-items: center; justify-content: center;">
        <div style="
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 4px solid transparent;
            border-top: 4px solid #dc3545;
            border-right: 4px solid #dc3545;
            animation: spin 1.2s linear infinite;
        "></div>
        <!-- Pulsing logo -->
        <img src="./images/logo.webp" alt="Barangay Logo" style="
            width: 120px;
            height: 120px;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
            object-fit: cover;
        ">
    </div>

    <!-- Barangay name and location -->
    <p class="fw-bold text-danger mt-4 mb-0" style="font-size:1.1rem; letter-spacing:1px;">BARANGAY GONZALES</p>
    <p class="text-muted small mb-3">Tubao, La Union</p>

    <!-- Bouncing dots loading indicator -->
    <div class="d-flex gap-2">
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate;"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate 0.2s;"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate 0.4s;"></div>
    </div>

    <!-- Dynamic loading message updated via JavaScript -->
    <p class="text-muted small mt-3" id="loadingText">Please wait...</p>
</div>

<!-- CSS Animations for the loading overlay -->
<style>
/* Pulsing scale animation for the logo */
@keyframes pulse {
    0%   { transform: scale(1); opacity: 1; }
    50%  { transform: scale(1.08); opacity: 0.85; }
    100% { transform: scale(1); opacity: 1; }
}
/* Spinning animation for the ring border */
@keyframes spin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
/* Bouncing animation for the loading dots */
@keyframes bounce {
    0%   { transform: translateY(0); opacity: 0.5; }
    100% { transform: translateY(-8px); opacity: 1; }
}

/* Styling for each suggestion item in the dropdown */
.suggestion-item {
    padding: 10px 14px;
    font-size: 0.875rem;
    transition: background 0.15s;
    border-bottom: 1px solid #f0f0f0;
}
.suggestion-item:last-child {
    border-bottom: none;
}
.suggestion-item:hover {
    background-color: #fff5f5;
    color: #dc3545;
}
.suggestion-item span.suggested-email {
    font-weight: 600;
    color: #dc3545;
}
</style>



<script>
function triggerLoading() {
    const email    = document.querySelector('input[name="email"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    const role     = document.querySelector('input[name="role"]:checked').value;

    // Hide previous warning first
    document.getElementById('emailWarning').classList.add('d-none');

    // Stop if fields are empty
    if (email === '' || password === '') {
        document.querySelector('form').reportValidity();
        return;
    }

    // Check email format after clicking Login and show warning if incomplete
    if (!email.includes('@') && !email.includes('.')) {
        // Missing both @ and domain (e.g. "juangmail")
        showEmailWarning('Missing "@" and domain. Did you mean: <b>' + email + '@gmail.com</b>?');
        return;

    } else if (!email.includes('@')) {
        // Has dot but missing @ (e.g. "juangmail.com")
        showEmailWarning('Missing "@" in your email. Did you mean: <b>' + email.split('.')[0] + '@gmail.com</b>?');
        return;

    } else {
        const parts  = email.split('@');
        const domain = parts[1];

        if (domain === '') {
            // Has @ but nothing after (e.g. "juan@")
            showEmailWarning('Missing domain after "@". Did you mean: <b>' + parts[0] + '@gmail.com</b>?');
            return;

        } else if (!domain.includes('.')) {
            // Has @ and domain name but no dot (e.g. "juan@gmail")
            showEmailWarning('Missing ".com" — Did you mean: <b>' + parts[0] + '@' + domain + '.com</b>?');
            return;
        }
    }

    // If email format is OK, proceed with AJAX login check
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);
    formData.append('role', role);

    fetch('check_login.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const overlay = document.getElementById('loadingOverlay');
            document.getElementById('loadingText').textContent = 'Logging in...';
            overlay.style.display = 'flex';
            overlay.style.opacity = '0';

            setTimeout(function() {
                overlay.style.transition = 'opacity 1.5s ease';
                overlay.style.opacity = '1';
            }, 10);

            setTimeout(function() {
                document.querySelector('form').submit();
            }, 5000);

        } else {
            document.querySelector('form').submit();
        }
    })
    .catch(function() {
        document.querySelector('form').submit();
    });
}

// Helper function to show email warning message
function showEmailWarning(message) {
    const warningDiv  = document.getElementById('emailWarning');
    const warningText = document.getElementById('emailWarningText');
    warningText.innerHTML = message;
    warningDiv.classList.remove('d-none');

    // Scroll to the warning so the user sees it
    warningDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // Auto-hide the warning after 5 seconds
    setTimeout(function() {
        warningDiv.classList.add('d-none');
    }, 5000);
}
</script>