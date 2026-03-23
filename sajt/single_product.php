<?php
include('server/connection.php');

if(isset($_GET['product_id'])) {

  $product_id = $_GET['product_id'];

  $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $product = $stmt->get_result();

} else {

  header('location: index.php');

}

?>

<?php include('layouts/header.php'); ?> 

<section class="container single-product my-5 pt-5">
    <div class="row mt-5">
      <?php while($row = $product->fetch_assoc()){ ?>

        <div class="col-lg-5 col-md-6 col-sm-12">
            <img class="img-fluid w-100 pb-1" src="assets/imgs/<?php echo $row['product_image']; ?>" id="mainImg">
            <div class="small-img-group">
                <div class="small-img-col">
                    <img src="assets/imgs/<?php echo $row['product_image']; ?>" width="100%" class="small-img">
                </div>
                <div class="small-img-col">
                    <img src="assets/imgs/<?php echo $row['product_image2']; ?>" width="100%" class="small-img">
                </div>
                <div class="small-img-col">
                    <img src="assets/imgs/<?php echo $row['product_image3']; ?>" width="100%" class="small-img">
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 col-md-12 col-12">
            <h6><?php echo $row['product_category']; ?></h6>
            <h3 class="py-4"><?php echo $row['product_name']; ?></h3>
            <h2>RSD <?php echo $row['product_price']; ?></h2>

            <form method="POST" action="cart.php">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
              <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>">
              <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
              <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>">

            <input type="number" name="product_quantity" value="1">
            <button class="kupi-btn" type="submit" name="add_to_cart">Dodaj u korpu</button>
            </form>
            
            <h4 class="mt-5 mb-5">Detalji proizvoda</h4>
            <span><?php echo $row['product_description']; ?></span>
        </div>
        <?php } ?>
    </div>
</section>

<!-- RELATED PRODUCTS -->
<section id="related-products" class="my-5 pb-5">
    <div class="container text-center mt-5 py-5">
      <h3>Slični proizvodi</h3>
      <hr class="mx-auto">
    </div>
    <div class="row mx-auto container-fluid">
    <?php include('server/get_featured_products6.php'); ?>
    <?php while($row = $featured_products6->fetch_assoc()) {?>
      <div class="product text-center col-lg-2 col-md-6 col-sm-12">
      <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
      <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
      <h4 class="p-price">RSD <?php echo $row['product_price']; ?></h4>
      <a href="<?php echo "single_product.php?product_id=". $row['product_id']; ?>"><button class="kupi-btn">Kupi</button></a>
      </div>
      <?php } ?>
    </div>
 </section>

<script>

  var mainImg = document.getElementById("mainImg");
  var smallImg = document.getElementsByClassName("small-img");

  for(let i = 0; i < 3; i++) {
    smallImg[i].onclick = function() {
      mainImg.src = smallImg[i].src;
  }
  }

</script>

<?php include('layouts/footer.php'); ?> 