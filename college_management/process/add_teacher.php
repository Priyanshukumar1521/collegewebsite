<?php
include('../includes/db.php');
// include('../includes/mail_config.php'); // PHPMailer config

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];

// Random password generator
// $plain_password = substr(md5(uniqid()), 0, 8);
// $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
$hashed_password = password_hash('teacher123', PASSWORD_DEFAULT);

// Insert teacher data
$query = "INSERT INTO teachers (name, email, password, subject) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssss", $name, $email, $hashed_password, $subject);
$stmt->execute();
header("Location: ../admin/manage_teachers.php?msg=added_and_mailed");
// Send email to teacher
// $mail->addAddress($email, $name);
// $mail->Subject = "Your Teacher Login Credentials";
// $mail->Body = "Dear $name,\n\nYour teacher account has been created.\n\nLogin Email: $email\nPassword: $plain_password\nLogin here: https://yourdomain.com/teacher/login.php";

// if ($mail->send()) {
//     header("Location: ../admin/manage_teachers.php?msg=added_and_mailed");
// } else {
//     header("Location: ../admin/manage_teachers.php?msg=added_but_email_failed");
// }

?>