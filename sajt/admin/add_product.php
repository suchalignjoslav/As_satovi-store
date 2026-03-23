<?php include('header.php'); ?>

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

<h2>Dodaj proizvod</h2>
<div class="table-responsive">
    <div class="mx-auto container">
        <form id="create-form" enctype="multipart/form-data" method="POST" action="create_product.php"> <!-- ovaj enctype je tu zbog slika - dole (kao fajlovi) -->
            <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; } ?></p>
        <div class="form-group mt-2">

            <label>Naziv</label>
            <input type="text" class="form-control" id="product-name" name="name" placeholder="naziv">
        </div>
        <div class="form-group mt-2">
            <label>Brend</label>
            <input type="text" class="form-control" id="product-brand" name="brand" placeholder="brend">
        </div>
        <div class="form-group mt-2">
            <label>Opis</label>
            <input type="text" class="form-control" id="product-desc" name="description" placeholder="opis">
        </div>
        <div class="form-group mt-2">
            <label>Cena</label>
            <input type="text" class="form-control" id="product-price" name="price" placeholder="cena">
        </div>
        <div class="form-group mt-2">
            <label>Kategorija</label>
            <select class="form-select" required name="category">
                <option value="muski satovi sa gumenom narukvicom">Muški satovi sa gumenom narukvicom</option>
                <option value="muski satovi sa metalnom narukvicom">Muški satovi sa metalnom narukvicom</option>
                <option value="muški satovi sa koznom narukvicom">Muški satovi sa kožnom narukvicom</option>
                <option value="zenski satovi sa gumenom narukvicom">Ženski satovi sa gumenom narukvicom</option>
                <option value="zenski satovi sa metalnom narukvicom">Ženski satovi sa metalnom narukvicom</option>
                <option value="zenski satovi sa koznom narukvicom">Ženski satovi sa kožnom narukvicom</option>
                <option value="muske naocare">Muške naočare</option>
                <option value="zenske naocare">Ženske naočare</option>
                <option value="unisex naocare">Unisex naočare</option>
            </select>
        </div>
        <div class="form-group mt-2">
            <label>Sniženje</label>
            <input type="number" class="form-control" id="product-desc" name="offer" placeholder="sniženje %" required>
        </div>
        <div class="form-group mt-2">
            <label>Slika 1</label>
            <input type="file" class="form-control" id="image1" name="image1" placeholder="slika 1" required>
        </div>
        <div class="form-group mt-2">
            <label>Slika 2</label>
            <input type="file" class="form-control" id="image2" name="image2" placeholder="slika 2" required>
        </div>
        <div class="form-group mt-2">
            <label>Slika 3</label>
            <input type="file" class="form-control" id="image3" name="image3" placeholder="slika 3" required>
        </div>
        <div class="form-group mt-2">
            <label>Slika 4</label>
            <input type="file" class="form-control" id="image4" name="image4" placeholder="slika 4" required>
        </div>



        <div class="form-group mt-2">
            <input type="submit" class="btn btn-primary" name="create_product" value="Dodaj">
        </div>
        <br>

     
        </form>
    </div>
</div>