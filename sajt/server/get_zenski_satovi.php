<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products WHERE product_category = 'zenski satovi sa metalnom narukvicom' limit 4");
$stmt->execute();
$zenskiSatovi_products = $stmt->get_result();


?>