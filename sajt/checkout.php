<?php
 
session_start();
 
if(!empty($_SESSION['cart'])){ // ako ima nesto u korpi i ako je dosao na checkout preko dugmeta poruci
  
} else{
  header('location: index.php');
}

?>

<?php include('layouts/header.php'); ?> 

    <!-- CHECKOUT -->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
          <h2 class="form-weight-bold">Poruči</h2>
          <hr class="mx-auto">
        </div>
      
        <div class="mx-auto container">
          <form id="checkout-form" method="POST" action="server/place_order.php">
            <p class="text-center" style="color: red;">
            <?php if(isset($_GET['message'])){ echo $_GET['message']; } ?>
            <?php if(isset($_GET['message'])) {?>
              <br>
              <a href="login.php" class="btn">Uloguj se</a>
            <?php } ?>
          </p>
              <div class="form-group checkout-small-element">
                  <label>Ime: </label>
                  <input type="text" class="form-control" id="checkout-name" name="name" placeholder="ime" required>
                </div>
            <div class="form-group checkout-small-element">
              <label>E-mail: </label>
              <input type="text" class="form-control" id="checkout-email" name="email" placeholder="e-mail" required>
            </div>
      
            <div class="form-group checkout-small-element">
              <label>Telefon: </label>
              <input type="tel" class="form-control" id="checkout-phone" name="phone" placeholder="telefon" required>
            </div>
            <div class="form-group checkout-small-element">
              <label>Mesto: </label>
              <input type="text" class="form-control" id="checkout-mesto" name="mesto" placeholder="mesto" required>
            </div>
            <div class="form-group checkout-large-element">
                <label>Adresa: </label>
                <input type="text" class="form-control" id="checkout-address" name="address" placeholder="adresa" required>
              </div>
            <br>
            <div class="form-group checkout-btn-container">
              <p>Ukupno: RSD <?php  echo $_SESSION['total']; ?></p>
              <p style="color: red; font-size:12px;">NAPOMENA: Kupac snosi troškove poštarine</p>
              <input type="submit" class="btn btn-moving-gradient btn-moving-gradient--red" id="checkout-btn" name="poruci" value="Poruči">
            </div>
          </form>
        </div>
      </section>


<?php include('layouts/footer.php'); ?> 