<?php
// cliente/productos.php

// 1. Proteger la página (solo clientes logueados)
require '../includes/auth.php';

// 2. Cargar los productos (puedes mover este array a includes/products.php)
$products = [
    [
        'id' => 1,
        'nombre' => 'Laptop Gamer RGB',
        'precio' => 18999.00,
        'stock' => 12,
        'imagen' => 'https://images.unsplash.com/photo-1611078489935-0cb4c2497a00?w=500&auto=format&fit=crop&q=80'
    ],
    [
        'id' => 2,
        'nombre' => 'Auriculares Inalámbricos Pro',
        'precio' => 1499.00,
        'stock' => 38,
        'imagen' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80'
    ],
    [
        'id' => 3,
        'nombre' => 'Smartphone 256GB',
        'precio' => 9999.00,
        'stock' => 25,
        'imagen' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=500&auto=format&fit=crop&q=80'
    ],
    [
        'id' => 4,
        'nombre' => 'Mouse Gamer 16000 DPI',
        'precio' => 799.00,
        'stock' => 67,
        'imagen' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39d7?w=500&auto=format&fit=crop&q=80'
    ],
    [
        'id' => 5,
        'nombre' => 'Teclado Mecánico RGB',
        'precio' => 1299.00,
        'stock' => 19,
        'imagen' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=500&auto=format&fit=crop&q=80'
    ],
    [
        'id' => 6,
        'nombre' => 'Monitor 27" 144Hz',
        'precio' => 5499.00,
        'stock' => 8,
        'imagen' => 'https://images.unsplash.com/photo-1588109273901-15e0d9280b95?w=500&auto=format&fit=crop&q=80'
    ],
];

// 3. Manejar agregar al carrito
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['product_id'];
    $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

    // Buscar el producto
    $producto_encontrado = null;
    foreach ($products as $p) {
        if ($p['id'] === $id) {
            $producto_encontrado = $p;
            break;
        }
    }

    if ($producto_encontrado) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['cantidad'] += $cantidad;
        } else {
            $_SESSION['cart'][$id] = $producto_encontrado;
            $_SESSION['cart'][$id]['cantidad'] = $cantidad;
        }

        $mensaje = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>¡Agregado!</strong> ' . htmlspecialchars($producto_encontrado['nombre']) . ' × ' . $cantidad . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Producto no encontrado.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Catálogo de Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    .card-img-top {
      height: 220px;
      object-fit: cover;
      border-radius: 0.375rem 0.375rem 0 0;
    }
    .card {
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }
    .stock-low {
      color: #e74c3c;
      font-weight: bold;
    }
    .stock-ok {
      color: #27ae60;
    }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Tienda Online</a>
    <div class="d-flex">
      <a href="carrito.php" class="btn btn-outline-light position-relative me-3">
        <i class="bi bi-cart3"></i>
        <?php if (!empty($_SESSION['cart'])): ?>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?= count($_SESSION['cart']) ?>
          </span>
        <?php endif; ?>
      </a>
      <a href="../logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Productos disponibles</h1>
    <a href="carrito.php" class="btn btn-primary">
      <i class="bi bi-cart-check me-1"></i> Ver carrito
      <?php if (!empty($_SESSION['cart'])): ?>
        <span class="badge bg-light text-primary ms-1"><?= count($_SESSION['cart']) ?></span>
      <?php endif; ?>
    </a>
  </div>

  <?php if ($mensaje): echo $mensaje; endif; ?>

  <div class="row g-4">
    <?php foreach ($products as $product): ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($product['imagen']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($product['nombre']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($product['nombre']) ?></h5>
            <p class="card-text text-success fs-4 fw-bold mb-1">
              $<?= number_format($product['precio'], 2) ?> MXN
            </p>
            <p class="card-text mb-3 <?= $product['stock'] <= 5 ? 'stock-low' : 'stock-ok' ?>">
              <small>Existencias: <?= $product['stock'] ?></small>
            </p>

            <form method="POST" class="mt-auto">
              <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
              <div class="input-group input-group-sm mb-2">
                <span class="input-group-text">Cant.</span>
                <input type="number" name="cantidad" class="form-control" 
                       min="1" max="<?= $product['stock'] ?>" value="1" required>
              </div>
              <button type="submit" name="add_to_cart" class="btn btn-primary w-100">
                <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
              </button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
