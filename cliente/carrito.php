<?php 
require '../includes/auth.php'; 

$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['precio'] * $item['cantidad'];
        $total += $subtotal;
    }
}
?>

<h2>Resumen de tu compra</h2>
<!-- Tabla con productos, cantidad, subtotal -->
<h3>Total a pagar: $<?= number_format($total, 2) ?> MXN</h3>
<a href="productos.php" class="btn btn-secondary">Seguir comprando</a>
