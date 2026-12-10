
<?php
// Cart Model for SDC310L Shopping Cart MVC Project

class CartModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Identify the current shopping session
    private function getSessionId() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return session_id();
    }

    // Add a product to the shopping cart
    public function addToCart($productId, $quantity = 1) {
        if ($productId < 1 || $quantity < 1 || $quantity > 999) {
            return false;
        }

        // Confirm that the product exists
        $check = $this->pdo->prepare(
            "SELECT product_id FROM products
             WHERE product_id = ?"
        );
        $check->execute([$productId]);

        if (!$check->fetch()) {
            return false;
        }

        $sql = "INSERT INTO cart_items
                    (session_id, product_id, quantity)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    quantity = quantity + VALUES(quantity)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $this->getSessionId(),
            $productId,
            $quantity
        ]);
    }

    // Retrieve all products in the current cart
    public function getCartItems() {
        $sql = "SELECT
                    c.product_id,
                    p.product_name,
                    p.product_description,
                    p.product_cost,
                    c.quantity,
                    (p.product_cost * c.quantity) AS line_total
                FROM cart_items c
                INNER JOIN products p
                    ON c.product_id = p.product_id
                WHERE c.session_id = ?
                ORDER BY c.cart_item_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->getSessionId()]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update the quantity of an item
    public function updateQuantity($productId, $quantity) {
        if ($productId < 1 || $quantity < 0 || $quantity > 999) {
            return false;
        }

        if ($quantity === 0) {
            return $this->removeFromCart($productId);
        }

        $sql = "UPDATE cart_items
                SET quantity = ?
                WHERE session_id = ?
                AND product_id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $quantity,
            $this->getSessionId(),
            $productId
        ]);
    }

    // Remove a selected product from the cart
    public function removeFromCart($productId) {
        if ($productId < 1) {
            return false;
        }

        $sql = "DELETE FROM cart_items
                WHERE session_id = ?
                AND product_id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $this->getSessionId(),
            $productId
        ]);
    }

    // Complete a simulated checkout by clearing only this session's cart.
    // No payment is processed or order record created.
    public function checkout() {
        $sql = "DELETE FROM cart_items WHERE session_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$this->getSessionId()]);
    }

    // Count all items in the shopping cart
    public function getCartCount() {
        $sql = "SELECT COALESCE(SUM(quantity), 0)
                FROM cart_items
                WHERE session_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->getSessionId()]);

        return (int)$stmt->fetchColumn();
    }

    // Calculate the shopping cart subtotal
    public function getSubtotal() {
        $sql = "SELECT COALESCE(
                    SUM(p.product_cost * c.quantity), 0
                )
                FROM cart_items c
                INNER JOIN products p
                    ON c.product_id = p.product_id
                WHERE c.session_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->getSessionId()]);

        return (float)$stmt->fetchColumn();
    }
}
