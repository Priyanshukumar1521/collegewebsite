<?php
if (isset($_POST['send'])) {
    include '../includes/db.php';

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, subject, message, created_at)
              VALUES ('$name', '$email', '$subject', '$message', NOW())";

    if (mysqli_query($conn, $query)) {
        header("Location: ../contact.php?msg=Message sent successfully.");
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    header("Location: ../contact.php");
    exit();
}
