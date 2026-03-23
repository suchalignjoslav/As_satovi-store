<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'muski satovi sa metalnom narukvicom' LIMIT 4");    
$stmt->execute();
$muskiSatovi_products = $stmt->get_result();


?>

<!-- 56-58 -->