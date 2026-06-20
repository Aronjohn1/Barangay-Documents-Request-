<?php
// PHPMailer Configuration
// Note: User needs to provide their own Gmail and App Password for this to work in XAMPP

// Include PHPMailer classes (Assuming PHPMailer is in a folder named 'vendor/phpmailer/phpmailer/src/')
// For XAMPP, users usually install via composer or download the source.
// I will provide the structure as if it's in a 'phpmailer' folder.


// PHPMailer Configuration
// __DIR__ ensures the path is correct even if called from subfolders

require __DIR__ . '../phpmailer/Exception.php';
require __DIR__ . '../phpmailer/PHPMailer.php';
require __DIR__ . '../phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_email($to, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = ''; //insert mo yung gmail dito 
       $mail->Password = ''; //generate the app name password here the link : https://myaccount.google.com/apppasswords
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;


    
        $mail->setFrom('gadongmark7@gmail.com', 'Barangay Document System');
        $mail->addAddress($to);

    
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
  } catch (Exception $e) {
    
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    return false;
}
}
?>
