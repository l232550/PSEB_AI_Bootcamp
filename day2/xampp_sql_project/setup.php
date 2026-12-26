
<?php

$mainFolder = "car-sale-purchase";

$structure = [

    // Main folders
    "assets/css",
    "assets/js",
    "assets/images",

    "config",

    "includes",

    "uploads/cars",

    "pages/cars",
    "pages/purchases",
    "pages/sales",
    "pages/customers",
    "pages/reports",

    "auth",

    "database",

];

// Create main folder
if (!is_dir($mainFolder)) {
    mkdir($mainFolder, 0755, true);
    echo "Created main folder: $mainFolder<br>";
}

// Create all subfolders
foreach ($structure as $folder) {

    $path = $mainFolder . "/" . $folder;

    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo "Created folder: $path<br>";
    }

}

// All files to create
$files = [

    // Assets
    "assets/css/style.css",
    "assets/js/script.js",

    // Config
    "config/database.php",
    "config/config.php",

    // Includes
    "includes/header.php",
    "includes/sidebar.php",
    "includes/navbar.php",
    "includes/footer.php",
    "includes/auth.php",
    "includes/functions.php",

    // Pages
    "pages/dashboard.php",

    // Cars
    "pages/cars/index.php",
    "pages/cars/add.php",
    "pages/cars/edit.php",
    "pages/cars/view.php",

    // Purchases
    "pages/purchases/index.php",
    "pages/purchases/add.php",
    "pages/purchases/view.php",

    // Sales
    "pages/sales/index.php",
    "pages/sales/add.php",
    "pages/sales/view.php",

    // Customers
    "pages/customers/index.php",
    "pages/customers/add.php",
    "pages/customers/edit.php",

    // Reports
    "pages/reports/sales.php",
    "pages/reports/purchases.php",
    "pages/reports/profit-loss.php",

    // Settings
    "pages/settings.php",

    // Authentication
    "auth/login.php",
    "auth/logout.php",

    // Database
    "database/car_management.sql",

    // Root files
    ".htaccess",
    "index.php",
    "README.md"

];

// Create all empty files
foreach ($files as $file) {

    $path = $mainFolder . "/" . $file;

    if (!file_exists($path)) {
        touch($path);
        echo "Created file: $path<br>";
    }

}

echo "<br><strong>Project folder structure created successfully!</strong>";

?>
