================================================================================
                    BARANGAY DOCUMENT SYSTEM - README
                     Brgy. Gonzales, Tubao, La Union
================================================================================

SYSTEM OVERVIEW
---------------
The Barangay Document System is a web-based application built with PHP and
MySQL that allows residents of Brgy. Gonzales to register, request barangay
documents, and track their request status online. Administrators can manage
residents, process requests, generate printable documents, and monitor earnings
through a dedicated admin panel.


================================================================================
PROJECT STRUCTURE
================================================================================

ROOT FILES
----------
index.php
  - Public home page / landing page
  - Displays welcome message, available documents, and How It Works section
  - Contains loading overlay animation triggered on login/register button clicks
  - Loading overlay shows barangay logo with spinning ring and bouncing dots

login.php
  - Login page for both Residents and Administrators
  - Role selector (Resident / Admin) with separate credential validation
  - Uses AJAX (check_login.php) to verify credentials before showing loading overlay
  - Loading overlay only appears when credentials are correct
  - Redirects to respective dashboards upon successful login

check_login.php
  - AJAX endpoint called by login.php before form submission
  - Validates credentials against the database and returns JSON response
  - Returns success/failure status for resident and admin logins
  - Debug information removed for production security

register.php
  - Resident registration form
  - Handles duplicate email checking (approved, pending, rejected cases)
  - Uploads proof of residency image to /uploads/ folder
  - Sends confirmation email upon successful registration
  - New accounts are set to pending (is_pending = 1) until admin approval

forgot_password.php
  - Password recovery page for residents
  - Looks up resident by email and sends their current password via email

logout.php
  - Destroys the current session to log out the user
  - Displays an animated logout screen with barangay logo before redirecting


================================================================================
ADMIN PANEL (Admin/)
================================================================================

admin_dashboard.php
  - Main admin dashboard
  - Displays summary cards: Total Residents, Total Requests, Pending,
    Processing, Ready to Pick Up, and Completed counts
  - Shows a table of the 5 most recent document requests

admin_requests.php
  - Document Request Management page
  - Requests are separated into 3 individual tables by document type:
      (1) Barangay Clearance   — shows Age and Civil Status columns
      (2) Certificate of Residency — shows Years of Residency column
      (3) Indigency            — shows Additional Info column
  - Each row has Print button (visible only for Ready to Pick Up / Completed)
    and Update button that opens a modal to change request status
  - Status modal shows document-specific extra info (age, civil status, etc.)
  - Status modal shows Pickup Schedule fields when Ready to Pick Up is selected:
      - Admin sets Pickup Date manually
      - Admin sets Expected Pickup Time manually
      - Processing Time Note field removed
  - Status changes trigger:
      - Database update
      - Resident notification insertion
      - Earnings notification (if Completed)
      - Email notification (for Ready to Pick Up, Completed, and Rejected)
  - Email for Ready to Pick Up includes:
      - Admin-set pickup date and time
      - Important reminders (valid ID, payment, not valid without seal)
      - Barangay office sincerely sign-off
  - Email for Completed includes request summary
  - Email for Rejected includes rejection notice
  - Automatically marks payment as Paid when status is set to Completed
  - Resets payment to Unpaid when status is reverted to Pending/Processing/Ready
  - Site URL set to: https://barangaygonzales.kesug.com

admin_residents.php
  - Residents List page
  - Displays all registered residents with their details and approval status
  - Search bar to filter residents by name, email, or contact
  - Supports single deletion (via GET) and bulk deletion (via POST checkboxes)
  - Check All checkbox to select/deselect all residents at once
  - Delete Selected button appears dynamically when checkboxes are checked
  - Shows Approve / Reject buttons for pending residents

approve_resident.php
  - Processes resident approval
  - Updates is_approved = 1, is_pending = 0, is_rejected = 0
  - Sends approval email with login credentials to the resident

reject_resident.php
  - Processes resident rejection
  - Updates is_rejected = 1, is_pending = 0, is_approved = 0
  - Sends rejection email notifying the resident of the decision

admin_earnings.php
  - Earnings Tracking page
  - Displays total earnings, current month earnings, and completed request count
  - Shows earnings breakdown by document type with price per request
  - Shows a table of the 10 most recently completed requests
  - Marks all unread earnings notifications as read on page load
  - Earnings badge in sidebar disappears after visiting this page

admin_reports.php
  - System Reports page
  - Filter buttons: Daily / Weekly / Monthly
  - Summary cards: Total Requests, Completed, Pending, Processing,
    Ready to Pick Up, Rejected, Total Earnings
  - Detailed records table showing all requests for the selected period
  - Document Type breakdown with count badges and progress bars
  - Status breakdown with colored badges and progress bars
  - Print Report button — prints the full report cleanly

generate_document.php
  - PDF Document Generator used by Admin (Print) and Resident (Preview/Download)
  - Access rules:
      - Admin: can print when status is Ready to Pick Up or Completed
               Always prints WITH dry seal
      - Resident: can access when status is Ready to Pick Up or Completed
                  NEVER gets dry seal (no seal for residents)
  - Uses full_name_request if filled by resident, fallback to profile full_name
  - Generates clean HTML document with barangay letterhead and logo
  - Supports 3 document types with proper content:
      (1) Barangay Clearance   — full name, age, civil status, address, purpose
      (2) Certificate of Residency — full name, address, years of residency, purpose
      (3) Indigency            — full name, address, purpose, additional info
  - Dry seal shown conditionally:
      - sealed=1 (Admin) → dry seal visible with document label
      - sealed=0 (Resident) → no dry seal shown
  - Dry seal label changes per document type:
      - Barangay Clearance → "BARANGAY CLEARANCE"
      - Certificate of Residency → "CERT. OF RESIDENCY"
      - Indigency → "CERT. OF INDIGENCY"
  - Captain: EMMANUEL D. ASPURIA
  - Secretary: MARILYN SELGA
  - Attempts PDF via wkhtmltopdf; falls back to browser print if unavailable


================================================================================
RESIDENT PANEL (Resident/)
================================================================================

user_dashboard.php
  - Resident's main dashboard
  - Displays the latest 5 tracking numbers
  - Shows 3 summary stat cards: My Requests, Pending, Completed

user_request.php
  - Document Request Form page
  - Available document types:
      - Barangay Clearance    (P50.00) — Age, Civil Status, Sitio/Place required
      - Certificate of Residency (P30.00) — Years of Residency, Sitio/Place required
      - Indigency             (P20.00) — Additional Information optional, Sitio/Place
  - Full Name input field (editable, pre-filled from profile)
  - Sitio/Place field shown for all document types
  - Dynamic extra fields based on selected document type
  - Review modal before submission:
      - Shows all filled information
      - Back to Edit button to fix typos
      - Confirm & Submit button triggers form submission
  - Hidden input ensures form submission is detected by PHP
  - Submit button disabled until document type and purpose are filled
  - Generates unique tracking number (BRGY-XXXXXXXX) upon submission

user_track.php
  - Track Request page
  - Allows residents to search by tracking number
  - Displays full request details including:
      - Document Type, Status, Purpose
      - Full Name (on document) — from full_name_request field
      - Sitio / Place
      - Document-specific fields (Age, Civil Status, Years of Residency, etc.)
      - Price, Payment Status, Last Updated
  - Shows a visual 4-step progress tracker (Pending > Processing > Ready > Completed)
  - Recent Tracking History (latest 5) shows after a search is performed
  - Download button rules:
      - Pending / Processing : No button shown
      - Ready to Pick Up     : "Preview Document" button (blue) — no seal
      - Completed            : "Download PDF" button (green) — no seal
      - Rejected             : No button shown
  - Only Admin can print document WITH dry seal

user_notifications.php
  - Notifications page
  - Displays all status update notifications for the logged-in resident
  - Marks all unread notifications as read on page load
  - Color-coded icons based on status keyword in the message

user_profile.php
  - My Profile page
  - Displays proof of residency image, full name, role badge, and member since date
  - Allows residents to update: Full Name, Contact, and Address
  - Email address is read-only and cannot be changed (registered email)
  - Separate form for changing password with current password verification


================================================================================
SHARED INCLUDES
================================================================================

admin_sidebardash.php
  - Admin sidebar navigation
  - Shows badge counts for: Pending Requests, Unapproved Residents,
    and Unread Earnings Notifications
  - Highlights the currently active page
  - Collapsible on mobile with overlay background

user_sidebardash.php
  - Resident sidebar navigation
  - Shows unread notification badge count
  - Highlights the currently active page
  - Collapsible on mobile with overlay background

adminincludes/header.php
  - Admin panel HTML header (Bootstrap, FontAwesome, meta tags)
  - Contains loading screen shown on page load with barangay logo animation

adminincludes/footer.php
  - Admin panel HTML footer

residentincludes/header.php
  - Resident panel HTML header
  - Contains loading screen shown on page load with barangay logo animation

residentincludes/footer.php
  - Resident panel HTML footer

includes/header.php
  - Public pages HTML header

includes/footer.php
  - Public pages HTML footer

styledash.php
  - Dashboard-specific CSS styles shared across admin and resident panels


================================================================================
CONFIGURATION FILES
================================================================================

database/config.php
  - Database connection settings (host, username, password, database name)
  - Starts the session
  - Contains helper functions: redirect(), set_message(), display_message(),
    clean_input()
  - InfinityFree/kesug.com credentials configured

email_config.php
  - Email configuration for sending notifications
  - Contains the send_email() function used throughout the system
  - Uses PHPMailer for sending HTML emails


================================================================================
DOCUMENT TYPES & PRICING
================================================================================

  Document Type              Price     Extra Fields Required
  -------------------------  --------  ------------------------------------
  Barangay Clearance         P50.00    Full Name, Age, Civil Status, Sitio
  Certificate of Residency   P30.00    Full Name, Years of Residency, Sitio
  Indigency                  P20.00    Full Name, Additional Info (optional), Sitio

  Note: Business Clearance has been removed from this version.
  Note: Payment is collected upon pickup of the document.
        Payment status is automatically set to "Paid" when a request
        is marked as "Completed" by the administrator.


================================================================================
REQUEST STATUS FLOW
================================================================================

  Pending --> Processing --> Ready to Pick Up --> Completed
                                              --> Rejected

  - Pending          : Request submitted, awaiting admin action
                       No email sent
  - Processing       : Admin is processing the document
                       No email sent
  - Ready to Pick Up : Document is ready for claiming
                       Email sent with admin-set pickup date, time,
                       important reminders, and barangay office sign-off
  - Completed        : Document has been claimed and payment recorded
                       Email sent confirming completion
                       Payment automatically set to Paid
  - Rejected         : Request was rejected by the admin
                       Email sent with rejection notice


================================================================================
EMAIL NOTIFICATIONS
================================================================================

  Trigger                  Recipient   Content
  -----------------------  ----------  ----------------------------------------
  Status: Ready to Pick Up Resident    Greeting, document info, pickup date/time,
                                       important reminders (valid ID, payment,
                                       not valid without seal), sincerely sign-off
  Status: Completed        Resident    Completion confirmation with request summary
  Status: Rejected         Resident    Rejection notice with barangay hall notice
  Resident Approved        Resident    Approval notice with login credentials
  Resident Rejected        Resident    Rejection notice
  Password Recovery        Resident    Current password reminder

  Email Design Notes:
  -------------------
  - All emails use inline HTML styles (compatible with all email clients)
  - No emoji icons used — colored badge labels used instead
  - Ready to Pick Up email styled with yellow/warning schedule box
  - Completed email styled with green confirmation box
  - Rejected email styled with red rejection box


================================================================================
DATABASE TABLES
================================================================================

  residents
  - id, full_name, address, contact, email, password, proof_image,
    is_approved, is_pending, is_rejected, created_at

  admin
  - id, full_name, username, password

  document_requests
  - id, resident_id, tracking_number, document_type, purpose, status,
    price, payment_status, amount_paid, request_date, updated_at,
    age, civil_status, years_of_residency, extra_info,
    full_name_request, sitio

  notifications
  - id, resident_id, message, type, ref_id, is_read, created_at


================================================================================
ALL COLUMNS IN document_requests
================================================================================

  Column               Type           Description
  -------------------  -------------  ------------------------------------------
  id                   INT(11) AI PK  Auto-increment primary key
  resident_id          INT(11) FK     References residents(id)
  tracking_number      VARCHAR(20)    Unique tracking code (BRGY-XXXXXXXX)
  document_type        ENUM           Barangay Clearance / Certificate of
                                      Residency / Indigency
  purpose              TEXT           Reason for the request
  full_name_request    VARCHAR(100)   Full name entered by resident (on document)
  sitio                VARCHAR(100)   Sitio or place within the barangay
  age                  VARCHAR(5)     Age (Barangay Clearance only)
  civil_status         VARCHAR(20)    Civil status (Barangay Clearance only)
  years_of_residency   VARCHAR(10)    Years of residency (Certificate only)
  extra_info           TEXT           Additional info (Indigency only)
  status               ENUM           Pending/Processing/Ready to Pick Up/
                                      Completed/Rejected
  price                DECIMAL(10,2)  Document price
  payment_status       VARCHAR(20)    Unpaid or Paid
  amount_paid          DECIMAL(10,2)  Amount paid
  request_date         TIMESTAMP      Date request was submitted
  updated_at           TIMESTAMP      Date of last status update

  SQL to add new columns if updating existing database:
  -----------------------------------------------------
  ALTER TABLE document_requests
  ADD COLUMN IF NOT EXISTS age VARCHAR(5) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS civil_status VARCHAR(20) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS extra_info TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS years_of_residency VARCHAR(10) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS full_name_request VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS sitio VARCHAR(100) DEFAULT NULL;


================================================================================
DEFAULT CREDENTIALS
================================================================================

  Resident (after approval):
    Email    : (registered email)
    Password : user123  (temporary, resident can change via My Profile)

  Admin:
    Username : admin
    Password : admin123  ⚠️ Change before deploying to production!


================================================================================
UPLOADS FOLDER
================================================================================

  /uploads/
  - Stores proof of residency images uploaded during resident registration
  - Filenames are generated as: timestamp_uniqid.extension
    (e.g., 1718000000_abc123.jpg)
  - Folder is auto-created if it does not exist during registration


================================================================================
LOADING ANIMATIONS
================================================================================

  Page Load Animation:
  - Shown when visiting any dashboard page
  - Displays barangay logo with spinning red ring
  - Bouncing red dots with "Loading, please wait..." text
  - Fades out after page fully loads

  Login Loading Overlay:
  - Triggered only when credentials are verified correct via AJAX
  - Shows same logo animation with "Logging in..." message
  - Form submits after 5 seconds delay
  - Wrong credentials: no overlay, error message shown immediately

  Logout Animation:
  - Full page logout screen with barangay logo animation
  - Shows "Logging you out..." with bouncing dots
  - Redirects to login.php after 3 seconds

  Index Page Loading:
  - Triggered when clicking Login to Account or Create Account buttons
  - Shows same logo animation
  - Navigates to target page after 5 seconds


================================================================================
DEPLOYMENT INFORMATION
================================================================================

  Hosting     : InfinityFree (kesug.com)
  Live URL    : https://barangaygonzales.kesug.com/barangay_system/
  DB Host     : sql100.infinityfree.com
  DB Name     : if0_41421538_barangay_db
  DB Username : if0_41421538

  Files updated for deployment:
  ------------------------------
  1. database/config.php        — InfinityFree DB credentials
  2. Admin/admin_requests.php   — $site_url updated to kesug.com domain
  3. check_login.php            — Debug info removed


================================================================================
TECHNOLOGY STACK
================================================================================

  Backend   : PHP (procedural + MySQLi)
  Database  : MySQL
  Frontend  : HTML, CSS, Bootstrap 5, FontAwesome 6
  Email     : PHPMailer (via email_config.php)
  PDF       : wkhtmltopdf (optional) or browser Print/Save as PDF fallback
  Other     : Bootstrap Collapse for mobile sidebar, Bootstrap Tooltips


================================================================================
NOTES FOR DEVELOPERS
================================================================================

  1. Passwords are stored as plain text. Implement password_hash() for
     production security.

  2. Some SQL queries use string interpolation. Use prepared statements
     throughout for better security in production.

  3. check_login.php debug info has been removed for production.

  4. Default resident password 'user123' is sent via email upon approval.
     Residents are advised to change after first login.

  5. wkhtmltopdf is optional. System falls back to browser Print/Save as PDF.

  6. generate_document.php:
     - Admin always gets sealed document (sealed=1)
     - Resident never gets sealed document (sealed=0)
     - Uses full_name_request if filled, falls back to profile full_name

  7. notifications table requires resident_id DEFAULT NULL for earnings
     notifications (admin only).

  8. document_requests table requires full_name_request and sitio columns.
     Run ALTER TABLE to add if updating existing database.

  9. user_request.php requires hidden input name="submit_request" inside
     the form for PHP to detect form submission via confirmSubmit().


================================================================================
                 BARANGAY DOCUMENT SYSTEM - DATABASE README
                      Brgy. Gonzales, Tubao, La Union
================================================================================

DATABASE INFORMATION
--------------------
Database Name : if0_41421538_barangay_db (InfinityFree)
Engine        : InnoDB
Character Set : utf8mb4
Collation     : utf8mb4_general_ci


================================================================================
TABLES OVERVIEW
================================================================================

  Table Name            Description
  --------------------  -------------------------------------------------------
  admin                 Stores administrator login credentials
  residents             Stores registered resident accounts and approval status
  document_requests     Stores all document requests submitted by residents
  notifications         Stores status update notifications for residents


================================================================================
TABLE: admin
================================================================================

  Column      Type            Description
  ----------  --------------  -------------------------------------------------
  id          INT(11) AI PK   Auto-increment primary key
  username    VARCHAR(50)     Admin login username
  password    VARCHAR(255)    Admin login password
  full_name   VARCHAR(100)    Full name of the administrator

  Default Record:
  ---------------
  username  : admin
  password  : admin123  ⚠️ Change this before deploying to production!
  full_name : System Administrator


================================================================================
TABLE: residents
================================================================================

  Column        Type              Description
  ------------  ----------------  ----------------------------------------------
  id            INT(11) AI PK     Auto-increment primary key
  full_name     VARCHAR(100)      Resident's full name
  address       TEXT              Complete home address
  contact       VARCHAR(20)       Contact number
  email         VARCHAR(100)      Email address (unique)
  proof_image   VARCHAR(255)      Filename of uploaded proof of residency image
  password      VARCHAR(255)      Login password (default: user123)
  is_approved   TINYINT(1)        1 = Approved, 0 = Not yet approved
  is_rejected   TINYINT(1)        1 = Rejected, 0 = Not rejected
  is_pending    TINYINT(1)        1 = Pending approval, 0 = No longer pending
  created_at    TIMESTAMP         Date and time of registration

  Approval Status Logic:
  ----------------------
  is_pending=1, is_approved=0, is_rejected=0  → Newly registered, awaiting review
  is_pending=0, is_approved=1, is_rejected=0  → Approved, can login
  is_pending=0, is_approved=0, is_rejected=1  → Rejected, must re-register


================================================================================
TABLE: document_requests
================================================================================

  Column             Type           Description
  -----------------  -------------  --------------------------------------------
  id                 INT(11) AI PK  Auto-increment primary key
  resident_id        INT(11) FK     References residents(id)
  tracking_number    VARCHAR(20)    Unique tracking code (e.g. BRGY-ABC12345)
  document_type      ENUM           Type of document requested
  purpose            TEXT           Reason for requesting the document
  full_name_request  VARCHAR(100)   Full name entered by resident for document
  sitio              VARCHAR(100)   Sitio or place within the barangay
  age                VARCHAR(5)     Age of resident (Barangay Clearance only)
  civil_status       VARCHAR(20)    Civil status (Barangay Clearance only)
  years_of_residency VARCHAR(10)    Years of residency (Certificate only)
  extra_info         TEXT           Additional info (Indigency only)
  status             ENUM           Current status of the request
  price              DECIMAL(10,2)  Price of the document
  payment_status     VARCHAR(20)    Unpaid or Paid
  amount_paid        DECIMAL(10,2)  Amount paid by the resident
  request_date       TIMESTAMP      Date and time request was submitted
  updated_at         TIMESTAMP      Date and time of last status update

  ENUM Values — document_type:
  ----------------------------
  - Barangay Clearance       → P50.00
  - Certificate of Residency → P30.00
  - Indigency                → P20.00

  ENUM Values — status:
  ---------------------
  - Pending          → No email sent
  - Processing       → No email sent
  - Ready to Pick Up → Email sent with pickup date, time, reminders
  - Completed        → Email sent, payment auto set to Paid
  - Rejected         → Email sent with rejection notice


================================================================================
TABLE: notifications
================================================================================

  Column       Type          Description
  -----------  ------------  ---------------------------------------------------
  id           INT(11) AI PK Auto-increment primary key
  resident_id  INT(11) NULL  References residents(id), NULL for admin notifs
  type         VARCHAR(50)   'requests' or 'earnings'
  ref_id       INT(11) NULL  ID of the related document_request record
  message      TEXT          Notification message content (may contain HTML)
  is_read      TINYINT(1)    0 = Unread, 1 = Read
  created_at   TIMESTAMP     Date and time notification was created

  Notification Types:
  -------------------
  type = 'requests'  → Sent to resident when request status is updated
  type = 'earnings'  → Sent to admin sidebar when request is Completed
                       (resident_id is NULL)

  When Marked as Read:
  --------------------
  - Resident visits user_notifications.php → all resident notifications read
  - Admin visits admin_earnings.php        → all earnings notifications read


================================================================================
IMPORTANT NOTES FOR DEPLOYMENT
================================================================================

  1. CHANGE ADMIN PASSWORD
     Default password is 'admin123'. Change before going live.

  2. NOTIFICATIONS resident_id MUST ALLOW NULL
     Earnings notifications use resident_id = NULL.
     Ensure column is DEFAULT NULL.

  3. UPLOADS FOLDER
     /uploads/ must exist with write permissions (755 or 777).

  4. ADD ALL NEW COLUMNS
     Run this SQL if updating existing database:
     ALTER TABLE document_requests
     ADD COLUMN IF NOT EXISTS age VARCHAR(5) DEFAULT NULL,
     ADD COLUMN IF NOT EXISTS civil_status VARCHAR(20) DEFAULT NULL,
     ADD COLUMN IF NOT EXISTS extra_info TEXT DEFAULT NULL,
     ADD COLUMN IF NOT EXISTS years_of_residency VARCHAR(10) DEFAULT NULL,
     ADD COLUMN IF NOT EXISTS full_name_request VARCHAR(100) DEFAULT NULL,
     ADD COLUMN IF NOT EXISTS sitio VARCHAR(100) DEFAULT NULL;

  5. WKHTMLTOPDF (OPTIONAL)
     Install wkhtmltopdf for proper PDF generation.
     System falls back to browser Print/Save as PDF if not installed.

  6. PLAIN TEXT PASSWORDS
     Implement password_hash() for production security.

  7. SQL INJECTION RISK
     Use prepared statements for better security in production.

  8. HIDDEN SUBMIT INPUT
     user_request.php must have:
     <input type="hidden" name="submit_request" value="1">
     inside the form for PHP isset() check to work with confirmSubmit().


================================================================================
HOW TO IMPORT THIS DATABASE
================================================================================

  Option 1 - phpMyAdmin:
  ----------------------
  1. Open phpMyAdmin
  2. Click "New" to create a new database
  3. Name it: barangay_system (or your preferred name)
  4. Click "Import" tab
  5. Choose your .sql file
  6. Click "Go"

  Option 2 - MySQL Command Line:
  --------------------------------
  1. Open terminal/command prompt
  2. Run: mysql -u root -p
  3. Run: CREATE DATABASE barangay_system;
  4. Run: USE barangay_system;
  5. Run: SOURCE /path/to/your/file.sql;

  Option 3 - InfinityFree/kesug.com:
  ------------------------------------
  1. Log in to InfinityFree control panel
  2. Go to MySQL Databases
  3. Open phpMyAdmin for your database
  4. Click Import and upload your .sql file


================================================================================
DATABASE CONNECTION (database/config.php)
================================================================================

  Local Development:
  ------------------
  $host     = 'localhost';
  $dbname   = 'barangay_system';
  $username = 'root';
  $password = '';

  InfinityFree/kesug.com Production:
  ------------------------------------
  $host     = 'sql100.infinityfree.com';
  $dbname   = 'if0_41421538_barangay_db';
  $username = 'if0_41421538';
  $password = 'YOUR_PASSWORD_HERE';


================================================================================
END OF README
================================================================================