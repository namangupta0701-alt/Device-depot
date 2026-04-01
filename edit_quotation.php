<?php
require 'db.php';
$id = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM quotations WHERE id = ?");
$query->execute([$id]);
$data = $query->fetch();
?>

<form action="update_quotation.php" method="post">
  <input type="hidden" name="id" value="<?= $data['id'] ?>">
  <label>Price Per Unit:</label>
  <input type="number" step="0.01" name="price_per_unit" value="<?= $data['price_per_unit'] ?>"><br>
  <label>Terms:</label>
  <textarea name="terms"><?= $data['terms'] ?></textarea><br>
  <button type="submit">Update</button>
</form>
