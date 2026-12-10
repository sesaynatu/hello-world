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

        // Show the confirmation once after simulated checkout.
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $checkoutMessage = $_SESSION['checkout_message'] ?? '';
        unset($_SESSION['checkout_message']);

        $products = $this->productModel->getAllProducts();
        $cartCount = $this->cartModel->getCartCount();

        require __DIR__ . '/../views/catalog_view.php';
    }

    // Display and manage the shopping cart
    public function showCart() {
        $error = '';

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['checkout_csrf'])) {
            $_SESSION['checkout_csrf'] = bin2hex(random_bytes(32));
        }
        $checkoutCsrf = $_SESSION['checkout_csrf'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'checkout') {
                $submittedToken = $_POST['checkout_csrf'] ?? '';
                if (!is_string($submittedToken) ||
                    !hash_equals($checkoutCsrf, $submittedToken)) {
                    $error = 'Checkout request could not be verified.';
                } else {
                    try {
                        if ($this->cartModel->getCartCount() < 1) {
                            $error = 'Your cart is empty.';
                        } elseif ($this->cartModel->checkout()) {
                            $_SESSION['checkout_message'] =
                                'Checkout completed! Your shopping cart has been cleared.';
                            $_SESSION['checkout_csrf'] = bin2hex(random_bytes(32));
                            header('Location: index.php');
                            exit;
                        } else {
                            $error = 'Unable to complete checkout.';
                        }
                    } catch (PDOException $e) {
                        error_log($e->getMessage());
                        $error = 'Unable to complete checkout.';
                    }
                }
            } else {
                $productId = filter_var(
                    $_POST['product_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (!$productId || $productId < 1) {
                    $error = 'Invalid product selected.';
                } else {
                    try {
                        $success = false;
                        if ($action === 'remove') {
                            $success = $this->cartModel->removeFromCart($productId);
                        } elseif ($action === 'update') {
                            $quantity = filter_var(
                                $_POST['quantity'] ?? null,
                                FILTER_VALIDATE_INT
                            );
                            if ($quantity === false || $quantity === null ||
                                $quantity < 0 || $quantity > 999) {
                                $error = 'Enter a quantity between 0 and 999.';
                            } else {
                                $success = $this->cartModel->updateQuantity(
                                    $productId, $quantity
                                );
                            }
                        } else {
                            $error = 'Invalid cart action.';
                        }

                        if ($error === '') {
                            if ($success) {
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
        }

        $items = $this->cartModel->getCartItems();
        $itemCount = $this->cartModel->getCartCount();
        $subtotal = round($this->cartModel->getSubtotal(), 2);
        $tax = round($subtotal * 0.05, 2);
        $shipping = round($subtotal * 0.10, 2);
        $grandTotal = round($subtotal + $tax + $shipping, 2);

        require __DIR__ . '/../views/cart_view.php';
    }
}
