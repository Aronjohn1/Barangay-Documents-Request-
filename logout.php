
<?php
// Start the session so it can be accessed and destroyed
session_start();

// Destroy the session to log the user out and clear all session data
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logging Out...</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset default margin, padding, and box model */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        /* Center the logout box vertically and horizontally on the screen */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            flex-direction: column;
        }

        /* Fade-in animation for the logout box on page load */
        .logout-box {
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        /* Wrapper to position the spinning ring around the logo */
        .logo-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        /* Spinning red ring border around the logo */
        .spin-ring {
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 4px solid transparent;
            border-top: 4px solid #dc3545;
            border-right: 4px solid #dc3545;
            animation: spin 1.2s linear infinite;
        }

        /* Pulsing circular logo image in the center of the ring */
        .logo-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            animation: pulse 1.5s ease-in-out infinite;
        }

        /* Container for the three bouncing dots */
        .dots {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 16px;
        }

        /* Individual bouncing dot style */
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #dc3545;
        }

        /* Staggered bounce animation for each dot */
        .dot:nth-child(1) { animation: bounce 0.8s infinite alternate; }
        .dot:nth-child(2) { animation: bounce 0.8s infinite alternate 0.2s; }
        .dot:nth-child(3) { animation: bounce 0.8s infinite alternate 0.4s; }

        /* Fade in and slide up animation for the logout box */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Full rotation animation for the spinning ring */
        @keyframes spin {
            0%   { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Pulsing scale animation for the logo */
        @keyframes pulse {
            0%   { transform: scale(1); opacity: 1; }
            50%  { transform: scale(1.08); opacity: 0.85; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Bouncing up and down animation for the loading dots */
        @keyframes bounce {
            0%   { transform: translateY(0); opacity: 0.5; }
            100% { transform: translateY(-8px); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Logout animation box shown while session is being cleared -->
    <div class="logout-box">

        <!-- Logo with spinning ring around it -->
        <div class="logo-wrapper">
            <div class="spin-ring"></div>
            <img src="images/logo.webp" alt="Logo" class="logo-img">
        </div>

        <!-- Barangay name and location -->
        <p style="font-weight:700; color:#dc3545; font-size:1.1rem; letter-spacing:1px;">BARANGAY GONZALES</p>
        <p style="color:#6c757d; font-size:0.85rem; margin-bottom:8px;">Tubao, La Union</p>

        <!-- Logout status message -->
        <p style="color:#6c757d; font-size:0.9rem;">Logging you out...</p>

        <!-- Three bouncing dots loading indicator -->
        <div class="dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    <script>
        // Redirect to the login page after 3 seconds (allows animation to play first)
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 3000);
    </script>
</body>
</html>