
<?php 
  include('connection.php');
  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete_sql = "DELETE FROM product WHERE product_id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        // Redirect back to the view students page after successful update
        header('Location: Admin_Home.php?page=product');
        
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
    <style>
        .search-box {
            margin-bottom: 20px;
            margin-left: 1000px;
            display: flex;
            justify-content: center;
        }
        .search-box input {
            width: 50%; /* Adjust width here */
            max-width: 400px; /* Maximum width for larger screens */
        }
        .search-box input::placeholder {
            color: #6c757d; /* Placeholder text color */
        }
    </style>
</head>
<body>
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h3 class="page-title">Manage Product</h3>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Manage</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="row" style="margin-top: 50px;">
        <div class="col-md-12">
            <h3 class="tm-block-title" style="margin-bottom: 20px;"></h3>
            
            <!-- Search Box -->
            <div class="search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="Search Products...">
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"></h5>
                    <div class="table-responsive">
                        <table id="productTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                <th scope="col">SL. NO.</th>
                                <th scope="col">PRODUCT NAME</th>
                                <th scope="col">MATERIAL</th>
                                <th scope="col">COLOUR</th>
                                <th scope="col">CATEGORY</th>
                                <th scope="col">BRAND</th>
                                <th scope="col">PRICE</th>
                                <th scope="col">IMAGE</th>
                                <th scope="col">DESCRIPTION</th>
                                <th scope="col">&nbsp;</th>
                                <th scope="col">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $count=0;
                                        $sql = "SELECT p.*, b.*, c.*, g.*, m.*, co.* FROM product p 
                                                JOIN material m ON p.material_id=m.material_id 
                                                JOIN colour co ON p.colour_id=co.colour_id 
                                                JOIN category c ON p.category_id=c.category_id 
                                                JOIN brand b ON p.brand_id=b.brand_id 
                                                JOIN gender g ON p.gender_id=g.gender_id";
                                    $result=mysqli_query($conn,$sql);
                                    while($row=mysqli_fetch_array($result)){
                                        $count++;
                                ?>
                                <tr>
                                    <th scope="row"><?php echo $count;?></th>
                                    <td class="tm-product-name"><?php echo $row['product_name'];?></td>
                                    <td><?php echo $row['material'];?></td>
                                    <td><?php echo $row['colour'];?></td>
                                    <td><?php echo $row['category'];?></td>
                                    <td><?php echo $row['brand_name'];?></td>
                                    <td><?php echo $row['price'];?></td>
                                    <td><img style="width:70px;height:50px;" class="img-responsive" src="./uploads/<?php echo $row['image']; ?>" /> </td>
                                    <td><?php echo $row['description'];?></td>
                                    <td>
                                    <a href="Admin_Home.php?page=editproduct&product_id=<?php echo $row['product_id'];?>" class="tm-product-delete-link">
                                        <i class="fas fa-edit tm-product-edit-icon"></i>
                                    </a>
                                    </td>
                                    <td>
                                    <a href="Admin_ManageProduct.php?id=<?php echo $row['product_id'];?>" class="tm-product-delete-link">
                                        <i class="far fa-trash-alt tm-product-delete-icon"></i>
                                    </a>
                                    </td>
                                </tr>
                                <?php }?> 
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            var input, filter, table, tr, td, i, j, txtValue, match;
            input = document.getElementById('searchInput');
            filter = input.value.toLowerCase();
            table = document.getElementById('productTable');
            tr = table.getElementsByTagName('tr');
            
            for (i = 1; i < tr.length; i++) { // Start from 1 to skip header row
                tr[i].style.display = 'none';
                td = tr[i].getElementsByTagName('td');
                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            tr[i].style.display = '';
                            break;
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
