<?php 
    include('connection.php');
    if(isset($_POST["addcategory"])){
        $categoryname=$_POST['categoryname'];
        
        $sql="INSERT INTO category(category)VALUES('$categoryname')";
    if(mysqli_query($conn,$sql))
        {
            //header("location:Admin_CategoryAndBrand.php");
        
        }
        else{
            $message2="Some errror occured!!";
            echo"<script>alert('$message2');</script>";
        }
        
    }
    if(isset($_POST["addbrand"])){
        $brandname=$_POST['brandname'];
    $brandimage=$_FILES['brandimage']['name'];
        
    move_uploaded_file($_FILES['brandimage']['tmp_name'],'uploads/'.$brandimage);
        $sql="INSERT INTO brand(brand_name,brand_image)VALUES('$brandname','$brandimage')";
    if(mysqli_query($conn,$sql))
        {
            //header("location:Admin_Home.php");
        
        }
        else{
            $message2="Some errror occured!!";
            echo"<script>alert('$message2');</script>";
        }
        
    }
    if (isset($_POST['cat_id'])) {
    $id = $_POST['cat_id'];
    $delete_sql = "DELETE FROM category WHERE category_id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        // Redirect back to the view students page after successful update
        //header('Location: Admin_Home.php');
        
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    }
    if (isset($_POST['brand_id'])) {
    $id = $_POST['brand_id'];
    $delete_sql = "DELETE FROM brand WHERE brand_id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        // Redirect back to the view students page after successful update
        //header('Location: Admin_Home.php');
        
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-tw+giwr4/1s8t+NehXzfg10wMjMwW5aw6LV7VRrMvBgYFXOn9AVCCXy0WIUlzQl8" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>


    <!-- modal form for category-->
    <div class="modal fade"  id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Category</h1>
            
        </div>
        <form action=""method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="">Category Name</label>
                    <input class="form-control" type="text" name="categoryname"  id="categoryname" required> 
                </div>
            </div>
            <div class="modal-footer">
                <input type="submit" class="btn btn-secondary" data-bs-dismiss="modal" value="Close">
                <input type="submit" class="btn btn-primary"value="Add" name="addcategory">
            </div>
        </form>
        </div>
    </div>
    </div>
    <!-- modal form for brand-->
    <div class="modal fade" id="staticBackdropbrand" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Brand</h1>
            </div>
            <div class="modal-body">
                <form action=""method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="">Brand Name</label>
                        <input class="form-control" type="text" name="brandname"  id="brandname" required> 
                    </div>
                    <div class="form-group">
                        <label for="">Logo</label>
                        <input class="form-control" type="file" value="image" name="brandimage" id="brandimage" required>
                    </div>
            </div>
            <div class="modal-footer">
                <input type="submit" class="btn btn-secondary" data-bs-dismiss="modal" value="Close">
                <input type="submit" class="btn btn-primary"value="Add" name="addbrand">
            </div>
            </div>
            </form> 
        </div>
    </div>


    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h3 class="page-title">Manage Category / Brand</h3>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Category & Brand</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 50px;">
        <div class="col-md-6">
            <h3 class="tm-block-title" style="margin-bottom: 20px;">Categories</h3>
            <button class="btn btn-primary btn-block text-uppercase mb-3" type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            + New category
            </button>
            <div class="card">
                    <div class="card-body">
                        <h5 class="card-title m-b-0"></h5>
                    </div>
                    <table class="table">
                        <thead class="thead-light" style="font-size: 16px; font-weight: bold;">
                            <tr>
                                <th scope="col">Sl. No.</th>
                                <th scope="col">Category</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            include('connection.php');
                            $count=0;
                            $sql="SELECT*FROM category";
                            $result=mysqli_query($conn,$sql);
                            while($row=mysqli_fetch_array($result)){
                                $count++;
                            ?>
                            <tr>
                                <td><?php echo $count;?></td>
                                <td><?php echo $row['category'];?></td>
                                <td>
                                    <form action=""method="POST">
                                        <input type="hidden" value=<?php echo $row['category_id']; ?> name="cat_id">
                                        <button type="submit" name="deletecategory" class="btn">
                                        <i class="far fa-trash-alt tm-product-delete-icon"></i></button>
                                    </form>
                                </a>
                                </td>
                            </tr>
                            <?php }?>  
                        </tbody>
                    </table>
                </div>
            </div>
        <div class="col-md-6">
            <h3 class="tm-block-title" style="margin-bottom: 20px;">Brand</h3>
            <button class="btn btn-primary btn-block text-uppercase mb-3" type="button" data-bs-toggle="modal" data-bs-target="#staticBackdropbrand">
                + new brand
            </button>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title m-b-0"></h5>
                </div>
                <table class="table">
                    <thead class="thead-light" style="font-size: 16px; font-weight: bold;">
                        <tr>
                            <th scope="col">Sl. No.</th>
                            <th scope="col">Brand</th>
                            <th scope="col">Image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $count=0;
                        $sql="SELECT*FROM brand";
                        $result=mysqli_query($conn,$sql);
                        while($row=mysqli_fetch_array($result)){
                            $count++;
                        ?>
                        <tr>
                            <td><?php echo $count;?></td>
                            <td><?php echo $row['brand_name'];?></td>
                            <td><img style="width:70px;height:50px;" class="img-responsive" src="./uploads/<?php echo $row['brand_image']; ?>" /> </td>
                            <td>
                                <form action=""method="POST">
                                    <input type="hidden" name="brand_id" value=<?php echo $row['brand_id']; ?>>
                                    <button type="submit" name="deletebrand" class="btn">
                                    <i class="far fa-trash-alt tm-product-delete-icon"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>