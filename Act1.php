<?php
// Activity 1: GadgetGrove Catalog with Arrays

echo "=== Task 1: Basic Product List (Indexed Array) ===\n";

// Task 1: Indexed Arrays
$productNames = ["Wireless Mouse", "Mechanical Keyboard", "USB-C Hub", "Portable Speaker"];
$productPrices = [25.99, 79.99, 34.50, 49.99];

// Display all product names
echo "Product Names: " . implode(", ", $productNames) . "\n";

// Display first and last product prices
echo "First product price: ₱" . $productPrices[0] . "\n";
echo "Last product price: ₱" . $productPrices[count($productPrices) - 1] . "\n\n";


echo "=== Task 2: Detailed Product View (Associative Array) ===\n";

// Task 2: Associative Array (details for one product)
$productDetails = [
    "name" => "Mechanical Keyboard",
    "price" => 79.99,
    "brand" => "KeyTech",
    "inStock" => true,
    "description" => "A durable keyboard with tactile switches."
];

// Display values
echo "Product: " . $productDetails["name"] . "\n";
echo "Brand: " . $productDetails["brand"] . "\n";
echo "Price: ₱" . $productDetails["price"] . "\n";
echo "In Stock: " . ($productDetails["inStock"] ? "Yes" : "No") . "\n";

// Add new key: warranty
$productDetails["warranty"] = "2 years";
echo "Warranty: " . $productDetails["warranty"] . "\n\n";


echo "=== Task 3: Full Catalog (Multidimensional Array) ===\n";

// Task 3: Multidimensional Array
$catalog = [
    [
        "id" => 1,
        "name" => "Wireless Mouse",
        "price" => 25.99,
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Mechanical Keyboard",
        "price" => 79.99,
        "inStock" => true
    ],
    [
        "id" => 3,
        "name" => "USB-C Hub",
        "price" => 34.50,
        "inStock" => true
    ],
    [
        "id" => 4,
        "name" => "Portable Speaker",
        "price" => 49.99,
        "inStock" => false
    ]
];

// Loop through catalog
echo "--- Full Catalog ---\n";
foreach ($catalog as $product) {
    echo "Product: " . $product["name"] . " - Price: ₱" . number_format($product["price"], 2) . "\n";
}
?>