<?php
include('connection.php');

if (isset($_GET['product_id']) && !isset($_POST['update'])) {
    $prod_id = $_GET['product_id'];
    // Fetch product details from the database using $prod_id
    $sql = "SELECT p.*, b.*, c.*, g.*, m.*, co.* FROM product p 
            JOIN material m ON p.material_id=m.material_id 
            JOIN colour co ON p.colour_id=co.colour_id 
            JOIN category c ON p.category_id=c.category_id 
            JOIN brand b ON p.brand_id=b.brand_id 
            JOIN gender g ON p.gender_id=g.gender_id 
            WHERE p.product_id='$prod_id'";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_array($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle the form submission to update the product's details
    $product_name = $_POST['product_name'];
    $material_id=$_POST['material_id'];
    $colour_id=$_POST['colour_id'];
    $category_id = $_POST['category_id'];
    $brand_id = $_POST['brand_id'];
    $gender_id = $_POST['gender_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
        $sql = "UPDATE product SET 
                product_name='$product_name', 
                image='$image', 
                material_id='$material_id', 
                colour_id='$colour_id', 
                category_id='$category_id', 
                brand_id='$brand_id', 
                gender_id='$gender_id', 
                price='$price', 
                description='$description' 
                WHERE product_id='$prod_id'";
    } else {
        $sql = "UPDATE product SET 
                product_name='$product_name',
                material_id='$material_id', 
                colour_id='$colour_id', 
                category_id='$category_id', 
                brand_id='$brand_id', 
                gender_id='$gender_id', 
                price='$price', 
                description='$description' 
                WHERE product_id='$prod_id'";
    }

    if (mysqli_query($conn, $sql)) {
       // $_SESSION['status'] = "Product updated successfully!";
        header("Location: Admin_Home.php?page=product");
        exit();
    } else {
        //$_SESSION['status'] = "Product update failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h3 class="page-title">Update Product</h3>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Product</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 50px; margin-left: 250px;">
        <div class="col-md-8">
            <div class="card">
                <form class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                    <div class="card-body">
                        <h4 class="card-title">Personal Info</h4>
                        <div class="form-group row">
                            <label for="product_name" class="col-sm-3 text-left control-label col-form-label">Product Name</label>
                            <div class="col-sm-9">
                                <input type="text" name="product_name" value="<?php echo $product['product_name'] ?>" class="form-control" id="product_name" placeholder="Product Name" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Material</label>
                            <div class="col-sm-9">
                                <select id="material_id" name="material_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                    <option value="0" disabled selected>Select Material</option>
                                    <?php
                                    $sql = "SELECT * FROM material";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        $selected = $row['material_id'] == $product['material_id'] ? "selected" : "";
                                        echo "<option value='{$row['material_id']}' $selected>{$row['material']}</option>";
                                    }
                                    ?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Colour</label>
                            <div class="col-sm-9">
                                <select id="colour_id" name="colour_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                    <option value="0" disabled selected>Select Colour</option>
                                    <?php
                                    $sql = "SELECT * FROM colour";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        $selected = $row['colour_id'] == $product['colour_id'] ? "selected" : "";
                                        echo "<option value='{$row['colour_id']}' $selected>{$row['colour']}</option>";
                                    }
                                    ?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Category</label>
                            <div class="col-sm-9">
                                <select id="category_id" name="category_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                    <option value="0" disabled selected>Select Category</option>
                                    <?php
                                    $sql = "SELECT * FROM category";
                                    $result = mysqli_query($conn, $sql);
                                    
                                    while ($row = mysqli_fetch_array($result)) {
                                        $selected = $row['category_id'] == $product['category_id'] ? "selected" : "";
                                        echo "<option value='{$row['category_id']}' $selected>{$row['category']}</option>";
                                    }
                                    ?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Brand" class="col-sm-3 text-left control-label col-form-label">Brand</label>
                            <div class="col-sm-9">
                                <select id="brand_id" name="brand_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                    <option value="0" disabled selected>Select Brand</option>
                                    <?php
                                    $sql = "SELECT * FROM brand";
                                    $result = mysqli_query($conn, $sql);
                                
                                    while ($row = mysqli_fetch_array($result)) {
                                        $selected = $row['brand_id'] == $product['brand_id'] ? "selected" : "";
                                        echo "<option value='{$row['brand_id']}' $selected>{$row['brand_name']}</option>";
                                    }
                                    ?> 
                                </select>         
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Gender" class="col-sm-3 text-left control-label col-form-label">Gender</label>
                            <div class="col-sm-9">
                                <select id="gender_id" name="gender_id" class="custom-select">    
                                    <option value="0" disabled selected>Select Gender</option>
                                    <?php
                                    $sql = "SELECT * FROM gender";
                                    $result = mysqli_query($conn, $sql);
                                
                                    while ($row = mysqli_fetch_array($result)) {
                                        $selected = $row['gender_id'] == $product['gender_id'] ? "selected" : "";
                                        echo "<option value='{$row['gender_id']}' $selected>{$row['gender']}</option>";
                                    }
                                    ?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="price" class="col-sm-3 text-left control-label col-form-label">Price</label>
                            <div class="col-sm-9">
                                <input name="price" id="price" value="<?php echo $product['price'] ?>" required type="text" class="form-control validate" placeholder="Enter Price"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Image Upload</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <img id="current_image" src="./uploads/<?php echo $product['image'] ?>" alt="Current Image" style="width: 150px; height: 150px;"/><br>
                                    <br><label for="edit_image">Upload New Image (optional)</label>
                                    <input type="file" class="form-control" name="image" id="image">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="cono1" class="col-sm-3 text-left control-label col-form-label">Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" rows="5" name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="border-top">
                        <div class="card-body">
                            <input type="submit" class="btn btn-primary btn-block text-uppercase" value="Update" name="addproduct">
                            <button type="button" class="btn btn-primary btn-block text-uppercase" onclick="window.location.href='Admin_Home.php?page=product'" style="color: white;">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
