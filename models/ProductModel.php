
<?php
// Product Model for SDC310L Shopping Cart MVC Project

class ProductModel {
    private $pdo;

    // Receive the existing database connection
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Retrieve all products from the database
    public function getAllProducts() {
        $sql = "SELECT product_id,
                       product_name,
                       product_description,
                       product_cost
                FROM products
                ORDER BY product_id";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retrieve a single product by its ID
    public function getProductById($productId) {
        $sql = "SELECT product_id,
                       product_name,
                       product_description,
                       product_cost
                FROM products
                WHERE product_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$productId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
