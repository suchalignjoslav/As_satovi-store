<?php

session_start();

include('connection.php');

/*if(!isset($_SESSION['logged_in'])){
    header('location: ../checkout.php?message=Uloguj/Registruj se kako bi poručio');
    exit;
}*/

if(isset($_POST['poruci'])){
    //1. get user info and store it in database
    $user_name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $mesto = $_POST['mesto'];
    $address = $_POST['address'];
    $order_cost = $_SESSION['total'];
    $order_status = "Na čekanju";
   // $user_id = $_SESSION['user_id'];
    $order_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO orders (user_name, order_cost, order_status, user_phone, user_city, user_address, order_date)
                             VALUES (?, ?, ?, ?, ?, ?, ?);");

    $stmt->bind_param('sisisss', $user_name, $order_cost, $order_status, $phone, $mesto, $address, $order_date);

    $stmt_status = $stmt->execute();
    if(!$stmt_status){
        header('location: index.php');
        exit;
    }

    //2. issue new order and store its info into database
    $order_id = $stmt->insert_id;

    //3. get products from cart (from session)
        //$_SESSION['cart']; this is an array, so it has this structure (4 => product_price, or product_color, product_whatever) /-while 4 represents id (1, 2, 3, 4, .... howmuchever)
    foreach($_SESSION['cart'] as $key => $value){
        $product = $_SESSION['cart'][$key]; // id -> product
        $product_id = $product['product_id'];
        $product_name = $product['product_name'];
        $product_image = $product['product_image'];
        $product_price = $product['product_price'];
        $product_quantity = $product['product_quantity'];

        //4. store each single item in order_items database
        $stmt1 = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_image, product_price, product_quantity, order_date)
                        VALUES (?, ?, ?, ?, ?, ?, ?);");

        $stmt1->bind_param('iissiis', $order_id, $product_id, $product_name, $product_image, $product_price, $product_quantity, $order_date);

        $stmt1->execute();
    }

    //5. remove everything form the cart --> will do later, until payment is done
    // unset($_SESSION['cart']);

    header('location: ../payment.php');
}


?>