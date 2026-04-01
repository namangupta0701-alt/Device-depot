<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db.php';

// Fetch categories for dropdown
$cat_stmt = $pdo->query("SELECT id, name FROM categories");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['add'])) {
    // Image Upload
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName);
    }

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO products (title, description, image, price, original_price, badge, min_order_qty, category_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $imageName,
        $_POST['price'],
        $_POST['original_price'],
        $_POST['badge'],
        $_POST['min_order_qty'],
        $_POST['category_id']
    ]);

    header("Location: product-management.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="w-full max-w-7xl mx-auto px-4 py-6">
    <div class="bg-white shadow rounded-lg p-6">
      <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">🛒 Add New Product</h1>

      <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" name="title" placeholder="Product Title" required class="border p-2 rounded w-full">
        
        <input type="file" name="image" accept="image/*" required class="border p-2 rounded bg-white w-full">
        
        <input type="text" name="badge" placeholder="Badge (e.g., Limited Deal)" class="border p-2 rounded w-full">

        <textarea name="description" placeholder="Description" required class="border p-2 rounded md:col-span-3 w-full"></textarea>

        <input type="number" step="0.01" name="price" placeholder="Price (₹)" required class="border p-2 rounded w-full">
        
        <input type="number" step="0.01" name="original_price" placeholder="Original Price (₹)" class="border p-2 rounded w-full">
        
        <input type="number" name="min_order_qty" placeholder="Min Order Quantity" class="border p-2 rounded w-full">
        
        <!-- ✅ Category Dropdown -->
        <select name="category_id" required class="border p-2 rounded w-full">
          <option value="">Select Category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>

        <div class="md:col-span-3 text-center">
          <button type="submit" name="add" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded transition">
            ✅ Add Product
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
