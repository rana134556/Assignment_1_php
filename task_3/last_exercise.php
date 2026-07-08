<?php
session_start();

if(isset($_SESSION['errors'])){
  foreach( $_SESSION['errors']  as $error){
     ?>
 <div class="alert alert-danger w-75 m-auto mt-3">
 
 <?php echo $error ."<br>"; ?>
 </div>

    <?php
   
 
}
unset($_SESSION['errors']);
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
    <form class="w-2000 m-auto my-4" action="assignment_1.php" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label"> Product Price</label>
    <input type="text" name="price" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text"></div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Number Of Pieces</label>
    <input type="text" name="quantity" class="form-control" id="exampleInputPassword1">
  </div>
  
  <button name="submit" type="submit" class="btn btn-primary">Submit</button>
</form>





</body>
</html>