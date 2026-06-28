<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $about = $_POST['about'];
    $price = floatval($_POST['price']);

    if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
        $imgName = $_FILES['img']['name'];
        $imgTmp = $_FILES['img']['tmp_name'];
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($imgName);

        if (move_uploaded_file($imgTmp, $targetFile)) {
            $stmt = $con->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $name, $about, $price, $imgName);
            if ($stmt->execute()) {
                echo "✅ Product inserted successfully!";
            } else {
                echo "❌ Error: " . $stmt->error;
            }
        } else {
            echo "❌ Image upload failed.";
        }
    } else {
        echo "❌ No image selected or upload error.";
    }
}

?>
<?php

    // $nameofdb = (string)readline(" name of Data Base: ");
    ?>