<?php
// DB connection
$pdo = new PDO("mysql:host=localhost;dbname=u754255289_Ecommerce", "u754255289_new", "taMalt@2");

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get search and category filter
$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';

// Get categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get products
$sql = "SELECT * FROM products WHERE 1 LIMIT 1000";

$params = [];

if (!empty($search)) {
    $sql .= " AND title LIKE :search";
    $params[':search'] = "%$search%";
}

if (!empty($category_id)) {
    $sql .= " AND category_id = :category_id";
    $params[':category_id'] = $category_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800&display=swap" rel="stylesheet">

<!-- Header -->
<header class="fixed top-0 left-0 w-full z-50 backdrop-blur bg-white/70 shadow-md">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    
    <!-- Logo Style Brand -->
    <div class="flex items-center space-x-2">
      <!-- Icon -->
      <div class="w-10 h-10 bg-indigo-600 text-white flex items-center justify-center rounded-lg shadow-md">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M13 5v14"></path>
        </svg>
      </div>

      <!-- Text Logo -->
      <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight" style="font-family: 'Montserrat', sans-serif;">
        <span class="text-gray-900">PRODUCT</span><span class="text-indigo-600">DEPOT</span>
      </h1>
    </div>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex space-x-8 text-base font-medium text-gray-700">
      <a href="index.php" class="hover:text-indigo-600">Home</a>
      <a href="about.html" class="hover:text-indigo-600">About</a>
      <a href="catagory.php" class="hover:text-indigo-600">Category</a>
      <a href="account.php" class="hover:text-indigo-600">Account</a>
    </nav>
  </div>
</header>


<!-- Mobile Bottom Navbar -->
<nav class="fixed bottom-0 left-0 w-full bg-white shadow-t md:hidden border-t z-50">
  <div class="flex justify-around items-center text-gray-600 text-sm font-medium py-2">
    <a href="index.php" class="flex flex-col items-center hover:text-indigo-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8" />
      </svg>
      Home
    </a>
    <a href="about.html" class="flex flex-col items-center hover:text-indigo-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      About
    </a>
    <a href="catagory.php" class="flex flex-col items-center hover:text-indigo-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z" />
      </svg>
      Catagory
    </a>
    <a href="account.php" class="flex flex-col items-center hover:text-indigo-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 018 16h8a4 4 0 012.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      Account
    </a>
  </div>
</nav>

<!-- Main Content -->
<section class="pt-32 pb-16 px-4 md:px-10">
  <div class="max-w-7xl mx-auto">

  <!-- Search + Filter -->
<form method="GET" class="mb-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  <div class="flex items-center gap-3 bg-white rounded-full border-2 border-indigo-600 shadow px-6 py-4">
    <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Search all products..." class="w-full text-lg font-medium focus:outline-none placeholder-gray-400" />
  </div>

  <div>
    <select name="category_id" class="w-full text-lg font-medium border-2 border-indigo-600 rounded-full px-6 py-4 bg-white shadow focus:outline-none">
      <option value="">All Categories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id']; ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div>
    <button type="submit" class="w-full bg-indigo-600 text-white font-semibold px-6 py-4 rounded-full hover:bg-indigo-700 transition">
      Apply Filter
    </button>
  </div>
</form>


<div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
  <?php if (count($products) > 0): ?>
    <?php foreach ($products as $row): ?>
      <div class="bg-white rounded-xl shadow p-3 pt-5 relative group hover:shadow-md transition duration-200 flex flex-col">
        
        <!-- Badge -->
        <div class="absolute top-2 left-2">
          <span class="bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-md shadow">
            <?= htmlspecialchars($row['badge']); ?>
          </span>
        </div>

        <!-- Product Image -->
        <div class="h-44 w-full mb-3 rounded-md overflow-hidden bg-gray-100">
          <img src="uploads/<?= htmlspecialchars($row['image']); ?>"
               alt="<?= htmlspecialchars($row['title']); ?>"
               class="h-full w-full object-cover" />
        </div>

        <!-- Title -->
        <h3 class="text-sm font-semibold mb-1 leading-tight"><?= htmlspecialchars($row['title']); ?></h3>

        <!-- Description (truncated) -->
        <p class="text-xs text-gray-600 mb-2 truncate"><?= htmlspecialchars($row['description']); ?></p>

       <!-- Get Best Deal Sticker (Small & Sticker-Style) -->
<div class="mb-4">
  <div class="inline-block px-3 py-1 text-xs font-semibold text-white bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full shadow-md border border-white rotate-[-3deg] hover:rotate-0 transition-transform duration-300">
    🎉 Get Best Deal
  </div>
</div>


        <!-- Save Tag -->
        <div class="text-green-700 bg-green-100 text-[10px] px-2 py-0.5 rounded-full font-medium mb-3 inline-block">
          Save <?= round((($row['original_price'] - $row['price']) / $row['original_price']) * 100); ?>%
        </div>

        <!-- View Button (Always at Bottom) -->
        <a href="product.php?id=<?= $row['id']; ?>"
           class="mt-auto block text-center bg-blue-500 hover:bg-blue-600 text-white py-1 rounded-md text-xs font-semibold">
          View
        </a>

      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="text-center col-span-full text-gray-500">
      No products found for "<strong><?= htmlspecialchars($search); ?></strong>"
    </p>
  <?php endif; ?>
</div>



<footer class="bg-gray-900 text-gray-300 pt-12 pb-8">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
    
    <!-- Logo & About -->
    <div>
      <h2 class="text-2xl font-bold text-white mb-3" style="font-family: 'Montserrat', sans-serif;">
        PRODUCT<span class="text-indigo-500">DEPOT</span>
      </h2>
      <p class="text-sm leading-relaxed">
        Your one-stop destination for top quality products at unbeatable prices. Trusted by thousands of customers across India.
      </p>
    </div>

    <!-- Useful Links -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Useful Links</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="index.php" class="hover:text-indigo-400 transition">Home</a></li>
        <li><a href="about.html" class="hover:text-indigo-400 transition">About</a></li>
        <li><a href="catagory.php" class="hover:text-indigo-400 transition">Category</a></li>
        <li><a href="account.php" class="hover:text-indigo-400 transition">Account</a></li>
      </ul>
    </div>

    <!-- Customer Support -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Support</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-indigo-400 transition">Help Center</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Privacy Policy</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Terms & Conditions</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Contact Us</a></li>
      </ul>
    </div>

    <!-- Stay Connected -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Connect With Us</h3>
      <p class="text-sm mb-3">Follow us on social media for updates and offers.</p>
      <div class="flex space-x-4">
        <a href="#" class="hover:text-indigo-500 transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22 5.75c-.8.36-1.66.6-2.56.71a4.48 4.48 0 001.98-2.48 8.95 8.95 0 01-2.83 1.08A4.46 4.46 0 0015.5 4a4.5 4.5 0 00-4.5 4.5c0 .36.04.7.11 1.03A12.75 12.75 0 013 5.11a4.5 4.5 0 001.39 6.01 4.48 4.48 0 01-2.04-.56v.06a4.5 4.5 0 003.61 4.42 4.46 4.46 0 01-2.03.08 4.5 4.5 0 004.2 3.12 9 9 0 01-5.56 1.91A9.05 9.05 0 012 19.45a12.73 12.73 0 006.88 2.02c8.27 0 12.79-6.85 12.79-12.79l-.01-.58A9.2 9.2 0 0024 4.56a9 9 0 01-2.61.71A4.52 4.52 0 0022 5.75z"/>
          </svg>
        </a>
        <a href="#" class="hover:text-indigo-500 transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12a9.99 9.99 0 0015.19 8.46l4.38 1.54-1.54-4.38A9.97 9.97 0 0022 12z"/>
          </svg>
        </a>
        <a href="#" class="hover:text-indigo-500 transition">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19.75 2H4.25A2.25 2.25 0 002 4.25v15.5A2.25 2.25 0 004.25 22h15.5A2.25 2.25 0 0022 19.75V4.25A2.25 2.25 0 0019.75 2zM8 18.25H5.75v-8.5H8v8.5zm-1.13-9.75a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5zM18.25 18.25h-2.25v-4.25c0-1.01-.82-1.83-1.83-1.83s-1.83.82-1.83 1.83v4.25H10.5v-8.5h2.25v1.25c.63-.88 1.67-1.45 2.75-1.45 2.21 0 4 1.79 4 4v4.7z"/>
          </svg>
        </a>
      </div>
    </div>

  </div>

  <!-- Bottom -->
  <div class="mt-8 border-t border-gray-700 pt-4 text-center text-sm text-gray-500">
    &copy; 2025 PRODUCTDEPOT. All rights reserved.
  </div>
</footer>


</body>
</html>


