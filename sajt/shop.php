<?php
include('server/connection.php');

// Pagination
$page_no = isset($_GET['page_no']) && $_GET['page_no'] != "" ? intval($_GET['page_no']) : 1;
$total_records_per_page = 9;
$offset = ($page_no - 1) * $total_records_per_page;

// Default filter values
$category = isset($_GET['category']) ? $_GET['category'] : '';
$price = isset($_GET['price']) ? intval($_GET['price']) : 10000;

// Check if filter form submitted
if(isset($_POST['searchCategory'])){
    $category = $_POST['category'];
    $price = intval($_POST['price']);
}

// Count total records with filter
if($category != ''){
    $stmt1 = $conn->prepare("SELECT COUNT(*) AS total_records FROM products WHERE product_category = ? AND product_price <= ?");
    $stmt1->bind_param("si", $category, $price);
} else {
    $stmt1 = $conn->prepare("SELECT COUNT(*) AS total_records FROM products WHERE product_price <= ?");
    $stmt1->bind_param("i", $price);
}
$stmt1->execute();
$stmt1->bind_result($total_records);
$stmt1->store_result();
$stmt1->fetch();
$total_number_of_pages = ceil($total_records / $total_records_per_page);

// Fetch products with filter and pagination
if($category != ''){
    $stmt2 = $conn->prepare("SELECT * FROM products WHERE product_category = ? AND product_price <= ? LIMIT ? OFFSET ?");
    $stmt2->bind_param("siii", $category, $price, $total_records_per_page, $offset);
} else {
    $stmt2 = $conn->prepare("SELECT * FROM products WHERE product_price <= ? LIMIT ? OFFSET ?");
    $stmt2->bind_param("iii", $price, $total_records_per_page, $offset);
}
$stmt2->execute();
$products = $stmt2->get_result();

// search po nazivu u navbaru
if(isset($_GET['search']) && $_GET['search'] != ''){
  $search = "%" . $_GET['search'] . "%";

  $stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE ?");
  $stmt->bind_param("s", $search);
} else {
  $stmt = $conn->prepare("SELECT * FROM products");
}
$stmt->execute();
$products = $stmt->get_result();

include('layouts/header.php');
?>

<section class="py-5" style="margin-top:90px;">
  <div class="container">
    <div class="row">

      <!-- FILTER / KATEGORIJE -->
      <div class="col-lg-3 col-md-4 col-sm-12">
        <p>Pretraži proizvode</p>
        <hr>
        <form action="shop.php" method="POST" class="class-range">
          <p>Kategorije:</p>
          <?php
          $categories = [
              "Muški satovi sa gumenom narukvicom",
              "Muški satovi sa metalnom narukvicom",
              "Muški satovi sa kožnom narukvicom",
              "Ženski satovi sa gumenom narukvicom",
              "Ženski satovi sa metalnom narukvicom",
              "Ženski satovi sa kožnom narukvicom",
              "Muške naočare",
              "Ženske naočare",
              "Unisex naočare"
          ];
          foreach($categories as $cat){
              $checked = (strtolower($category) == strtolower($cat)) ? 'checked' : '';
              echo '<div class="form-check">
                      <input class="form-check-input" type="radio" name="category" value="'.$cat.'" '.$checked.'>
                      <label class="form-check-label">'.$cat.'</label>
                    </div>';
          }
          ?>
          <hr>
          <p class="cena mt-4">Cena</p>
          <input type="range" class="form-range w-75" name="price" min="1000" max="10000" value="<?php echo $price; ?>">
          <div class="w-75">
            <span style="float:left;">1000</span>
            <span style="float:right;">10000</span>
          </div>
          <div class="form-group my-5">
            <input type="submit" name="searchCategory" value="Pretraži" class="btn">
          </div>
        </form>
      </div>

      <!-- PROIZVODI -->
      <div class="col-lg-9 col-md-8 col-sm-12">
        <h3>PROIZVODI</h3>
        <hr>

        <div class="row">
          <?php if($products->num_rows > 0): ?>
            <?php while($row = $products->fetch_assoc()): ?>
              <div onclick="window.location.href='single_product.php?product_id=<?php echo $row['product_id']; ?>'"
                   class="product text-center col-lg-4 col-md-6 col-sm-12 mb-4">
                <img class="img-fluid mb-3" src="assets/imgs/<?php echo $row['product_image']; ?>">
                <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                <?php 
                    $original_price = $row['product_price'];
                    $discount = $row['product_special_offer'];

                    if($discount > 0){
                        $discounted_price = $original_price - ($original_price * $discount / 100);
                        echo '<h4 class="p-price"><span style="text-decoration: line-through; color: gray;">RSD '.$original_price.'</span> RSD '.round($discounted_price).'</h4>';
                    } else {
                        echo '<h4 class="p-price">RSD '.$original_price.'</h4>';
                    }
                ?>
                <a class="btn btn-moving-gradient btn-moving-gradient--red"
                   href="single_product.php?product_id=<?php echo $row['product_id']; ?>">Kupi</a>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p class="text-center">Nema proizvoda za izabrani filter.</p>
          <?php endif; ?>
        </div>

        <!-- PAGINATION -->
        <nav aria-label="Page navigation example" class="mx-auto">     
          <ul class="pagination mt-5 mx-auto">
            <?php
            $query_params = "&category=".urlencode($category)."&price=".$price;
            ?>
            <li class="page-item <?php if($page_no <= 1) echo 'disabled'; ?>">
              <a class="page-link" href="<?php if($page_no <= 1){ echo '#'; }else{ echo "?page_no=".($page_no-1).$query_params; } ?>">Prethodna</a>
            </li>

            <?php
            if($page_no > 2){
              echo '<li class="page-item"><a class="page-link" href="?page_no=1'.$query_params.'">1</a></li>';
              if($page_no > 3) echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
            }

            for($i = max(1, $page_no-1); $i <= min($total_number_of_pages, $page_no+1); $i++){
              $active = ($page_no == $i) ? 'active' : '';
              echo '<li class="page-item '.$active.'"><a class="page-link" href="?page_no='.$i.$query_params.'">'.$i.'</a></li>';
            }

            if($page_no < $total_number_of_pages - 1){
              if($page_no < $total_number_of_pages - 2) echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
              echo '<li class="page-item"><a class="page-link" href="?page_no='.$total_number_of_pages.$query_params.'">'.$total_number_of_pages.'</a></li>';
            }
            ?>

            <li class="page-item <?php if($page_no >= $total_number_of_pages) echo 'disabled'; ?>">
              <a class="page-link" href="<?php if($page_no >= $total_number_of_pages){ echo '#'; }else{ echo "?page_no=".($page_no+1).$query_params; } ?>">Sledeća</a>
            </li>
          </ul>
        </nav>

      </div>
    </div>
  </div>
</section>

<?php include('layouts/footer.php'); ?>
