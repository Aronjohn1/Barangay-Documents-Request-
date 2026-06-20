   <title>Home</title>
<?php

require_once 'database/config.php';


include 'includes/header.php';
?>


<section class="bg-light min-vh-80 d-flex align-items-center border-start border-4">
    <div class="container py-5">
        <div class="row align-items-center g-5">

       
            <div class="col-lg-6">
                <span class="badge bg-danger text-uppercase mb-3 px-3 py-2">Official Barangay Portal</span>
                <h1 class="display-4 fw-bold text-dark">
                    Welcome to <span class="text-danger">Barangay information System</span>
                </h1>
                <p class="lead text-muted fw-light mt-3 mb-4">
                    Your one-stop portal barangay services and information, designed to make community services accessible to everyone.
                </p>

             
                <div class="d-flex flex-wrap gap-3">
                    <a href="login.php" class="btn btn-danger btn-lg px-4" onclick="triggerLoading(event, this, 'Logging in...')">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to Account
                    </a>
                    <a href="register.php" class="btn btn-outline-dark btn-lg px-4" onclick="triggerLoading(event, this, 'Create account...')">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </a>
                </div>
            </div>

          
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div class="card border shadow-lg p-5 text-center rounded-4" style="width: 360px;">

                
                    <img src="./images/logo.webp" alt="Brgy. Gonzales Logo" 
                         class="mx-auto mb-3" 
                         style="width: 200px; height: 150px; object-fit: contain;">

                    <h5 class="fw-bold text-dark">Brgy. Gonzales, Tubao, La Union</h5>
                    <hr class="border-danger border-2 w-25 mx-auto">
                    <p class="text-muted small">Serving our community</p>

               
                    <div class="d-flex flex-column gap-2 mt-2">

                   
                        <div class="d-flex align-items-center gap-2 bg-light rounded-3 p-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2">
                                <i class="fas fa-file-alt text-danger"></i>
                            </div>
                            <span class="small fw-medium">Barangay Clearance</span>
                        </div>

              
                        <div class="d-flex align-items-center gap-2 bg-light rounded-3 p-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2">
                                <i class="fas fa-certificate text-danger"></i>
                            </div>
                            <span class="small fw-medium">Certificate of Residency</span>
                        </div>

         
                        <div class="d-flex align-items-center gap-2 bg-light rounded-3 p-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2">
                                <i class="fas fa-check-circle text-danger"></i>
                            </div>
                            <span class="small fw-medium">Indigency</span>
                        </div>

               
                        <div class="d-flex align-items-center gap-2 bg-light rounded-3 p-2">
                            <div class="bg-danger bg-opacity-10 rounded-2 p-2">
                                <i class="fas fa-check-circle text-danger"></i>
                            </div>
                            <span class="small fw-medium">Business Clearance</span>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="py-5 bg-white">
    <div class="container py-4">

  
        <div class="text-center mb-5">
            <div class="mx-auto mb-3 bg-danger rounded" style="width:50px;height:3px;"></div>
            <h2 class="fw-bold text-dark">How It Works</h2>
            <p class="text-muted">Simple steps to get your documents</p>
        </div>

        <div class="row g-4">

  
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="bg-danger" style="height:4px;"></div>
                    <div class="card-body p-4">
                        <div class="bg-danger bg-opacity-10 rounded-2 p-3 d-inline-flex mb-3">
                            <i class="fas fa-user-plus text-danger fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark">1. Register</h5>
                        <p class="text-muted small">Create your account with your personal details and proof of residency to get started.</p>
                    </div>
                </div>
            </div>

   
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="bg-danger" style="height:4px;"></div>
                    <div class="card-body p-4">
                        <div class="bg-danger bg-opacity-10 rounded-2 p-3 d-inline-flex mb-3">
                            <i class="fas fa-file-signature text-danger fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark">2. Request</h5>
                        <p class="text-muted small">Choose the document you need and submit your request online — anytime, anywhere.</p>
                    </div>
                </div>
            </div>

       
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="bg-danger" style="height:4px;"></div>
                    <div class="card-body p-4">
                        <div class="bg-danger bg-opacity-10 rounded-2 p-3 d-inline-flex mb-3">
                            <i class="fas fa-search-location text-danger fs-5"></i>
                        </div>
                        <h5 class="fw-bold text-dark">3. Track & Receive</h5>
                        <p class="text-muted small">Monitor your request status in real-time and pick up your document once it's ready.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>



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

        <img src="./images/logo.webp" alt="Barangay Logo" style="
            width: 120px;
            height: 120px;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
            object-fit: cover;
        ">
    </div>


    <p class="fw-bold text-danger mt-4 mb-0" style="font-size:1.1rem; letter-spacing:1px;">BARANGAY GONZALES</p>
    <p class="text-muted small mb-3">Tubao, La Union</p>

  
    <div class="d-flex gap-2">
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate;"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate 0.2s;"></div>
        <div style="width:10px;height:10px;border-radius:50%;background:#dc3545;animation:bounce 0.8s infinite alternate 0.4s;"></div>
    </div>

  
    <p class="text-muted small mt-3" id="loadingText">Please wait...</p>
</div>


<style>

@keyframes pulse {
    0%   { transform: scale(1); opacity: 1; }
    50%  { transform: scale(1.08); opacity: 0.85; }
    100% { transform: scale(1); opacity: 1; }
}

@keyframes spin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes bounce {
    0%   { transform: translateY(0); opacity: 0.5; }
    100% { transform: translateY(-8px); opacity: 1; }
}
</style>

<script>

function triggerLoading(event, link, message) {
    event.preventDefault(); 

    
    document.getElementById('loadingText').textContent = message;
    const overlay = document.getElementById('loadingOverlay');


    overlay.style.display = 'flex';
    overlay.style.opacity = '0';


    setTimeout(function() {
        overlay.style.transition = 'opacity 1.5s ease';
        overlay.style.opacity = '1';
    }, 10);


    setTimeout(function() {
        window.location.href = link.href;
    }, 2000);
}
</script>