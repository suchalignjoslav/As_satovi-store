<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Početna</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/de5f2eba2d.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- NAVIGATION BAR-->

  <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 fixed-top">
    <div class="container">
        <img src="assets/imgs/logoasas.png" class="logo" alt="logo">
      <!--<h2 class="brand">LOGO</h2>-->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="index.php">Početna</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Proizvodi</a></li>
          <li class="nav-item"><a class="nav-link" href="aboutus.php">O nama</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Kontakt</a></li>
        </ul>
        <!-- search -->
        <form action="shop.php" method="GET" class="d-flex align-items-center me-3 navbar-search">
          <input class="search-input me-2" type="search" name="search" placeholder="Pretraži...">
          <button type="submit" class="btn p-0">
            <i class="fa-solid fa-magnifying-glass" style="color: #ff7f50;"></i>
          </button>
        </form>
        <!-- icons --> 
        <div class="d-flex align-items-center d-none d-lg-flex">
          <a href="cart.php" class="me-3 position-relative">
            <i class="fa-solid fa-basket-shopping" style="color: #ff7f50;"></i>
            <?php if (isset($_SESSION['quantity']) && $_SESSION['quantity'] != 0) {?>
              <span class="cart-quantity"><?php echo $_SESSION['quantity']; ?></span>
            <?php } ?>
          </a>
          <a href="account.php">
            <i class="fa-solid fa-circle-user" style="color: #ff7f50;"></i>
          </a>
        </div>
      </div>
    </div>
  </nav>