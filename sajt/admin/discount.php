<?php
include('../server/connection.php');
session_start();

if(!isset($_SESSION['admin_logged_in'])){
    header('location: login.php');
    exit();
}

if(isset($_POST['discount'], $_POST['brand'])){
    $discount = intval($_POST['discount']);
    $brand = $_POST['brand'];

    if($discount < 0 || $discount > 100){
        header('location: products.php?discount_error=Nevažeći popust');
        exit();
    }

    $stmt = $conn->prepare("UPDATE products SET product_special_offer = ? WHERE product_brand = ?");
    $stmt->bind_param("is", $discount, $brand);

    if($stmt->execute()){
        header('location: products.php?discount_success=Popust je primenjen');
    } else {
        header('location: products.php?discount_error=Došlo je do greške');
    }
}
?>
