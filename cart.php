
<?php
// SDC310L Week 4 - MVC Shopping Cart

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/controllers/StoreController.php';

// Start the MVC shopping cart
$controller = new StoreController($pdo);
$controller->showCart();
