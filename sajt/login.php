<?php

session_start();

include('server/connection.php');

if(isset($_SESSION['logged_in'])){
  header('location: account.php');
  exit;
}

if(isset($_POST['login_btn'])){
  $email = $_POST['email'];
  $password = md5($_POST['password']);

  $stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email = ? AND user_password = ? LIMIT 1");

  $stmt->bind_param('ss', $email, $password);

  if($stmt->execute()){
    $stmt->bind_result($user_id, $user_name, $user_email, $user_password);
    $stmt->store_result();

    if($stmt->num_rows() == 1){
     $stmt->fetch();

     $_SESSION['user_id'] = $user_id;
     $_SESSION['user_name'] = $user_name;
     $_SESSION['user_email'] = $user_email;
     $_SESSION['logged_in'] = true;

     header('location: account.php');
    } else{
      header('location: login.php?error=Nepostojeći nalog');
    }
  } else{
    header('location: login.php?error=Greška pri logovanju');
  }
}

?>

<?php include('layouts/header.php'); ?> 

  <!-- Login -->
<section class="my-5 py-5">
  <div class="container text-center mt-3 pt-5">
    <h2 class="form-weight-bold">Uloguj se</h2>
  </div>

  <div class="mx-auto container">
    <form id="login-form" method="POST" action="login.php">
      <div class="form-group">
        <p style="color: red" class="text-center"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>
        <label>E-mail: </label>
        <input type="text" class="form-control" id="login-email" name="email" placeholder="" required>
      </div>

      <div class="form-group">
        <label>Lozinka: </label>
        <input type="password" class="form-control" id="login-password" name="password" placeholder="" required>
      </div>

      <div class="form-group">
        <input type="submit" class="btn btn-moving-gradient btn-moving-gradient--red" id="login-btn" name="login_btn" value="Uloguj se">
      </div>

      <div class="form-group">
        <a id="register-url" href="register.php" class="btn">Nemaš nalog? Registruj se.</a>
      </div>

      <div>
        <a href="admin/login.php" style="color: black; font-size: 12px;">admin</a>
      </div>

    </form>
  </div>
</section>


<?php include('layouts/footer.php'); ?> 