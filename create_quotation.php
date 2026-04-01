<?php
require 'db.php';

// Get all quote requests with user info
$query = $pdo->query("
  SELECT qr.id as request_id, qr.product_id, qr.quantity, u.full_name, u.mobile
  FROM quote_requests qr
  JOIN users u ON qr.user_id = u.mobile
  ORDER BY qr.id DESC
");

$requests = $query->fetchAll();
?>

<h2>Create Quotation</h2>

<form action="submit_quotation.php" method="POST">
  <label>Select Quote Request:</label>
  <select name="quote_request_id" required onchange="updateProductDetails(this)">
    <option value="">-- Select --</option>
    <?php foreach ($requests as $row): ?>
      <option value="<?= $row['request_id'] ?>" 
              data-product="<?= $row['product_id'] ?>" 
              data-quantity="<?= $row['quantity'] ?>">
        <?= "Req#{$row['request_id']} - {$row['full_name']} ({$row['mobile']})" ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Product ID:</label>
  <input type="text" id="product_id" name="product_id" readonly><br><br>

  <label>Quantity:</label>
  <input type="number" id="quantity" name="quantity" readonly><br><br>

  <label>Price per Unit (₹):</label>
  <input type="number" step="0.01" name="price_per_unit" id="price_per_unit" oninput="calculateTotal()" required><br><br>

  <label>Total Amount (₹):</label>
  <input type="number" name="total_amount" id="total_amount" readonly><br><br>

  <label>Terms:</label><br>
  <textarea name="terms" rows="5" cols="40" required></textarea><br><br>

  <button type="submit">Submit Quotation</button>
</form>

<script>
function updateProductDetails(select) {
    const option = select.selectedOptions[0];
    document.getElementById('product_id').value = option.getAttribute('data-product');
    document.getElementById('quantity').value = option.getAttribute('data-quantity');
    document.getElementById('price_per_unit').value = '';
    document.getElementById('total_amount').value = '';
}

function calculateTotal() {
    const qty = parseFloat(document.getElementById('quantity').value || 0);
    const price = parseFloat(document.getElementById('price_per_unit').value || 0);
    document.getElementById('total_amount').value = (qty * price).toFixed(2);
}
</script>
