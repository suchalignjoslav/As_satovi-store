<?php include('header.php'); ?>                    <!-- *** HERE IS FOR EMAIL, CHECK THIS LATER ! ! ! *** --> 

<?php

if(isset($_GET['order_id'])){

    $order_id = $_GET['order_id'];
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $order = $stmt->get_result();

} else if(isset($_POST['edit_order'])){
    $new_status = $_POST['order_status'];
    $order_id = $_POST['order_id'];

    $stmt = $conn->prepare("SELECT order_status, user_email FROM orders WHERE order_id=?");
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    $stmt->bind_result($old_status, $user_email);
    $stmt->fetch();
    $stmt->close();

    if($old_status == $new_status){
        header("location: edit_order.php?error=Status porudžbine nije promenjen.");
        exit();
    }

    $stmt2 = $conn->prepare("UPDATE orders SET order_status=? WHERE order_id=?");
    $stmt2->bind_param("si", $new_status, $order_id);

    if($stmt2->execute()){
        $subject = "Obaveštenje o promeni statusa Vaše porudžbine";
        $header = "From: AS satovi <shop@mojdomen.rs>\r\n";
        $header .= "Reply-To: shop@mojdomen.rs\r\n";
        $header .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if($new_status == "Prihvaćeno"){
            $message = 
            "Poštovani,

            Vaša porudžbina je prihvaćena i trenutno se pakuje.
            Kuriri će je preuzeti prvom mogućom prilikom, šaljemo postexpressom.
            Možete da je očekujete kroz 1-2 radna dana.

            Hvala na poverenju i što kupujete kod nas!

            Srdačno,

            AS satovi.
            ";
        }
        if($new_status == "Odbijeno"){
            $message = 
            "Poštovani,

            Nažalost Vas moramo obavestiti da je Vaša porudžbina odbijena.
            Razlog je sigurno nedostatak poručenog artikla.

            Hvala na poverenju i što kupujete kod nas!

            Srdačno,

            AS satovi.
            ";
        }

        if(isset($message)){
            mail($user_email, $subject, $message, $header);
        }

        header("location: edit_order.php?error=".$order_id."&success=1");
    }


} else{
    header('location: index.php');
    exit;
}

if(isset($_GET['order_id'])){
    $order_id = $_GET['order_id'];

    $stmt1 = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt1->bind_param('i', $order_id); 
    $stmt1->execute();
    $order_items = $stmt1->get_result();
}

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


<h2>Uredi porudžbinu</h2>
<div class="table-responsive">
    <div class="mx-auto container"> 
    <form id="edit-order-form" method="POST" action="edit_order.php">

    <?php foreach($order as $r){ ?>

        <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>
        <div class="form-group my-3">
            <label>ID porudžbine</label>
            <p class="my-4"><?php echo $r['order_id']; ?></p>
        </div>

        <div class="form-group mt-3">
            <label>Cena porudžbine</label>
            <p class="my-4"><?php echo $r['order_cost']; ?></p>
        </div>

        <input type="hidden" name="order_id" value="<?php echo $r['order_id']; ?>">

        <div class="form-group my-3">
            <label>Status porudžbine</label>
            <select class="form-select" required name="order_status">
                <option value="Na čekanju" <?php if($r['order_status']=='Na čekanju'){ echo "selected"; } ?>>Na čekanju</option>
                <option value="Prihvaćeno" <?php if($r['order_status']=='Prihvaćeno'){ echo "selected"; } ?>>Prihvaćeno</option>
                <option value="Odbijeno" <?php if($r['order_status']=='Odbijeno'){ echo "selected"; } ?>>Odbijeno</option>
            </select>
        </div>

        <div class="form-group my-3">
            <label>Datum poručivanja</label>
            <p class="my-4"><?php echo $r['order_date']; ?></p>
        </div>

        <div class="form-group my-3">
            <input type="submit" class="btn btn-primary" name="edit_order" value="Uredi">
        </div>

        <?php } ?>

    </form>
</div>