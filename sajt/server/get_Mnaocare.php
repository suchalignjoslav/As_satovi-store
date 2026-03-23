<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'muske naocare' LIMIT 4");
$stmt->execute();
$Mnaocare_products = $stmt->get_result();


?>