
<?php
// SDC310L Week 4 - MVC Product Catalog

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/controllers/StoreController.php';

// Start the MVC shopping store
$controller = new StoreController($pdo);
$controller->showCatalog();
