<?php include('layouts/header.php'); ?>

  <!-- HOME -->
  <section id="home">
    <div class="container">
      <h5>RAZNOVRSNA PONUDA</h5>
      <h1><span>Najpovoljnije cene</span></h1>
      <p>PORUČI ONLINE</p>
      <a href="shop.php"><button>POGLEDAJ PONUDU</button></a>
    </div>
  </section>

    <section id="new" class="w-100">
      <div class="row p-0 m-0">
        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/imgs/casiom.jpg">
          <div class="details">
            <h2>Muški satovi</h2>
            <!--<a href="#"><button class="text-uppercase">Kupi</button></a>-->
          </div>
        </div>

        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/imgs/casioz.jpg">
          <div class="details">
            <h2>Ženski satovi</h2>
            <!--<a href="shop.php?product_category='zenski satovi sa metalnom narukvicom'"><button class="text-uppercase">Kupi</button></a>-->
          </div>
         
        </div>

        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/imgs/2.jpeg">
          <div class="details">
            <h2>Naočare za sunce</h2>
            <!--<a href="#>"><button class="text-uppercase">Kupi</button></a>-->
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURED -->
     <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
          <h3>NAŠE PREPORUKE</h3>
          <hr class="mx-auto">
          <p>Ovde možete pogledati naše najtraženije proizvode</p>
        </div>
        <div class="row mx-auto container-fluid">
          <?php include('server/get_featured_products.php'); ?>
          <?php while($row = $featured_products->fetch_assoc()) {?>
          <div class="product text-center col-lg-3 col-md-4 col-sm-12">
          <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">   
          <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
          <h4 class="p-price">RSD <?php echo $row['product_price']; ?></h4>
          <a href="<?php echo "single_product.php?product_id=". $row['product_id']; ?>"><button class="btn btn-moving-gradient btn-moving-gradient--red">Kupi</button></a>
        </div>
        <?php } ?>
        </div>
     </section>

    <!-- BANNER -->
    <section id="banner" class="my-5 py-5">
      <div id="container">
        <h4>POPUSTI?</h4>
        <h1>UKOLIKO IMAMO AKTIVNIH POPUSTA <br> PROIZVODI NA POPUSTU BIĆE VIDLJIVI NA STRANICI</h1>
        <h6>BUDI U TOKU! NE PROPUSTI PRILIKU!</h6>
      </div>
    </section>

    <!-- MUŠKI SATOVI -->
    <section id="featured" class="my-5">
      <div class="container text-center mt-5 py-5">
        <h3>Muški satovi</h3>
        <hr class="mx-auto">
        <a href="shop.php" style="text-decoration: none;"><p>Ovde možete pogledati muške satove</p></a>
      </div>
      <div class="row mx-auto container-fluid">
        <?php include('server/get_muski_satovi.php'); ?>
        <?php while($row = $muskiSatovi_products->fetch_assoc()) { ?>
        <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
        <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
        <h4 class="p-price">RSD <?php echo $row['product_price']; ?></h4>
        <a href="<?php echo "single_product.php?product_id=". $row['product_id']; ?>"><button class="btn btn-moving-gradient btn-moving-gradient--red">Kupi</button></a>
      </div>
      <?php } ?>
      </div>
   </section>

   <!-- ŽENSKI SATOVI -->
   <section id="fwatch" class="my-5">
    <div class="container text-center mt-5 py-5">
      <h3>Ženski satovi</h3>
      <hr class="mx-auto">
      <a href="shop.php" style="text-decoration: none;"><p>Ovde možete pogledati naše ženske satove</p></a>
    </div>
    <div class="row mx-auto container-fluid">
      <?php include('server/get_zenski_satovi.php'); ?>
      <?php while($row = $zenskiSatovi_products->fetch_assoc()) {?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
      <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
      <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
      <h4 class="p-price">RSD <?php echo $row['product_price']; ?></h4>
      <a href="<?php echo "single_product.php?product_id=". $row['product_id']; ?>"><button class="btn btn-moving-gradient btn-moving-gradient--red">Kupi</button></a>
    </div>
      <?php } ?>
    </div>
   </section>

  <!-- NAOČARE ZA SUNCE -->
  <section id="sunglasses" class="my-5">
    <div class="container text-center mt-5 py-5">
      <h3>Naočare za sunce</h3>
      <hr class="mx-auto">
      <a href="shop.php" style="text-decoration: none;"><p>Ovde možete pogledati naše naočare za sunce</p></a>
    </div>
    <div class="row mx-auto container-fluid">
      <?php include('server/get_Mnaocare.php'); ?>
      <?php while($row = $Mnaocare_products->fetch_assoc()) {?>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
      <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
      <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
      <h4 class="p-price">RSD <?php echo $row['product_price']; ?></h4>
      <a href="<?php echo "single_product.php?product_id=". $row['product_id']; ?>"><button class="btn btn-moving-gradient btn-moving-gradient--red">Kupi</button></a>
    </div>
    <?php } ?>
    </div>
 </section>

 <?php include('layouts/footer.php'); ?>