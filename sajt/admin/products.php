<?php include('header.php'); ?>

<?php 

    if(!isset($_SESSION['admin_logged_in'])){
        header('location: login.php');
        exit();
    }

?>

<?php
    
    if(isset($_GET['page_no']) && $_GET['page_no'] != ""){
        $page_no = $_GET['page_no'];
      }else{
        $page_no = 1; 
      }
    //products
      $stmt1 = $conn->prepare("SELECT COUNT(*) As total_records FROM products");
      $stmt1->execute();
      $stmt1->bind_result($total_records);
      $stmt1->store_result();
      $stmt1->fetch();
    // number of products per page
      $total_records_per_page = 10;
      $offset = ($page_no - 1) * $total_records_per_page;
    
      $previous_page = $page_no - 1;
      $next_page = $page_no + 1;
    
      $adjacents = "2";
      
      $total_number_of_pages = ceil($total_records / $total_records_per_page);
    
    //get all products
      $stmt2 = $conn->prepare("SELECT * FROM products LIMIT $offset, $total_records_per_page");
      $stmt2->execute();
      $products = $stmt2->get_result();

?>


<div class="container-fluid">
    <div class="row" style="min-height: 600px">

        <?php include('sidemenu.php'); ?>
    

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4"> 
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 border-bottom"> 
        <h1 class="h2">Dashboard</h1> 
        <div class="btn-toolbar mb-2 mb-md-0"> 
            <div class="btn-group me-2"> 
            </div>  
        </div>
    </div> 

<h2>PROIZVODI</h2>
<?php if(isset($_GET['edit_success_message'])){ ?>
  <p class="text-center" style="color: green;"><?php echo $_GET['edit_success_message']; ?></p>
<?php } ?>
<?php if(isset($_GET['edit_failure_message'])){ ?>
  <p class="text-center" style="color: red;"><?php echo $_GET['edit_failure_message']; ?></p>
<?php } ?>
<?php if(isset($_GET['deleted_successfully'])){ ?>
  <p class="text-center" style="color: green;"><?php echo $_GET['deleted_successfully']; ?></p>
<?php } ?>
<?php if(isset($_GET['deleted_failure'])){ ?>
  <p class="text-center" style="color: red;"><?php echo $_GET['deleted_failure']; ?></p>
<?php } ?>
<?php if(isset($_GET['product_created'])){ ?>
  <p class="text-center" style="color: green;"><?php echo $_GET['product_created']; ?></p>
<?php } ?>
<?php if(isset($_GET['product_failed'])){ ?>
  <p class="text-center" style="color: red;"><?php echo $_GET['product_failed']; ?></p>
<?php } ?>
<?php if(isset($_GET['images_updated'])){ ?>
  <p class="text-center" style="color: green;"><?php echo $_GET['images_updated']; ?></p>
<?php } ?>
<?php if(isset($_GET['images_failed'])){ ?>
  <p class="text-center" style="color: red;"><?php echo $_GET['images_failed']; ?></p>
<?php } ?>

<h6>Dodaj popust</h6>
<form method="POST" action="discount.php" class="mb-4">
    <div class="input-group" style="max-width: 300px;">
        <input type="number" name="discount" class="form-control" placeholder="Popust %" min="0" max="100" required>
        <select name="brand" required>
          <option value="Curren">Curren</option>
          <option value="Naviforce">Naviforce</option>
          <option value="Longbo">Longbo</option>
          <option value="Megir">Megir</option>
          <option value="Benyar">Benyar</option>
          <option value="Winner">Winner</option>
          <option value="Forsining">Forsining</option>
          <option value="Kingseven">Kingseven</option>
        </select>
        <button type="submit" class="btn btn-success">Primeni</button>
    </div>
</form>


<div class="table-responsive"> 
    <table class="table table-striped table-sm"> 
        <thead>
            <tr>
                <th scope="col">ID proizvoda</th>
                <th scope="col">Slika proizvoda</th>
                <th scope="col">Naziv proizvoda</th>
                <th scope="col">Brend</th>
                <th scope="col">Cena</th>
                <th scope="col">Popust</th>
                <th scope="col">Kategorija</th> 
                <th scope="col">Promeni slike</th>
                <th scope="col">Uredi</th>
                <th scope="col">Obriši</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $product){ ?>
            <tr> 
                <td><?php echo $product['product_id']; ?></td> 
                <td><img src="<?php echo "../assets/imgs/". $product['product_image']; ?>" style="width: 70px; height:70px;"></td>
                <td><?php echo $product['product_name']; ?></td>
                <td><?php echo $product['product_brand']; ?></td>
                <td><?php echo "RSD ".$product['product_price']; ?></td> 
                <td><?php echo $product['product_special_offer'] . "%"; ?></td>
                <td><?php echo $product['product_category']; ?></td>
                <td><a class="btn btn-warning" href="<?php echo "edit_images.php?product_id=".$product['product_id']."&product_name=".$product['product_name']; ?>">Promeni slike</a></td>
                <td><a class="btn btn-primary" href="edit_product.php?product_id=<?php echo $product['product_id']; ?>">Uredi</a></td>
                <td><a class="btn btn-danger" href="delete_product.php?product_id=<?php echo $product['product_id']; ?>">Obriši</a></td>
            </tr>
            <?php } ?>
        </tbody> 
    </table>


   <!-- PAGINATION -->
   <nav aria-label="Page navigation example" class="mx-auto">     
          <ul class="pagination mt-5 mx-auto">
            <?php
            $query_params = "";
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
</main> 
</div> 
</div>

<script src="../assets/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" class="astro-vvvwv3sm"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js"></script>

</body>
</html> 