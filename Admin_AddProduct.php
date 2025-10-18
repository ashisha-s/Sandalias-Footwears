<?php 
  include('connection.php');
  if(isset($_POST["addproduct"])){
    $product_name=$_POST['product_name'];
    $material_id=$_POST['material_id'];
    $colour_id=$_POST['colour_id'];
    $category_id=$_POST['category_id'];
    $brand_id=$_POST['brand_id'];
    $gender_id=$_POST['gender_id'];
    $price=$_POST['price'];
    $image=$_FILES['image']['name'];
    $description=$_POST['description'];
    move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);
      $sql="INSERT INTO product(product_name,material_id,colour_id,category_id,brand_id,gender_id,price,image,description)
    VALUES('$product_name','$material_id','$colour_id','$category_id','$brand_id','$gender_id','$price','$image','$description')";
    if(mysqli_query($conn,$sql))
      {
          $productid=mysqli_insert_id($conn);
      if(isset($_POST['size'])){
        $size = $_POST['size'];
        foreach($size as $sizeid){
          $sql="INSERT INTO stock(product_id,size_id,stock) values('$productid','$sizeid','0')";
          mysqli_query($conn, $sql);
        }

        $_SESSION['success']="Product added successfully!";
      }
      
      }
      else{
        $_SESSION['error']="Some errror occured!!";
          echo"<script>alert('$message2');</script>";
      }
      
  }
  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
    <style>
        .checkbox-container {
            display: flex;
            flex-wrap: wrap;
        }
        .checkbox-container .custom-control {
            margin-right: 10px;
        }
    </style>
</head>
<body>


    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h3 class="page-title">New Product</h3>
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
        <?php 
    if(isset($_SESSION['success']) || isset($_SESSION['error'])): 
    ?>
    <div class="alert alert-<?php echo isset($_SESSION['success']) ? 'success' : 'danger'; ?>" role="alert">
        <?php 
        echo isset($_SESSION['success']) ? $_SESSION['success'] : $_SESSION['error'];
        unset($_SESSION['success']); // Clear the success message after displaying
        unset($_SESSION['error']); // Clear the error message after displaying
        ?>
    </div>
    <?php endif; ?>
            <div class="card">
                <form class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                    <div class="card-body">
                        <h4 class="card-title">Personal Info</h4>
                        <div class="form-group row">
                            <label for="product_name" class="col-sm-3 text-left control-label col-form-label">Product Name</label>
                            <div class="col-sm-9">
                                <input type="text" name="product_name" class="form-control" id="product_name" placeholder="Product Name" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Material</label>
                            <div class="col-sm-9">
                                <select id="material_id" name="material_id"  class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                <option value="0" disabled selected>Select Material</option> 
                                <?php 
                                    include('connection.php');
                                    $sql="SELECT*FROM material";
                                    $result=mysqli_query($conn,$sql);
                                    
                                    while($row=mysqli_fetch_array($result)){
                                ?>
                                <option value="<?php echo $row['material_id'];?>"><?php echo $row['material'];?></option> 
                                <?php }?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Colour</label>
                            <div class="col-sm-9">
                                <select id="colour_id" name="colour_id"  class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                <option value="0" disabled selected>Select Colour</option> 
                                <?php 
                                    include('connection.php');
                                    $sql="SELECT*FROM colour";
                                    $result=mysqli_query($conn,$sql);
                                    
                                    while($row=mysqli_fetch_array($result)){
                                ?>
                                <option value="<?php echo $row['colour_id'];?>"><?php echo $row['colour'];?></option> 
                                <?php }?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="lname" class="col-sm-3 text-left control-label col-form-label">Category</label>
                            <div class="col-sm-9">
                                <select id="category_id" name="category_id"  class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                <option value="0" disabled selected>Select Category</option> 
                                <?php 
                                    include('connection.php');
                                    $sql="SELECT*FROM category";
                                    $result=mysqli_query($conn,$sql);
                                    
                                    while($row=mysqli_fetch_array($result)){
                                ?>
                                <option value="<?php echo $row['category_id'];?>"><?php echo $row['category'];?></option> 
                                <?php }?> 
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Brand" class="col-sm-3 text-left control-label col-form-label">Brand</label>
                            <div class="col-sm-9">
                                <select id="brand_id" name="brand_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
                                    <option value="0" disabled selected>Select Brand</option> 
                                    <?php 
                                    include('connection.php');
                                    $sql="SELECT*FROM brand";
                                    $result=mysqli_query($conn,$sql);
                                
                                    while($row=mysqli_fetch_array($result)){
                                    ?>
                                    <option value="<?php echo $row['brand_id'];?>"><?php echo $row['brand_name'];?></option> 
                                    <?php }?> 
                                </select>         
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="Gender" class="col-sm-3 text-left control-label col-form-label">Gender</label>
                            <div class="col-sm-9">
                                <select id="gender_id" name="gender_id" class="custom-select">    
                                    <option value="0" disabled selected>Select Gender</option>      
                                    <?php 
                                    include('connection.php');
                                    $sql="SELECT*FROM gender";
                                    $result=mysqli_query($conn,$sql);
                                
                                    while($row=mysqli_fetch_array($result)){
                                    ?>
                                    <option value="<?php echo $row['gender_id'];?>"><?php echo $row['gender'];?></option> 
                                    <?php }?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="price" class="col-sm-3 text-left control-label col-form-label">Price</label>
                            <div class="col-sm-9">
                                <input name="price"  id="price" required type="text" class="form-control validate" placeholder="Enter Price"/>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Image Upload</label>
                            <div class="col-md-9">
                                <div class="custom-file">
                                    <input type="file" class="form-control" name="image" id="image" required>
                                 
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-3">Select Size</label>
                            <div class="col-md-9 checkbox-container">
                                <?php 
                                    include('connection.php');
                                    $sql="SELECT * FROM size";
                                    $result=mysqli_query($conn,$sql);
                                    while($row=mysqli_fetch_array($result)){
                                ?>
                                 <div class="custom-control custom-checkbox mr-sm-2">
                                    <input class="custom-control-input" type="checkbox" name="size[]" value="<?php echo $row['size_id']; ?>" id="size<?php echo $row['size_id']; ?>">
                                    <label class="custom-control-label" for="size<?php echo $row['size_id']; ?>">
                                        <?php echo $row['size']; ?>
                                    </label>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="cono1" class="col-sm-3 text-left control-label col-form-label">Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" rows="5" name="description" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="border-top">
                        <div class="card-body">
                            <input type="submit" class="btn btn-primary btn-block text-uppercase" value="Add" name="addproduct">
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>