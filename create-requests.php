<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db.php';

// 1. Fetch Customers
$customers = $pdo->query("SELECT DISTINCT u.mobile, u.full_name FROM quote_requests qr LEFT JOIN users u ON qr.user_id = u.mobile")->fetchAll(PDO::FETCH_ASSOC);

// 2. Selected Customer
$selected_mobile = $_GET['mobile'] ?? null;
$quotes = [];
$user = null;
if ($selected_mobile) {
  $stmt = $pdo->prepare("
    SELECT qr.*, 
           u.full_name, u.mobile, u.email, u.address, u.street, u.city, u.district, u.state, u.pin_code, u.landmark,
           p.title, p.price
    FROM quote_requests qr
    LEFT JOIN users u ON qr.user_id = u.mobile
    LEFT JOIN products p ON qr.product_id = p.id
    WHERE u.mobile = ?
  ");
  $stmt->execute([$selected_mobile]);
  $quotes = $stmt->fetchAll();
  $user = $quotes[0] ?? null;
}

// 3. Save invoice
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['invoice_html'])) {
  $user_id = $_POST['user_id'];
  $invoice_data = $_POST['invoice_html'];
  $total = $_POST['total'];
  $stmt = $pdo->prepare("INSERT INTO invoices (user_id, invoice_data, total_amount) VALUES (?, ?, ?)");
  $stmt->execute([$user_id, $invoice_data, $total]);
  exit('Saved');
}

// 4. Fetch old invoices
$invoices = $pdo->query("SELECT * FROM invoices ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Quatation System - productdepot.in</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body class="bg-gray-100 p-4 font-mono">
  <div class="max-w-5xl mx-auto bg-white shadow-lg rounded p-6">
    <h1 class="text-2xl font-bold text-center mb-6">🧾 Quotation Generator - productdepot.in</h1>

    <!-- Customer Select -->
    <form method="GET" class="mb-6 text-center">
      <label class="font-semibold">Select Customer:</label>
      <select name="mobile" onchange="this.form.submit()" class="border p-2 rounded">
        <option value="">-- Select --</option>
        <?php foreach ($customers as $c): ?>
          <option value="<?= $c['mobile'] ?>" <?= $selected_mobile == $c['mobile'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['full_name']) ?> (<?= $c['mobile'] ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($user): ?>
    <!-- INVOICE BOX -->
    <div id="invoice" class="border p-4">
      <h2 class="text-center text-xl font-bold mb-4">productdepot.in</h2>
      <p><b>Quotation To:</b> <?= htmlspecialchars($user['full_name']) ?> (<?= $user['mobile'] ?>)</p>
      <p><?= $user['address'] ?>, <?= $user['street'] ?>, <?= $user['city'] ?> - <?= $user['pin_code'] ?></p>
      <p><?= $user['district'] ?>, <?= $user['state'] ?> | <?= $user['email'] ?></p>

      <table class="w-full text-sm border mt-4" id="product-table">
        <thead class="bg-gray-200">
          <tr>
            <th class="border p-1">#</th>
            <th class="border p-1 text-left">Product</th>
            <th class="border p-1">Qty</th>
            <th class="border p-1">Price</th>
            <th class="border p-1">Total</th>
            <th class="border p-1 no-print">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($quotes as $i => $row): ?>
         <tr>
  <td class="border p-1 text-center"><?= $i + 1 ?></td>
  <td class="border p-1"><?= htmlspecialchars($row['title']) ?></td>
  <td contenteditable class="border p-1 text-center"><?= $row['quantity'] ?></td>
  <td contenteditable class="border p-1 text-right">₹<?= number_format($row['price'], 2) ?></td>
  <td class="border p-1 text-right">₹<?= number_format($row['quantity'] * $row['price'], 2) ?></td>
  <td class="border p-1 text-center no-print">
    <button onclick="this.parentNode.parentNode.remove(); updateTotal();" class="text-red-500">Delete</button>
  </td>
</tr>

        <?php endforeach; ?>
        </tbody>
      </table>

      <div class="no-print mt-2 text-right">
        <button onclick="addRow()" class="text-blue-600">+ Add Product</button>
      </div>

      <div class="mt-4 text-right font-bold">
        Total: ₹<span id="grand-total"></span>
      </div>
    </div>

    <div class="mt-4 text-center no-print">
      <button onclick="saveInvoiceToDB(); downloadPDF();" class="bg-blue-600 text-white px-4 py-2 rounded">⬇️ Save & Download PDF</button>
    </div>
    <?php endif; ?>

    <!-- INVOICE HISTORY -->
    <div class="mt-10">
      <h2 class="text-lg font-bold mb-2">📁 Quotations</h2>
      <table class="w-full text-xs border">
        <tr class="bg-gray-200">
          <th class="border p-1">ID</th>
          <th class="border p-1">Mobile</th>
          <th class="border p-1">Amount</th>
          <th class="border p-1">Date</th>
          <th class="border p-1">Action</th>
        </tr>
        <?php foreach ($invoices as $inv): ?>
        <tr>
          <td class="border p-1">#<?= $inv['id'] ?></td>
          <td class="border p-1"><?= $inv['user_id'] ?></td>
          <td class="border p-1">₹<?= $inv['total_amount'] ?></td>
          <td class="border p-1"><?= $inv['created_at'] ?></td>
          <td class="border p-1"><a href="view_invoice.php?id=<?= $inv['id'] ?>" target="_blank" class="text-blue-600">View</a></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <script>
    function updateTotal() {
      let total = 0;
      document.querySelectorAll('#product-table tbody tr').forEach(row => {
        const qty = parseFloat(row.cells[2].innerText || 0);
        const price = parseFloat(row.cells[3].innerText.replace(/[₹,]/g, '') || 0);
        total += qty * price;
        row.cells[4].innerText = '₹' + (qty * price).toFixed(2);
      });
      document.getElementById('grand-total').innerText = total.toFixed(2);
    }
    updateTotal();

    function addRow() {
      const table = document.querySelector('#product-table tbody');
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="border p-1 text-center">#</td>
        <td contenteditable class="border p-1">New Product</td>
        <td contenteditable class="border p-1 text-center">1</td>
        <td contenteditable class="border p-1 text-right">₹0.00</td>
        <td class="border p-1 text-right">₹0.00</td>
        <td class="border p-1 text-center no-print"><button onclick="this.parentNode.parentNode.remove(); updateTotal();" class="text-red-500">Delete</button></td>
      `;
      table.appendChild(tr);
      updateTotal();
    }

    function downloadPDF() {
      const element = document.getElementById("invoice");
      const opt = { margin: 0.3, filename: 'invoice-productdepot.pdf', image: { type: 'jpeg', quality: 0.98 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' } };
      html2pdf().set(opt).from(element).save();
    }

    function saveInvoiceToDB() {
      const html = document.getElementById('invoice').innerHTML;
      const total = document.getElementById('grand-total').innerText;
      const formData = new FormData();
      formData.append('user_id', '<?= $user['mobile'] ?? '' ?>');
      formData.append('invoice_html', html);
      formData.append('total', total);
      fetch('', { method: 'POST', body: formData });
    }
  </script>
  <style>.no-print { display: table-cell; } @media print { .no-print { display: none !important; } }</style>
</body>
</html>