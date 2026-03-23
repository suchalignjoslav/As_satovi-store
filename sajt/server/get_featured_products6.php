<?php

include('connection.php');

$stmt = $conn->prepare("SELECT * FROM products ORDER BY RAND() LIMIT 6");
$stmt->execute();
$featured_products6 = $stmt->get_result();


?>