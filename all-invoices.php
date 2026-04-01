<?php
require 'db.php';

// Fetch all saved invoices, joined with user name
$stmt = $pdo->query("
  SELECT i.id, i.user_id, i.total_amount, i.created_at, u.full_name 
  FROM invoices i
  LEFT JOIN users u ON i.user_id = u.mobile
  ORDER BY i.id DESC
");
$invoices = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <title>All Invoices - productdepot.in</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">📋 All Invoices - productdepot.in</h1>

    <div class="overflow-x-auto">
      <table class="min-w-full text-sm border border-gray-300">
        <thead class="bg-gray-200 text-gray-700">
          <tr>
            <th class="border p-2">Invoice ID</th>
            <th class="border p-2">Customer Name</th>
            <th class="border p-2">Mobile</th>
            <th class="border p-2">Total Amount</th>
            <th class="border p-2">Date</th>
            <th class="border p-2">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($invoices as $inv): ?>
          <tr class="hover:bg-gray-50">
            <td class="border p-2 text-center"><?= $inv['id'] ?></td>
            <td class="border p-2"><?= htmlspecialchars($inv['full_name'] ?? 'N/A') ?></td>
            <td class="border p-2 text-center"><?= $inv['user_id'] ?></td>
            <td class="border p-2 text-right">₹<?= number_format($inv['total_amount'], 2) ?></td>
            <td class="border p-2 text-center"><?= $inv['created_at'] ?></td>
            <td class="border p-2 text-center">
              <a href="view_invoice.php?id=<?= $inv['id'] ?>" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">View</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (count($invoices) === 0): ?>
          <tr>
            <td colspan="6" class="text-center text-gray-500 p-4">No invoices found.</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
