<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}

include('../includes/db.php');

// ---------- Handle Add Product ----------
if (isset($_POST['action']) && $_POST['action'] === 'add') {
  $name = $_POST['name'];
  $brand = ($_POST['brand'] === 'other') ? $_POST['custom_brand'] : $_POST['brand'];
  $price = $_POST['price'];
  $description = $_POST['description'];

  $image_name = '';
  if (!empty($_FILES['image']['name'])) {
    $target_dir = "../assets/images/";
    $image_name = basename($_FILES['image']['name']);
    $target_file = $target_dir . $image_name;
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
  }

  $conn->query("INSERT INTO products (name, brand, price, description, image)
                VALUES ('$name', '$brand', '$price', '$description', '$image_name')");
  echo "<script>alert('Product added successfully!'); window.location='index.php';</script>";
}

// ---------- Handle Edit Product ----------
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
  $id = intval($_POST['id']);
  $name = $_POST['name'];
  $brand = ($_POST['brand'] === 'other') ? $_POST['custom_brand'] : $_POST['brand'];
  $price = $_POST['price'];
  $description = $_POST['description'];

  $result = $conn->query("SELECT image FROM products WHERE product_id=$id");
  $row = $result->fetch_assoc();
  $image_name = $row['image'];

  if (!empty($_FILES['image']['name'])) {
    $target_dir = "../assets/images/";
    $image_name = basename($_FILES['image']['name']);
    $target_file = $target_dir . $image_name;
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
  }

  $conn->query("UPDATE products SET 
      name='$name', brand='$brand', price='$price', description='$description', image='$image_name'
      WHERE product_id=$id");
  echo "<script>alert('Product updated successfully!'); window.location='index.php';</script>";
}

// ---------- Handle Delete Product ----------
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $result = $conn->query("SELECT image FROM products WHERE product_id=$id");
  $row = $result->fetch_assoc();
  $image_path = "../assets/images/" . $row['image'];
  if (file_exists($image_path)) unlink($image_path);
  $conn->query("DELETE FROM products WHERE product_id=$id");
  echo "<script>alert('Product deleted successfully!'); window.location='index.php';</script>";
}

// ---------- Fetch All Products ----------
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MobileMart Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: #f4f4f4; }
header { background: #222; color: #fff; text-align: center; padding: 15px; }
.container { padding: 30px; max-width: 1000px; margin: 0 auto; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
th { background: #007bff; color: #fff; }
tr:nth-child(even) { background: #f9f9f9; }
.btn { padding: 6px 10px; border-radius: 5px; text-decoration: none; color: #fff; }
.add-btn { background: #28a745; margin-bottom: 10px; display: inline-block; }
.edit-btn { background: #007bff; }
.delete-btn { background: #dc3545; }
form { margin-top: 20px; background: #fff; padding: 20px; border-radius: 10px; }
input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
button { background: #28a745; color: #fff; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
button:hover { background: #218838; }
h2 { text-align: center; margin-bottom: 10px; }
.custom-brand { display: none; margin-top: 10px; }
</style>
</head>
<body>

<header>
  <h1 style="display:inline-block; margin:0;">MobileMart Admin Dashboard</h1>
  <a href="logout.php" class="logout-btn" style="float:right; margin-right:20px;">Logout</a>
</header>

<div class="container">

  <!-- Add Product Form -->
  <h2>Add New Product</h2>
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Brand:</label>
    <select name="brand" id="brandSelect" required onchange="toggleCustomBrand(this.value, 'customBrandAdd')">
      <option value="">-- Select Brand --</option>
      <option value="Apple">Apple</option>
      <option value="Samsung">Samsung</option>
      <option value="OnePlus">OnePlus</option>
      <option value="Xiaomi">Xiaomi</option>
      <option value="other">Other</option>
    </select>
    <input type="text" id="customBrandAdd" name="custom_brand" class="custom-brand" placeholder="Enter custom brand">

    <label>Price ($):</label>
    <input type="number" name="price" step="0.01" required>

    <label>Description:</label>
    <textarea name="description" rows="3" required></textarea>

    <label>Image:</label>
    <input type="file" name="image" accept="image/*" required>

    <button type="submit">Add Product</button>
  </form>

  <!-- Product List -->
  <h2>All Products</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Brand</th>
      <th>Price</th>
      <th>Description</th>
      <th>Actions</th>
    </tr>
    <?php while($row = $products->fetch_assoc()) { 
      $brand = htmlspecialchars($row['brand']);
      $isOther = !in_array($brand, ['Apple', 'Samsung', 'OnePlus', 'Xiaomi']);
    ?>
      <tr>
        <td><?php echo $row['product_id']; ?></td>
        <td><img src="../assets/images/<?php echo $row['image']; ?>" width="60"></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($brand); ?></td>
        <td>$<?php echo htmlspecialchars($row['price']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>
        <td>
          <!-- Inline edit form -->
          <form action="" method="POST" enctype="multipart/form-data" style="margin:0;">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?php echo $row['product_id']; ?>">
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

            <select name="brand" onchange="toggleCustomBrand(this.value, 'customBrand<?php echo $row['product_id']; ?>')">
              <option value="Apple" <?php if($brand=='Apple') echo 'selected'; ?>>Apple</option>
              <option value="Samsung" <?php if($brand=='Samsung') echo 'selected'; ?>>Samsung</option>
              <option value="OnePlus" <?php if($brand=='OnePlus') echo 'selected'; ?>>OnePlus</option>
              <option value="Xiaomi" <?php if($brand=='Xiaomi') echo 'selected'; ?>>Xiaomi</option>
              <option value="other" <?php if($isOther) echo 'selected'; ?>>Other</option>
            </select>
            <input type="text" id="customBrand<?php echo $row['product_id']; ?>" name="custom_brand"
              class="custom-brand" placeholder="Enter custom brand"
              value="<?php echo $isOther ? htmlspecialchars($brand) : ''; ?>"
              style="display: <?php echo $isOther ? 'block' : 'none'; ?>;">

            <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($row['price']); ?>" required>
            <input type="text" name="description" value="<?php echo htmlspecialchars($row['description']); ?>" required>
            <input type="file" name="image" accept="image/*">
            <button type="submit" class="btn edit-btn">Update</button>
            <a href="?delete=<?php echo $row['product_id']; ?>" class="btn delete-btn" onclick="return confirm('Delete this product?')">Delete</a>
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>

</div>

<script>
function toggleCustomBrand(value, inputId) {
  const input = document.getElementById(inputId);
  input.style.display = (value === 'other') ? 'block' : 'none';
}
</script>

</body>
</html>
