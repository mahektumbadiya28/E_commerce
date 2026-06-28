<?php 
include('includes/header.php'); 
include('includes/db.php');

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

echo "<h1>Shop All Products</h1>";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div>
                <h3>" . $row['name'] . "</h3>
                <p>Price: ₹" . $row['price'] . "</p>
                <a href='product.php?id=" . $row['id'] . "'>View</a>
              </div><hr>";
    }
} else {
    echo "No products found.";
}

include('includes/footer.php'); 
?>
