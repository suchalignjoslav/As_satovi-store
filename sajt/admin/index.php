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
      $stmt1 = $conn->prepare("SELECT COUNT(*) As total_records FROM orders");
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
    
      $stmt2 = $conn->prepare("
        SELECT orders.*, order_items.product_name
        FROM orders
        LEFT JOIN order_items ON orders.order_id = order_items.order_id
        GROUP BY orders.order_id
        ORDER BY orders.order_date DESC
        LIMIT $offset, $total_records_per_page
      ");
        $stmt2->execute();
        $orders = $stmt2->get_result(); 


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

<h2>PORUDŽBINE</h2> 
<?php if(isset($_GET['order_updated'])){ ?>
  <p class="text-center" style="color: green;"><?php echo $_GET['order_updated']; ?></p>
<?php } ?>
<?php if(isset($_GET['order_not_updated'])){ ?>
  <p class="text-center" style="color: red;"><?php echo $_GET['order_not_updated']; ?></p>
<?php } ?>

<div class="table-responsive"> 
    <table class="table table-striped table-sm"> 
        <thead>
            <tr>
                <th scope="col">ID porudžbine</th>
                <th scope="col">Ime kupca</th>
                <th scope="col">Naziv artikla</th>
                <th scope="col">Status porudžbine</th>
                <!--<th scope="col">ID kupca</th>-->
                <th scope="col">Datum poručivanja</th>
                <th scope="col">Broj telefona kupca</th>
                <th scope="col">Adresa kupca</th>
                <th scope="col">Mesto</th>
                <th scope="col">Iznos</th>
                <th scope="col">Uredi</th>
                <th scope="col">Obriši</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $order){ ?>
            <tr> 
                <td><?php echo $order['order_id']; ?></td>
                <td><?php echo $order['user_name']; ?></td>
                <td><?php echo $order['product_name']; ?></td>
                <td><?php echo $order['order_status']; ?></td>
                <!--<td><?php echo $order['user_id']; ?></td>-->
                <td><?php echo $order['order_date']; ?></td> 
                <td><?php echo $order['user_phone']; ?></td> 
                <td><?php echo $order['user_address']; ?></td>
                <td><?php echo $order['user_city']; ?></td>
                <td><?php echo $order['order_cost']; ?></td>
                <td><a class="btn btn-primary" href="edit_order.php?order_id=<?php echo $order['order_id']; ?>">Uredi</a></td>
                <td><a class="btn btn-danger" href="delete_order.php?order_id=<?php echo $order['order_id']; ?>">Obriši</a></td>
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