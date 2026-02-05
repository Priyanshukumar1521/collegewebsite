<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>College Management System</title>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="stylesheet" href="/assets/fonts/fontawesome.css">
</head>

<body>
  <header>
    <div class="header">
      <div class="logo">
        <img src="assets/images/logoc.png" alt="College Logo" width="100">
        <h1>G.I.C College </h1>
      </div>
      <nav>
        <a href="/index.php">Home</a>
        <a href="/college_management/about.php">About</a>
        <a href="/college_management/contact.php">Contact</a>
        <a href="/college_management/register.php">Register</a>
      </nav>
    </div>
  </header>
  <main>