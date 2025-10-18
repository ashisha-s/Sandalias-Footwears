<?php 
include('connection.php');

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $delete_sql = "DELETE FROM staff WHERE staff_id = $id";
  if (mysqli_query($conn, $delete_sql)) {
      //Redirect back to the view staffs page after successful 
      header('Location:Admin_Home.php?page=staff');
      
  } else {
      echo "Error updating record: " . mysqli_error($conn);
  }
}

if(isset($_POST["addstaff"])){
  $staffname=$_POST['staffname'];
  $address=$_POST['address'];
  $contactno=$_POST['contactno'];
  $age=$_POST['age'];
  $gender=$_POST['gender'];
  $photo=$_FILES['photo']['name'];
  move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo);
  $sql="INSERT INTO staff(staff_name,address,contact_number,age,gender,photo)
  VALUES('$staffname','$address','$contactno','$age','$gender','$photo')";
  if(mysqli_query($conn,$sql))
  {
    //header("location:Admin_addproduct.php");
  
  }
  else{
    $message2="Some errror occured!!";
    echo"<script>alert('$message2');</script>";
  }
  
}



if (isset($_POST['update'])) {
  // Ensure staff_id is set
  if (isset($_POST['staff_id'])) {
      $staff_id = $_POST['staff_id'];
  } else {
      // Handle the error case where staff_id is not set
      echo 'error: staff_id not set';
      exit;
  }

  $staffname = $_POST['staffname'];
  $address = $_POST['address'];
  $contactno = $_POST['contactno'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  
  if ($_FILES['photo']['name']) {
      $photo = $_FILES['photo']['name'];
      move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);
      $sql = "UPDATE staff SET staff_name = '$staffname', address = '$address', contact_number = '$contactno', age = '$age', gender = '$gender', photo = '$photo' WHERE staff_id = '$staff_id'";
  } else {
      $sql = "UPDATE staff SET staff_name = '$staffname', address = '$address', contact_number = '$contactno', age = '$age', gender = '$gender' WHERE staff_id = '$staff_id'";
  }

  if (mysqli_query($conn, $sql)) {
      echo 'success';
  } else {
      echo 'error';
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

  <body id="reportsPage">

    <!-- modal form for staff-->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Staff</h1>
      </div>
      <div class="modal-body">
        <form action="" method="POST" enctype="multipart/form-data" novalidate onsubmit="return validateForm()">
            <div class="form-group">
              <label for="staffname">Staff Name</label>
              <input type="text" name="staffname" class="form-control" id="staffname" required>
              <div class="invalid-feedback">Please provide a valid name.</div>
            </div>
            <div class="form-group">
            <label for="address">Address</label>
            <textarea rows="3" name="address" class="form-control" id="address" required></textarea>
            <div class="invalid-feedback">Please provide an address.</div>
            </div>
            <div class="form-group">
            <label for="contactno">Contact Number</label>
            <input type="text" name="contactno" class="form-control" id="contactno" required>
            <div class="invalid-feedback">Please provide a contact number.</div>
            </div>
            <div class="form-group">
            <label for="age">Age</label>
            <input type="text" name="age"  class="form-control" id="age" required>
            <div class="invalid-feedback">Please provide your age.</div>
            </div>
            <div class="form-group">
            <label for="gender">Gender</label>
            <select id="gender" class="form-control" name="gender" required>
                        <option value="" disabled selected>Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
            <div class="invalid-feedback">Please select a gender.</div>
            </div>
            <div class="form-group">
            <label for="photo">Photo</label>
            <input type="file" class="form-control" name="photo" id="photo" required>
            <div class="invalid-feedback">Please upload a photo.</div>
            </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" name="addstaff">Add</button>
              </div>
          </form> 
        </div>
      </div>
  </div>
</div>


    <div class="container mt-5">
      
      <div style=" justify-content: space-between;
  margin-left: -100px;
  margin-right: -800px;" class="row ">
  
        <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8 tm-block-col">
          <div class="tm-bg-primary-dark tm-block tm-block-products">
            <div class="tm-product-table-container">
            </div>
            <!-- table container -->
            <button type="button" class="btn btn-primary btn-block text-uppercase mb-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">+Add New Staff</button>
            
          </div>
              <table class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th scope="col">Sl. No.</th>
                    <th scope="col">STAFF NAME</th>
                    <th scope="col">ADDRESS</th>
                    <th scope="col">CONTACT NUMBER</th>
                    <th scope="col">AGE</th>
                    <th scope="col">GENDER</th>
                    <th scope="col">PHOTO</th>
                    <th scope="col">&nbsp;</th>
                    <th scope="col">&nbsp;</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                $count=0;
                  $sql="SELECT* FROM staff";
                  $result=mysqli_query($conn,$sql);
                  while($row=mysqli_fetch_array($result)){
                    $count++;
                ?>
                  <tr>
                    <td><?php echo $count;?></td>
                    <td class="tm-product-name"><?php echo $row['staff_name'];?></td>
                    <td><?php echo $row['address'];?></td>
                    <td><?php echo $row['contact_number'];?></td>
                    <td><?php echo $row['age'];?></td>
                    <td><?php echo $row['gender'];?></td>
                    <td><img style="width:70px;height:50px;" class="img-responsive" src="./uploads/<?php echo $row['photo']; ?>" /> </td>
                    <td>
                    <a 
                      href="#" 
                      class="tm-product-edit-link" 
                      data-bs-toggle="modal" 
                      data-bs-target="#editStaffModal"
                      data-id="<?php echo $row['staff_id'];?>"
                      data-name="<?php echo $row['staff_name'];?>"
                      data-address="<?php echo $row['address'];?>"
                      data-contact="<?php echo $row['contact_number'];?>"
                      data-age="<?php echo $row['age'];?>"
                      data-gender="<?php echo $row['gender'];?>"
                      data-photo="<?php echo $row['photo'];?>"
                    >
                      <i class="fas fa-edit tm-product-edit-icon"></i>
                    </a>
                    </td>
                    <td>
                      <a href="Admin_ManageStaff.php?id=<?php echo $row['staff_id']; ?>" class="tm-product-delete-link">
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



<!-- Update details modal -->
<div class="modal fade" id="editStaffModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editStaffModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editStaffModalLabel">Edit Staff Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editStaffForm" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
        <input type="hidden" name="staff_id" id="editStaffId">
        <div class="form-group">
        <label for="editStaffName">Staff Name</label>
        <input type="text" class="form-control" name="staffname" id="editStaffName" required><br>
        </div>
        <div class="form-group">
        <label for="editAddress">Address</label>
        <textarea rows="3" class="form-control" name="address" id="editAddress" required></textarea><br>
        </div>
        <div class="form-group">
        <label for="editContactNo">Contact Number</label>
        <input type="text" class="form-control" name="contactno" id="editContactNo" required><br>
        </div>
        <div class="form-group">
        <label for="editAge">Age</label>
        <input type="text" class="form-control" name="age" id="editAge" required><br>
        </div>
        <div class="form-group">
        <label for="editGender">Gender</label>
        <select class="form-control" id="editGender" name="gender">
          <option value="" disabled selected>Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
          <option value="other">Other</option>
        </select>
        </div><br>
        <div class="form-group">
        <label>Photo Upload</label>                              
        <img class="form-control" id="current_image" alt="Current Image" style="width: 150px; height: 150px;" /><br>
        <label for="editImage">Upload New Image (optional)</label>
        <input class="form-control"  type="file" class="form-control" name="photo" id="editImage">
        </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" name="update">Save Changes</button>
        </div>
      </form> 
    </div>
  </div>
</div>


    


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var editButtons = document.querySelectorAll('.tm-product-edit-link');
    
    editButtons.forEach(function(button) {
      button.addEventListener('click', function(event) {
        var staffId = this.getAttribute('data-id');
        var staffName = this.getAttribute('data-name');
        var address = this.getAttribute('data-address');
        var contact = this.getAttribute('data-contact');
        var age = this.getAttribute('data-age');
        var gender = this.getAttribute('data-gender');
        var photo = this.getAttribute('data-photo');

        document.getElementById('editStaffId').value = staffId;
        document.getElementById('editStaffName').value = staffName;
        document.getElementById('editAddress').value = address;
        document.getElementById('editContactNo').value = contact;
        document.getElementById('editAge').value = age;
        document.getElementById('editGender').value = gender;
        document.getElementById('current_image').src = './uploads/' + photo;
      });
    });
  });

  function validateForm() {
    var valid = true;
    var elements = document.querySelectorAll('#staticBackdrop .form-control');

    elements.forEach(function(element) {
      if (!element.checkValidity()) {
        valid = false;
        element.classList.add('is-invalid');
      } else {
        element.classList.remove('is-invalid');
        element.classList.add('is-valid');
      }
    });

    return valid;
  }
</script>

  </body>
</html>
