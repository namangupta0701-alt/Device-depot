<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$mobile = $_SESSION['user_id'];

try {
    $u = $pdo->prepare("SELECT * FROM users WHERE mobile = ?");
    $u->execute([$mobile]);
    $user = $u->fetch(PDO::FETCH_ASSOC);
    if (!$user) die("User not found.");

    $o = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
    $o->execute([$user['id']]);
    $orders = $o->fetchAll(PDO::FETCH_ASSOC);

    $q = $pdo->prepare("SELECT qr.*, p.title 
                        FROM quote_requests qr 
                        LEFT JOIN products p ON qr.product_id = p.id 
                        WHERE qr.user_id = ? ORDER BY qr.id DESC");
    $q->execute([$mobile]);
    $quotes = $q->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account - Supreme Wallet</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-sky-100 via-white to-sky-50 text-gray-800 min-h-screen">

<div class="max-w-5xl mx-auto p-4">
  <div class="bg-white p-6 rounded-3xl shadow-2xl mt-10 border border-sky-200">
    <h1 class="text-3xl font-bold text-sky-700 mb-6 text-center">👤 Welcome, <?= htmlspecialchars($user['full_name']) ?></h1>

    <!-- User Details -->
    <div class="grid md:grid-cols-2 gap-4 text-sm md:text-base border border-sky-100 rounded-xl p-5 bg-sky-50">
      <div><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
      <div><strong>Mobile:</strong> <?= htmlspecialchars($user['mobile']) ?></div>
      <div class="md:col-span-2"><strong>Address:</strong> <?= htmlspecialchars(join(', ', array_filter([$user['street'],$user['city'],$user['district'],$user['state'],$user['pin_code']]))) ?></div>
    </div>

    <!-- Tabs -->
    <div class="flex justify-center mt-8 border-b border-sky-200">
      <button onclick="showTab('orders')" id="tab-orders" class="py-2 px-4 font-semibold text-sky-600 border-b-2 border-sky-600">📦 Order History</button>
      <button onclick="showTab('quotes')" id="tab-quotes" class="py-2 px-4 font-semibold text-gray-500 hover:text-sky-600">💬 Quotation Requests</button>
    </div>

    <!-- Orders Tab -->
    <div id="orders" class="mt-6">
      <?php if (count($orders) > 0): ?>
      <table class="w-full text-sm md:text-base text-left border-collapse shadow-md rounded-lg overflow-hidden">
        <thead class="bg-sky-100 text-sky-900">
          <tr>
            <th class="p-3">#</th>
            <th class="p-3">Order No</th>
            <th class="p-3">Date</th>
            <th class="p-3">Total (₹)</th>
            <th class="p-3">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($orders as $i => $ord): ?>
          <tr class="<?= $i % 2 === 0 ? 'bg-white' : 'bg-sky-50' ?>">
            <td class="p-3"><?= $i+1 ?></td>
            <td class="p-3"><?= htmlspecialchars($ord['order_number']) ?></td>
            <td class="p-3"><?= date('d M Y H:i', strtotime($ord['order_date'] ?? '')) ?></td>
            <td class="p-3"><?= number_format($ord['total_amount'],2) ?></td>
            <td class="p-3"><?= htmlspecialchars($ord['status']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- 🔵 Razorpay Payment Button -->
      <div class="flex justify-center mt-6">
        <a href="https://rzp.io/l/your-link" target="_blank"
           class="bg-green-600 hover:bg-green-700 transition text-white px-6 py-2 rounded-full font-semibold shadow-md">
          💸 Pay Now with Razorpay
        </a>
      </div>

      <?php else: ?>
        <p class="text-gray-500 text-center py-4">You have no orders yet.</p>
      <?php endif; ?>
    </div>

    <!-- Quotes Tab -->
    <div id="quotes" class="hidden mt-6">
      <?php if (count($quotes) > 0): ?>
      <table class="w-full text-sm md:text-base text-left border-collapse shadow-md rounded-lg overflow-hidden">
        <thead class="bg-purple-100 text-purple-900">
          <tr>
            <th class="p-3">#</th>
            <th class="p-3">Product</th>
            <th class="p-3">Qty</th>
            <th class="p-3">Requested On</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($quotes as $i => $qt): ?>
          <tr class="<?= $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' ?>">
            <td class="p-3"><?= $i+1 ?></td>
            <td class="p-3"><?= htmlspecialchars($qt['title'] ?? 'Unknown') ?></td>
            <td class="p-3"><?= intval($qt['quantity']) ?></td>
            <td class="p-3"><?= date('d M Y H:i', strtotime($qt['requested_at'] ?? '')) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php else: ?>
        <p class="text-gray-500 text-center py-4">No quotation requests yet.</p>
      <?php endif; ?>
    </div>

  </div>
</div>
<!-- ✅ Responsive CTA Section Start -->
<section class="bg-gradient-to-r from-pink-500 to-violet-600 py-12 px-4 rounded-xl shadow-xl mx-auto max-w-5xl my-10">
  <div class="flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-left">
    <!-- CTA Text -->
    <div class="flex-1">
      <h2 class="text-white text-3xl md:text-4xl font-bold mb-3">Let’s Elevate Your Brand Today!</h2>
      <p class="text-white text-lg md:text-xl">Talk to our team or start on WhatsApp to grow your business digitally.</p>
    </div>

    <!-- CTA Buttons -->
    <div class="flex-1 flex flex-col md:flex-row gap-4 justify-center md:justify-end mt-6 md:mt-0">
      <a href="https://wa.me/919041114379" target="_blank" class="bg-white text-pink-600 font-semibold px-6 py-3 rounded-full hover:bg-pink-100 transition shadow-md text-center">
        Pay Now
      </a>
      <a href="tel:07679703713" class="bg-black text-white font-semibold px-6 py-3 rounded-full hover:bg-gray-800 transition shadow-md text-center">
        Pay Now
      </a>
    </div>
  </div>
</section>
<!-- ✅ Responsive CTA Section End -->

<!-- Tab Switch Script -->
<script>
function showTab(tabId) {
  const orders = document.getElementById('orders');
  const quotes = document.getElementById('quotes');
  const tabOrders = document.getElementById('tab-orders');
  const tabQuotes = document.getElementById('tab-quotes');

  if (tabId === 'orders') {
    orders.classList.remove('hidden');
    quotes.classList.add('hidden');
    tabOrders.classList.add('text-sky-600', 'border-b-2', 'border-sky-600');
    tabQuotes.classList.remove('text-sky-600', 'border-b-2', 'border-sky-600');
    tabQuotes.classList.add('text-gray-500');
  } else {
    orders.classList.add('hidden');
    quotes.classList.remove('hidden');
    tabQuotes.classList.add('text-sky-600', 'border-b-2', 'border-sky-600');
    tabOrders.classList.remove('text-sky-600', 'border-b-2', 'border-sky-600');
    tabOrders.classList.add('text-gray-500');
  }
}
</script>

</body>
</html>
