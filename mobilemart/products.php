<?php include('includes/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MobileMart | Products</title>
  <link rel="stylesheet" href="assets/css/style.css">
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

<!-- Search and Filter -->
<div class="search-filter">
  <form method="GET" action="">
    <input type="text" name="search" placeholder="Search by name..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    <select name="brand">
      <option value="">All Brands</option>
      <option value="Apple" <?php if(isset($_GET['brand']) && $_GET['brand']=='Apple') echo 'selected'; ?>>Apple</option>
      <option value="Samsung" <?php if(isset($_GET['brand']) && $_GET['brand']=='Samsung') echo 'selected'; ?>>Samsung</option>
      <option value="OnePlus" <?php if(isset($_GET['brand']) && $_GET['brand']=='OnePlus') echo 'selected'; ?>>OnePlus</option>
      <option value="Xiaomi" <?php if(isset($_GET['brand']) && $_GET['brand']=='Xiaomi') echo 'selected'; ?>>Xiaomi</option>
    </select>
    <button type="submit">Filter</button>
  </form>
</div>

<div class="container">
  <?php
  $search = isset($_GET['search']) ? $_GET['search'] : '';
  $brand = isset($_GET['brand']) ? $_GET['brand'] : '';

  $sql = "SELECT * FROM products WHERE 1";

  if (!empty($search)) {
    $sql .= " AND name LIKE '%$search%'";
  }

  if (!empty($brand)) {
    $sql .= " AND brand='$brand'";
  }

  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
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
    echo "<p>No products found.</p>";
  }

  $conn->close();
  ?>
</div>

<footer>
  <p>&copy; 2025 MobileMart. All Rights Reserved.</p>
</footer>

</body>
</html>
