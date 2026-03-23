<?php include('header.php'); ?>

<?php
    if(isset($_POST['edit_btn'])){

        $product_id = $_POST['product_id'];
        $title = $_POST['title'];
        $brand = $_POST['brand'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $offer = $_POST['offer'];
        $category = $_POST['category'];

        $stmt = $conn->prepare("UPDATE products SET product_name=?, product_brand=?, product_description=?, product_price=?, product_special_offer=?, product_category=?
                                WHERE product_id=?");
        $stmt->bind_param('sssdisi', $title, $brand, $description, $price, $offer, $category, $product_id);
        if($stmt->execute()){
            header('location: products.php?edit_success_message=Proizvod je izmenjen');
        }


    }else if(isset($_GET['product_id'])){

        $product_id = $_GET['product_id'];
        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $products = $stmt->get_result();

    }  else{

       header('location: products.php');
       exit();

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


<h2>Uredi proizvod</h2>
<div class="table-responsive">
    <div class="mx-auto container"> 
    <form id="edit-form" method="POST" action="edit_product.php">
        <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>
        <div class="form-group mt-2">

        <?php foreach($products as $product){ ?>
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <label>Naziv</label>
            <input type="text" class="form-control" id="product-name" value="<?php echo $product['product_name']; ?>" name="title" placeholder="naziv">
        </div>
        <div class="form-group mt-2">
            <label>Brend</label>
            <input type="text" class="form-control" id="product-brand" value="<?php echo $product['product_brand']; ?>" name="brand" placeholder="brend">
        </div>
        <div class="form-group mt-2">
            <label>Opis</label>
            <textarea name="description" id="product-desc" cols="10" rows="5" class="form-control" placeholder="opis"><?php echo $product['product_description']; ?></textarea>
        </div>
        <div class="form-group mt-2">
            <label>Cena</label>
            <input type="number" class="form-control" id="product-price" value="<?php echo $product['product_price']; ?>" name="price" placeholder="cena">
        </div>
        <div class="form-group mt-2">
            <label>Kategorija</label>
            <select class="form-select" required name="category">
                <option value="muski satovi sa metalnom narukvicom" <?php if($product['product_category']=="muski satovi sa metalnom narukvicom") echo "selected"; ?>>Muški satovi sa metalnom narukvicom</option>
                <option value="muski satovi sa kožnom narukvicom" <?php if($product['product_category']=="muski satovi sa kožnom narukvicom") echo "selected"; ?>>Muški satovi sa kožnom narukvicom</option>
                <option value="muski satovi sa gumenom narukvicom" <?php if($product['product_category']=="muski satovi sa gumenom narukvicom") echo "selected"; ?>>Muški satovi sa gumenom narukvicom</option>
                <option value="zenski satovi sa metalnom narukvicom" <?php if($product['product_category']=="zenski satovi sa metalnom narukvicom") echo "selected"; ?>>Ženski satovi sa metalnom narukvicom</option>
                <option value="zenski satovi sa koznom narukvicom" <?php if($product['product_category']=="zenski satovi sa koznom narukvicom") echo "selected"; ?>>Ženski satovi sa kožnom narukvicom</option>
                <option value="zenski satovi sa gumenom narukvicom" <?php if($product['product_category']=="zenski satovi sa gumenom narukvicom") echo "selected"; ?>>Ženski satovi sa gumenom narukvicom</option>
                <option value="muske naocare" <?php if($product['product_category']=="muske naocare") echo "selected"; ?>>Muške naočare</option>
                <option value="zenske naocare" <?php if($product['product_category']=="zenske naocare") echo "selected"; ?>>Ženske naočare</option>
                <option value="unisex naocare" <?php if($product['product_category']=="unisex naocare") echo "selected"; ?>>Unisex naočare</option>
            </select>
        </div>
        <div class="form-group mt-2">
            <label>Sniženje</label>
            <input type="number" class="form-control" value="<?php echo $product['product_special_offer']; ?>" name="offer" placeholder="sniženje %">
        </div>
        <div class="form-group mt-2">
            <input type="submit" class="btn btn-primary" name="edit_btn" value="Promeni">
        </div>
        <br>


        <?php } ?>
    </form>
</div>