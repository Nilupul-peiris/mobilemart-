<?php include('includes/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MobileMart | Home</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <h1>MobileMart</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="about.php">About</a>
    <a href="admin/login.php" class="btn" style="background:#333; margin-top:10px;">Admin Login</a>
  </nav>
</header>

<!-- Hero Section -->
<div class="hero">
  <h1>Welcome to MobileMart</h1>
  <p>Your One-Stop Shop for the Latest Smartphones</p>
  <a href="products.php" class="btn">Shop Now</a>
</div>

<!-- Featured Products -->
<div class="featured-section">
  <h2>Featured Products</h2>
  <div class="products-container">
    <?php
      $sql = "SELECT * FROM products LIMIT 4";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "
          <div class='card'>
            <img src='assets/images/" . $row['image'] . "' alt='" . $row['name'] . "'>
            <h3>" . $row['name'] . "</h3>
            <p>" . $row['brand'] . "</p>
            <p class='price'>$ " . $row['price'] . "</p>
            <a href='product_details.php?id=" . $row['product_id'] . "' class='btn'>View Details</a>
          </div>
          ";
        }
      } else {
        echo "<p>No featured products available.</p>";
      }

      $conn->close();
    ?>
  </div>
</div>

<footer>
  <p>&copy; 2025 MobileMart. All Rights Reserved.</p>
</footer>

</body>
</html>
