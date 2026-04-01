<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$mobile = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile = ?");
    $stmt->execute([$mobile]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "User not found.";
        exit;
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>My Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: #6366f1;
      box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3);
    }
  </style>
</head>
<body class="bg-gradient-to-tr from-indigo-100 via-white to-purple-100 text-gray-800 min-h-screen p-4">

<div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-xl mt-6">
  <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center">👤 My Profile</h2>

  <form action="update_profile.php" method="POST" class="space-y-4">
    <!-- Personal Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700">Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">Mobile</label>
        <input type="text" name="mobile" value="<?= htmlspecialchars($user['mobile'] ?? '', ENT_QUOTES) ?>" readonly class="w-full mt-1 p-3 rounded-lg border border-gray-300 bg-gray-100">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">Password</label>
        <input type="password" name="password" placeholder="Leave blank to keep old" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
    </div>
    <!-- Replace this block in the HTML form section where address is handled -->
<div class="md:col-span-2">
  
  <div class="flex flex-col gap-2 mt-1">
   
    
    <!-- 📍 Select from Map button -->
    <button type="button" onclick="openMap()" class="w-full sm:w-max px-4 py-2 bg-emerald-500 text-white rounded-lg font-semibold shadow hover:bg-emerald-600 transition text-sm">
      📍 Select from Map
    </button>
  </div>
</div>


    <!-- Address Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
      <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-gray-700">Street Address</label>
        <input type="text" name="street" value="<?= htmlspecialchars($user['street'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">City</label>
        <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">District</label>
        <input type="text" name="district" value="<?= htmlspecialchars($user['district'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">State</label>
        <input type="text" name="state" value="<?= htmlspecialchars($user['state'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">PIN Code</label>
        <input type="text" name="pin_code" value="<?= htmlspecialchars($user['pin_code'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700">Landmark</label>
        <input type="text" name="landmark" value="<?= htmlspecialchars($user['landmark'] ?? '', ENT_QUOTES) ?>" class="w-full mt-1 p-3 rounded-lg border border-gray-300">
      </div>
    </div>

    <!-- Submit -->
    <div class="text-center mt-6">
      <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold shadow-md hover:bg-indigo-700 transition">
        💾 Save Changes
      </button>
    </div>
  </form>
</div>
<script>
function openMap() {
  alert("Map integration is under development.\nYou can link this to Google Maps Picker or a modal popup.");
  
  // Future integration idea (example):
  // 1. Open modal with embedded map
  // 2. On marker drop, fill `#street` input with address
}
</script>


</body>
</html>
