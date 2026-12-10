
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>My Shopping Cart - SDC310L MVC</title>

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
            text-align: center;
            padding: 25px;
        }

        main {
            max-width: 950px;
            margin: 30px auto;
            padding: 20px;
        }

        .cart-item, .summary {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px #00000015;
        }

        .price {
            color: #176b43;
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        input[type="number"] {
            width: 75px;
            padding: 8px;
        }

        button, .button {
            background: #233f67;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .remove {
            background: #b42318;
        }

        .checkout {
            background: #176b43;
            margin-top: 12px;
        }

        .total {
            font-size: 22px;
            font-weight: bold;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<header>
    <h1>My Shopping Cart</h1>
    <p>SDC310L PHP Shopping Cart MVC Project</p>
</header>

<main>

    <p>
        <a class="button" href="index.php">
            Continue Shopping
        </a>
    </p>

    <?php if (!empty($error)): ?>
        <p class="error">
            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    <?php endif; ?>

    <?php if (empty($items)): ?>

        <div class="cart-item">
            <p>Your shopping cart is empty.</p>
        </div>

    <?php else: ?>

        <?php foreach ($items as $item): ?>

            <div class="cart-item">

                <h2>
                    <?= htmlspecialchars(
                        $item['product_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h2>

                <p>
                    Product ID:
                    <?= (int)$item['product_id'] ?>
                </p>

                <p class="price">
                    Individual Price:
                    $<?= number_format(
                        (float)$item['product_cost'],
                        2
                    ) ?>
                </p>

                <p>
                    Line Total:
                    $<?= number_format(
                        (float)$item['line_total'],
                        2
                    ) ?>
                </p>

                <div class="actions">

                    <form method="POST" action="cart.php">

                        <input type="hidden"
                               name="action"
                               value="update">

                        <input type="hidden"
                               name="product_id"
                               value="<?= (int)$item['product_id'] ?>">

                        <label>
                            Quantity:
                            <input type="number"
                                   name="quantity"
                                   min="0"
                                   max="999"
                                   value="<?= (int)$item['quantity'] ?>"
                                   required>
                        </label>

                        <button type="submit">
                            Update Quantity
                        </button>

                    </form>

                    <form method="POST" action="cart.php">

                        <input type="hidden"
                               name="action"
                               value="remove">

                        <input type="hidden"
                               name="product_id"
                               value="<?= (int)$item['product_id'] ?>">

                        <button type="submit" class="remove">
                            Remove
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <div class="summary">

        <h2>Order Summary</h2>

        <p>
            Total Items:
            <?= (int)$itemCount ?>
        </p>

        <h3>
            Subtotal:
            $<?= number_format(
                (float)$subtotal,
                2
            ) ?>
        </h3>

        <p>
            Tax (5%):
            $<?= number_format((float)$tax, 2) ?>
        </p>

        <p>
            Shipping (10% of subtotal):
            $<?= number_format((float)$shipping, 2) ?>
        </p>

        <p class="total">
            Order Total:
            $<?= number_format((float)$grandTotal, 2) ?>
        </p>

        <?php if (!empty($items)): ?>
            <form method="POST" action="cart.php">
                <input type="hidden" name="action" value="checkout">
                <input type="hidden" name="checkout_csrf"
                       value="<?= htmlspecialchars($checkoutCsrf, ENT_QUOTES, 'UTF-8') ?>">
                <button class="checkout" type="submit">Complete Checkout</button>
            </form>
            <p><small>Demo checkout only. No payment will be processed.</small></p>
        <?php endif; ?>

    </div>

</main>

</body>
</html>
