<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzeria Studencka</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php" class="active">Menu</a>
    <a href="cart">Koszyk</a>
    <a href="reservation">Rezerwacja</a>
    <a href="contact">Kontakt</a>
    <a href="my-orders">Moje Zamówienia</a>
    <a href="panel">Panel</a>
</div>

<div class="main-container">
    <div class="menu-section">
        <h1>Nasze Menu</h1>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="img-placeholder"><img src="../public/img/<?php echo htmlspecialchars($product['image_url']); ?>" alt="PIZZA" style="width: 100%;"></div>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="price"><?php echo $product['price']; ?> PLN</div>
                    <button onclick="addToCart(
                        <?php echo $product['id']; ?>, 
                        '<?php echo $product['name']; ?>', 
                        <?php echo $product['price']; ?>
                    )">Dodaj do koszyka</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>