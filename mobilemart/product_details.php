<?php
include('includes/db.php');

// ✅ Step 1: Validate the product ID safely
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Invalid product ID.");
}

$product_id = intval($_GET['id']); // Convert to integer for security

// ✅ Step 2: Query the product
$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
  die("Product not found!");
}

$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MobileMart | <?php echo htmlspecialchars($row['name']); ?></title>
  <link rel="stylesheet" href="assets/css/style.css"> <!-- ✅ fixed file name -->
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f9f9f9; color: #333; }
    header { background: #222; color: #fff; padding: 15px; text-align: center; }
    nav a { color: #fff; margin: 0 15px; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
    .product-container { display: flex; flex-wrap: wrap; justify-content: center; align-items: flex-start; padding: 40px; gap: 40px; }
    .product-container img { width: 320px; height: 320px; border-radius: 10px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .product-details { max-width: 500px; }
    .product-details h2 { margin-bottom: 10px; font-size: 28px; }
    .price { color: #007bff; font-weight: bold; font-size: 22px; margin: 10px 0; }
    .back-btn { display: inline-block; margin-top: 20px; background: #007bff; color: #fff; padding: 10px 15px; text-decoration: none; border-radius: 5px; transition: background 0.2s; }
    .back-btn:hover { background: #0056b3; }
  </style>
</head>
<body>

<header>
  <h1>MobileMart</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="about.php">About</a>
  </nav>
</header>

<div class="product-container">
  <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
  <div class="product-details">
    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
    <p><strong>Brand:</strong> <?php echo htmlspecialchars($row['brand']); ?></p>
    <p class="price">$<?php echo htmlspecialchars($row['price']); ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
    <a href="products.php" class="back-btn">← Back to Products</a>
  </div>
</div>

<footer style="text-align:center; padding:15px; background:#f2f2f2;">
  <p>&copy; 2025 MobileMart. All Rights Reserved.</p>
</footer>

</body>
</html>
