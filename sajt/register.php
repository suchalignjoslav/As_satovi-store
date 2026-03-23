<?php
session_start();

include('server/connection.php');

if(isset($_SESSION['logged_in'])){
  header('location: account.php');
  exit;
}

if(isset($_POST['register'])){

      $name = $_POST['name'];
      $email = $_POST['email'];
      $password = $_POST['password'];
      $confirmPassword = $_POST['confirmPassword'];

  if($password !== $confirmPassword){
      header('location: register.php?error=Lozinke se ne poklapaju');
  }
  else if(strlen($password) < 6){
      header('location: register.php?error=Lozinka mora da sadrži najmanje 6 karaktera');
  }
  else{
    // checking if user with the same email already exists
      $stmt1 = $conn->prepare("SELECT count(*) FROM users WHERE user_email = ?");
      $stmt1->bind_param('s', $email);
      $stmt1->execute();
      $stmt1->bind_result($num_rows);
      $stmt1->store_result();
      $stmt1->fetch();

  if($num_rows != 0){
      header('location: register.php?error=Korisnik sa unetim emailom već postoji');
  } else{
        //ovo ce da nam kreira novog korisnika
      $stmt =  $conn->prepare("INSERT INTO users (user_name, user_email, user_password)
                      VALUES (?, ?, ?)");
      $stmt->bind_param('sss', $name, $email, md5($password));

      if($stmt->execute()){
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['logged_in'] = true;
        header('location: account.php?register=Uspešno ste se registorovali');
      } else{
        header('location: register.php?error=Registracija nije uspela');
      }
    }
  }
} 

?>

<?php include('layouts/header.php'); ?> 

  <!-- Register -->
<section class="my-5 py-5">
  <div class="container text-center mt-3 pt-5">
    <h2 class="form-weight-bold">Registruj se</h2>
  </div>

  <div class="mx-auto container">
    <form id="register-form" method="POST" action="register.php">
      <p style="color: red"><?php if(isset($_GET['error'])){ echo $_GET['error']; }?></p>
        <div class="form-group">
            <label>Ime: </label>
            <input type="text" class="form-control" id="register-name" name="name" placeholder="  " required>
          </div>
      <div class="form-group">
        <label>E-mail: </label>
        <input type="text" class="form-control" id="register-email" name="email" placeholder="" required>
      </div>

      <div class="form-group">
        <label>Lozinka: </label>
        <input type="password" class="form-control" id="register-password" name="password" placeholder="" required>
      </div>
      <div class="form-group">
        <label>Potvrdi lozinku: </label>
        <input type="password" class="form-control" id="register-confirm-password" name="confirmPassword" placeholder="" required>
      </div>

      <div class="form-group">
        <input type="submit" class="btn btn-moving-gradient btn-moving-gradient--red" id="register-btn" name = "register" value="Registruj se">
      </div>

      <div class="form-group">
        <a id="login-url" href="login.php" class="btn">Već imaš nalog? Uloguj se.</a>
      </div>
    </form>
  </div>
</section>


<?php include('layouts/footer.php'); ?> 