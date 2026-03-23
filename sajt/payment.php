<?php

session_start();

if(isset($_POST['order_pay_btn'])) {
  $order_status = $_POST['order_status'];
  $order_total_price = $_POST['order_total_price'];
}

?>

<?php include('layouts/header.php'); ?> 

    <!-- PAYMENT -->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
          <h2 class="form-weight-bold">Hvala na porudžbini!</h2>
          <hr class="mx-auto">
        </div>
      
        <div class="mx-auto container text-center">

        <?php if(isset($_SESSION['total']) && $_SESSION['total'] != 0) {?>
          <p>Za naplatu: RSD <?php echo $_SESSION['total']; ?>, plus poštarina</p>
          <p>Plaćanje se vrši pouzećem, pri prijemu robe. Kupac snosi troškove dostave.</p>
          <p>Uskoro ćete dobiti mejl sa potvrdom.</p>
          <br><br>
        <?php } ?>

        </div>
      </section>

<?php include('layouts/footer.php'); ?>