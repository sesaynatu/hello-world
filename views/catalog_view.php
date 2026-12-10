
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>SDC310L Online Shopping Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f2f5fa;
            color: #24354a;
        }

        header {
            background: #233f67;
            color: white;
            padding: 35px 20px;
            text-align: center;
        }

        main {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .products {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .product {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000015;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #176b43;
        }

        .button, button {
            background: #233f67;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .notice {
            background: #fff3cd;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
        }

        input[type="number"] {
            width: 70px;
            padding: 7px;
            margin: 10px 0;
        }
    </style>
</head>

<body>

<header>
    <h1>Welcome to My Online Store</h1>
    <p>SDC310L PHP Shopping Cart MVC Project</p>
</header>

<main>

    <p>
        <a class="button" href="cart.php">
            View Shopping Cart (<?= (int)$cartCount ?>)
        </a>
    </p>

    <h2>Our Products</h2>

    <div class="notice">
        Shopping cart is available.
        Browse our products, add your favorite items to your cart, and proceed to checkout.
    </div>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </div>
    <?php endif; ?>

    <div class="products">

        <?php foreach ($products as $product): ?>
            <div class="product">

                <p>
                    Product ID:
                    <?= (int)$product['product_id'] ?>
                </p>

                <h3>
                    <?= htmlspecialchars(
                        $product['product_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h3>

                <p>
                    <?= htmlspecialchars(
                        $product['product_description'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p class="price">
                    $<?= number_format(
                        (float)$product['product_cost'],
                        2
                    ) ?>
                </p>

                <form method="POST" action="index.php">

                    <input type="hidden"
                           name="action"
                           value="add">

                    <input type="hidden"
                           name="product_id"
                           value="<?= (int)$product['product_id'] ?>">

                    <label>
                        Quantity:
                        <input type="number"
                               name="quantity"
                               value="1"
                               min="1"
                               max="999"
                               required>
                    </label>

                    <br>

                    <button type="submit">
                        Add to Cart
                    </button>

                </form>

            </div>
        <?php endforeach; ?>

    </div>

</main>

</body>
</html>
