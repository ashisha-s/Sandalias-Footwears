<?php
//session_start();
include('connection.php');

if(isset($_POST['ids']) && isset($_POST['size_id']) && isset($_POST['stock'])){
    $product_id = $_POST['ids'];
    $size_id = $_POST['size_id'];
    $newstock = $_POST['stock'];

    // Get current stock
    $sql = "SELECT * FROM stock WHERE product_id='$product_id' AND size_id='$size_id'";
    $result = mysqli_query($conn, $sql);

    if($result){
        $row = mysqli_fetch_array($result);
        $newstock += $row['stock'];

        // Update stock
        $sql = "UPDATE stock SET stock='$newstock' WHERE product_id='$product_id' AND size_id='$size_id'";
        if (mysqli_query($conn, $sql)) {
            // Success, you can add a success message or redirect if needed
        } else {
            // Handle error
        }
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
          <h3 class="page-title">Update Stock</h3>
          <div class="ml-auto text-right">
              <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="#">Home</a></li>
                      <li class="breadcrumb-item active" aria-current="page">stock</li>
                  </ol>
              </nav>
          </div>
      </div>
  </div>
</div>
<div class="container mt-5">
  <div style="justify-content: space-between; margin-left: -100px; margin-right: -800px;" class="row">
    <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col">
        <div class="tm-bg-primary-dark tm-block tm-block-products">
          <div class="tm-product-table-container">
            <table class="table table-hover tm-table-small tm-product-table">
              <thead>
                <tr>
                  <th scope="col">SL.No.</th>
                  <th scope="col">PRODUCT NAME</th>
                  <th scope="col">CATEGORY</th>
                  <th scope="col">BRAND</th>
                  <th scope="col">Size</th>
                  <th scope="col">Stock</th>
                  <th scope="col"></th>
                  <th scope="col"></th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $sql = "SELECT product.*, category.*, brand.*, stock.*, size.*
                          FROM product 
                          LEFT JOIN category ON product.category_id = category.category_id 
                          LEFT JOIN brand ON product.brand_id = brand.brand_id 
                          LEFT JOIN stock ON stock.product_id = product.product_id 
                          LEFT JOIN size ON stock.size_id = size.size_id";
                  $result = mysqli_query($conn, $sql);

                  $current_product_id = null;
                  $serial_number = 1;
                  $product_rows = [];

                  // First pass to gather product rows and their counts
                  while ($row = mysqli_fetch_array($result)) {
                      $product_id = $row['product_id'];

                      if (!isset($product_rows[$product_id])) {
                          $product_rows[$product_id] = [
                              'product_info' => $row,
                              'child_rows' => []
                          ];
                      }

                      $product_rows[$product_id]['child_rows'][] = $row;
                  }

                  foreach ($product_rows as $product_id => $product_data) {
                      $row = $product_data['product_info'];
                      $child_rows = $product_data['child_rows'];

                      // Check if product has only one entry
                      if (count($child_rows) == 1) {
                          // Display the single product row with size and stock in the same line
                          echo '<tr class="product-row">';
                          echo '<td>' . $serial_number++ . '</td>';
                          echo '<td>' . $row['product_name'] . '</td>';
                          echo '<td>' . $row['category'] . '</td>';
                          echo '<td>' . $row['brand_name'] . '</td>';
                          echo '<td>' . $child_rows[0]['size'] . '</td>';
                          echo '<td>' . $child_rows[0]['stock'] . '</td>';
                          echo '<form action="" method="POST">';
                          echo '<td>';
                          echo '<input type="number" name="stock">';
                          echo '</td>';
                          echo '<td>';
                          echo '<input type="hidden" name="ids" value="' . $row['product_id'] . '">';
                          echo '<input type="hidden" name="size_id" value="' . $child_rows[0]['size_id'] . '">';
                          echo '<input type="submit" name="update" class="btn btn-success">';
                          echo '</td>';
                          echo '</form>';
                          echo '</tr>';
                      } else {
                          // Output the main product row
                          echo '<tr class="product-row">';
                          echo '<td>' . $serial_number++ . '</td>';
                          echo '<td>' . $row['product_name'] . '</td>';
                          echo '<td>' . $row['category'] . '</td>';
                          echo '<td>' . $row['brand_name'] . '</td>';
                          echo '<td colspan="2"></td>'; // Leave these columns empty for the child rows
                          echo '<td></td>'; // Empty for child rows
                          echo '<td></td>';
                          echo '</tr>';

                          // Display the child rows
                          echo '<tbody class="child-rows">';
                          foreach ($child_rows as $child_row) {
                              echo '<tr class="child-row">';
                              echo '<td></td>';
                              echo '<td></td>';
                              echo '<td></td>';
                              echo '<td></td>';
                              echo '<td>' . $child_row['size'] . '</td>';
                              echo '<td>' . $child_row['stock'] . '</td>';
                              echo '<form action="" method="POST">';
                              echo '<td>';
                              echo '<input type="number" name="stock">';
                              echo '</td>';
                              echo '<td>';
                              echo '<input type="hidden" name="ids" value="' . $row['product_id'] . '">';
                              echo '<input type="hidden" name="size_id" value="' . $child_row['size_id'] . '">';
                              echo '<input type="submit" name="update" class="btn btn-success">';
                              echo '</td>';
                              echo '</form>';
                              echo '</tr>';
                          }
                          echo '</tbody>';
                      }
                  }
                ?>  
              </tbody>    
            </table>
          </div>
        </div>
    </div>
  </div>
</div>
</body>
</html>
