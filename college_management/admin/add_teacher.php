<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body>
    <h2>Add Teacher</h2>
    <form class="add-teacher" action="../process/add_teacher.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="add_teacher" value="Add Teacher">
    </form>

    <a href="dashboard.php" class="back">← Back</a>
</body>

</html>