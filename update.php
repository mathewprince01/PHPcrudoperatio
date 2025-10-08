
<?php
include 'connect.php';
$id=$_GET['updateid'];
if(isset($_POST['submit'])){ 
    $name=$_POST['fname'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $mobile=$_POST['mobile'];

    $sql="update`curd` set id=$id,name='$name',email='$email',mobile='$mobile',password='$password' where id=$id";
    $result=mysqli_query($con,$sql);

    if($result){
       //  echo "Data Update successfully";
        header('location:display.php');
    }
    else{
        die(mysqli_error($con));
    }


}

?>

<!doctype html>
<html lang="en"> 
  <head>
<meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css" integrity="sha384-CfCrinSRH2IR6a4e6fy2q6ioOX7O6Mtm1L9vRvFZ1trBncWmMePhzvafv7oIcWiW" crossorigin="anonymous">

    <title>CrudOperation</title>
  </head>
  <body>
 
  <div class="container">
   <form method="post">
  <div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" id="name" name="fname">
    <div id="nameError"></div>
  </div>
  <div class="mb-3">
    <label for="Email" class="form-label">Email</label>
    <input type="email" class="form-control" id="Email" name="email">
    <div id="emailError"></div>
  </div>
      <div class="mb-3">
      <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password">
        <div id="passwordError"></div>
      </div>


      <div class="mb-3">
        <label for="mobile" class="form-label">Mobile</label>
        <input type="text" class="form-control" id="mobile" name="mobile">
        <div id="mobileError"></div>
      </div>
       <button type="submit" class="btn btn-primary" name="submit">Update</button>

 
</form>
  </div>
  </body>
</html>