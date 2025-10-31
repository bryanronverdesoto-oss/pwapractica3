<?php
// --- Arreglo de productos ---
$productos = [
    ["id" => 1, "nombre" => "Laptop HP", "descripcion" => "Laptop 15 pulgadas, 8GB RAM", "precio" => 650],
    ["id" => 2, "nombre" => "Mouse Logitech", "descripcion" => "Mouse inalámbrico ergonómico", "precio" => 25],
    ["id" => 3, "nombre" => "Teclado Mecánico", "descripcion" => "Teclado RGB Switch Blue", "precio" => 80],
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🛒 Catálogo de Productos</h1>
    <div class="productos">
        <?php foreach ($productos as $p): ?>
            <div class="producto">
                <h2><?= $p["nombre"] ?></h2>
                <p><?= $p["descripcion"] ?></p>
                <p class="precio">$<?= $p["precio"] ?></p>
                <button onclick="agregarAlCarrito('<?= $p['nombre'] ?>')">Agregar al carrito</button>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>Carrito de compras</h2>
    <ul id="carrito"></ul>

    <script src="script.js"></script>
</body>
</html>
