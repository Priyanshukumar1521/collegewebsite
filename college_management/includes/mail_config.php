<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // if using composer

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your@gmail.com';           // Gmail
    $mail->Password = 'your_app_password';       // Gmail App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('your@gmail.com', 'College Admin');
    $mail->isHTML(false); // Send as plain text
} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
