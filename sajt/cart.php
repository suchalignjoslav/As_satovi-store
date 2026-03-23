<?php

session_start();

/*if(!isset($_SESSION['logged_in'])){
  header('location: login.php?error=Uloguj se kako bi pregledao svoju korpu.');
}*/

if(isset($_POST['add_to_cart'])){

  if(isset($_SESSION['cart'])){ // in case something is already in the cart, so this is just another thing that we are adding extra
    $products_array_ids = array_column($_SESSION['cart'], "product_id"); // returns id's of the products that are added to the cart
    if(!in_array($_POST['product_id'], $products_array_ids)){ // checking if the selected product already exists in the cart (among id's checked in the line before)
      // if its not in the cart, we are adding it to the cart
      $product_id = $_POST['product_id'];

      $product_array = array (
        'product_id' => $_POST['product_id'],
        'product_name' => $_POST['product_name'],
        'product_price' => $_POST['product_price'],
        'product_image' => $_POST['product_image'],
        'product_quantity' => $_POST['product_quantity']
      );

      $_SESSION['cart'][$product_id] = $product_array;

    } else{ // if its in the cart, we are letting user know
      echo '<script>alert("Artikal se već nalazi u korpi.");</script>';
    }

  } else{ // in case that this is the first article that is going to be added to the cart
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $product_array = array (
      'product_id' => $product_id,
      'product_name' => $product_name,
      'product_price' => $product_price,
      'product_image' => $product_image,
      'product_quantity' => $product_quantity
    );

    $_SESSION['cart'][$product_id] = $product_array;
  } 

  calculateTotalCart();
} 

else if(isset($_POST['remove_product'])){ // prethodno je za dodavanje artikla, ovo je za uklanjanje
  $product_id = $_POST['product_id'];
  unset($_SESSION['cart'][$product_id]);

  calculateTotalCart();
} 

else if(isset($_POST['edit_quantity'])){
  $product_quantity = $_POST['product_quantity'];
  $product_id = $_POST['product_id'];

  $product_array = $_SESSION['cart'][$product_id];

  $product_array['product_quantity'] = $product_quantity;

  $_SESSION['cart'][$product_id] = $product_array;

  calculateTotalCart();
}

function calculateTotalCart(){
  $total_price = 0;
  $total_quantity = 0;

  foreach($_SESSION['cart'] as $key => $value){
    $product = $_SESSION['cart'][$key];
    $price = $product['product_price'];
    $quantity = $product['product_quantity'];
    $total_price += $price * $quantity;
    $total_quantity += $quantity;
  }

  $_SESSION['total'] = $total_price;
  $_SESSION['quantity'] = $total_quantity;
}

?>

<?php include('layouts/header.php'); ?> 

    <!-- KORPA -->
      <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bold">TVOJA KORPA</h2>
            <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Proizvod</th>
                <th>Količina</th>
                <th>Ukupno</th>
            </tr>

            <?php if(isset($_SESSION['cart'])) {?>
          <?php foreach($_SESSION['cart'] as $key => $value){ ?>
            <tr>
                <td>
                    <div class="product-info">
                        <img src="assets/imgs/<?php echo $value['product_image']; ?>">  
                        <div>
                            <p><?php echo $value['product_name']; ?></p>
                            <small><span>RSD </span><?php echo $value['product_price']; ?></small>
                            <br>
                            <form method="POST" action="cart.php">
                              <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>">
                              <input type="submit" name="remove_product" class="remove-btn" value="Ukloni">
                            </form>
                        </div>
                    </div>
                </td>

                <td>
                    <form method="POST" action="cart.php">
                      <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>">
                      <input type="number" name="product_quantity" class="quantity-btn" value="<?php echo $value['product_quantity']; ?>">
                      <input type="submit" name="edit_quantity" class="edit-btn" value="Primeni">
                    </form>
                </td>

                <td>
                    <span>RSD </span>
                    <span class="product-price"><?php echo $value['product_quantity']*$value['product_price']; ?></span>
                </td>
            </tr>
            <?php } ?>
            <?php }else{ echo 'Korpa je prazna.'; } ?>
        </table>
    
        <?php if(isset($_SESSION['cart'])) {?>
        <div class="cart-total">
            <table>
                <tr>
                    <td>Ukupno</td>
                    <td>RSD <?php echo $_SESSION['total']; ?></td>
                </tr>
            </table>
        </div>
        <?php } ?>

        <div class="checkout-container">
          <form method="POST" action="checkout.php">
            <input type="submit" class="btn checkout-btn" value="Završi kupovinu" name="checkout">
          </form>
        </div>
      </section>
      
<?php include('layouts/footer.php'); ?> 