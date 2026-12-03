<?php
// Store Controller for SDC310L Shopping Cart MVC Project

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CartModel.php';

class StoreController {
    private $productModel;
    private $cartModel;

    public function __construct($pdo) {
        $this->productModel = new ProductModel($pdo);
        $this->cartModel = new CartModel($pdo);
    }

    // Display the product catalog
    public function showCatalog() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $productId = filter_var(
                $_POST['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );
            $quantity = filter_var(
                $_POST['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($action !== 'add') {
                $error = 'Invalid action.';
            } elseif (
                !$productId || $productId < 1 ||
                $quantity === false || $quantity === null ||
                $quantity < 1 || $quantity > 999
            ) {
                $error = 'Please enter a valid product and quantity.';
            } else {
                try {
                    if ($this->cartModel->addToCart($productId, $quantity)) {
                        header('Location: cart.php');
                        exit;
                    }
                    $error = 'Unable to add the selected product.';
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to update your shopping cart.';
                }
            }
        }

        $products = $this->productModel->getAllProducts();
        $cartCount = $this->cartModel->getCartCount();

        require __DIR__ . '/../views/catalog_view.php';
    }

    // Display and manage the shopping cart
    public function showCart() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $productId = filter_var(
                $_POST['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$productId || $productId < 1) {
                $error = 'Invalid product selected.';
            } else {
                try {
                    if ($action === 'remove') {
                        $success = $this->cartModel->removeFromCart($productId);
                    } elseif ($action === 'update') {
                        $quantity = filter_var(
                            $_POST['quantity'] ?? null,
                            FILTER_VALIDATE_INT
                        );

                        if (
                            $quantity === false ||
                            $quantity === null ||
                            $quantity < 0 ||
                            $quantity > 999
                        ) {
                            $error = 'Enter a quantity between 0 and 999.';
                        } else {
                            $success = $this->cartModel->updateQuantity(
                                $productId,
                                $quantity
                            );
                        }
                    } else {
                        $error = 'Invalid cart action.';
                    }

                    if ($error === '') {
                        if (!empty($success)) {
                            header('Location: cart.php');
                            exit;
                        }
                        $error = 'Unable to update the cart.';
                    }
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to update the shopping cart.';
                }
            }
        }

        $items = $this->cartModel->getCartItems();
        $itemCount = $this->cartModel->getCartCount();
        $subtotal = $this->cartModel->getSubtotal();

        require __DIR__ . '/../views/cart_view.php';
    }
}
