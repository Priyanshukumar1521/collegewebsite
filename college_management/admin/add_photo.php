<?php
$imagesDir = "../assets/images/";

// Upload Logic
if (isset($_POST['submit'])) {
    $filename = basename($_FILES["image"]["name"]);
    $target_file = $imagesDir . $filename;
    $uploadOk = 1;

    // Validate image
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["image"]["tmp_name"]);

    if ($check === false) {
        echo "❌ File is not an image.<br>";
        $uploadOk = 0;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowed)) {
        echo "❌ Only JPG, JPEG, PNG & GIF allowed.<br>";
        $uploadOk = 0;
    }

    if ($uploadOk) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            echo "✅ Image uploaded successfully!<br>";
        } else {
            echo "❌ Error uploading image.<br>";
        }
    }
}

// Delete Logic
if (isset($_GET['delete'])) {
    $fileToDelete = basename($_GET['delete']);
    $filePath = $imagesDir . $fileToDelete;
    if (file_exists($filePath)) {
        unlink($filePath);
        echo "✅ Image deleted successfully!<br>";
    } else {
        echo "❌ File not found.<br>";
    }
}

// Fetch all images
$images = array_diff(scandir($imagesDir), array('.', '..'));
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Images</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <!-- <style>
        .image-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        .image-card {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .image-card img {
            max-width: 150px;
            height: auto;
            display: block;
            margin-bottom: 10px;
        }

        .delete-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
        }
    </style> -->
</head>

<body>
    <h2>Upload Image</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <input type="submit" name="submit" value="Upload">
    </form>

    <h3>Uploaded Images</h3>
    <div class="gallery-grid">
        <?php foreach ($images as $img): ?>
            <div class="image-card">
                <img src="<?= $imagesDir . $img ?>" alt="<?= $img ?>">
                <form method="GET" onsubmit="return confirm('Are you sure you want to delete this image?');">
                    <input type="hidden" name="delete" value="<?= $img ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <br>
    <a href="dashboard.php" class="back">← Back to Dashboard</a>
</body>

</html>
