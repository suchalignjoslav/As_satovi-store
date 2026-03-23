<?php include('header.php') ?>

<?php

include('../server/connection.php');

if(isset($_SESSION['admin_logged_in'])){
  header('location: index.php');
  exit;
}

if(isset($_POST['login_btn'])){
  $email = $_POST['email'];
  $password = md5($_POST['password']);

  $stmt = $conn->prepare("SELECT admin_id, admin_name, admin_email, admin_password FROM admin WHERE admin_email = ? AND admin_password = ? LIMIT 1");

  $stmt->bind_param('ss', $email, $password);

  if($stmt->execute()){
    $stmt->bind_result($admin_id, $admin_name, $admin_email, $admin_password);
    $stmt->store_result();

    if($stmt->num_rows() == 1){
     $stmt->fetch();

     $_SESSION['admin_id'] = $admin_id;
     $_SESSION['admin_name'] = $admin_name;
     $_SESSION['admin_email'] = $admin_email;
     $_SESSION['admin_logged_in'] = true;

     header('location: index.php');
    } else{
      header('location: login.php?error=Nepostojeći nalog');
    }
  } else{
    header('location: login.php?error=Greška pri logovanju');
  }
}

?>

<div class="container-fluid">
  <div class="" style="min-height: 1000px">

  <main class="col-md-6 mx-auto col-lg-10 px-md-4 text-center">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group me-2">
          </div>
        </div>
      </div>

<section class="my-5 py-5">
<h2>Uloguj se</h2>
<div class="table-responsive">

<div class="mx-auto container"> 
  <form id="login-form" enctype="multipart/form-data" method="POST" action="login.php">
    <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>
    <div class="form-group mt-2">
      <label>E-mail</label>
      <input type="email" class="form-control" id="product-name" name="email" placeholder="e-mail">
    </div>
    <div class="form-group mt-2">
      <label>Lozinka</label>
      <input type="password" class="form-control" id="product-desc" name="password" placeholder="lozinka">
    </div>

    <div class="form-group mt-3">
      <input type="submit" class="btn btn-primary" name="login_btn" value="Uloguj se">
    </div>

  </form>
</div>
</div>
</div>
</div>
</section>