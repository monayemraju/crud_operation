<?php include('header.php'); ?>
<?php include('dbcon.php'); ?>

<?php

if(isset($_GET['id'])){
    $id = $_GET['id'];
}

$quary = "SELECT * FROM `students` WHERE `id` = '$id'";
$result = mysqli_query($connection, $quary);

if(!$result){
    die("Quary Failed". mysqli_error($connection));
}

else{
   $row = mysqli_fetch_assoc($result);


        // $first_name = $row['first_name'];
        // $last_name = $row['last_name'];
        // $age = $row['age'];
    
}

?>

<?php

if(isset($_POST['update_students'])) {

    if(isset($_GET['id_new'])){
        $idnew = $_GET['id_new'];
    }

    $fname = $_POST['f_name'];
    $lname = $_POST['l_name'];
    $age = $_POST['age'];

    $quary = "UPDATE `students` SET `first_name`='$fname',`last_name`='$lname',`age`='$age' WHERE `id` = '$idnew'";

    $result = mysqli_query($connection, $quary);

    if(!$result){
        die("Quary Failed". mysqli_error($connection));
    }

    else{
        header("Location: index.php?update_msg=Data Updated Successfully.");
    }
}

?>

<form action="update.php?id_new=<?php echo $id; ?>" method="POST" class="w-50 mx-auto mt-3">
    <div class="form-group">
       <label for="f_name" class="form-label">First Name</label>
       <input type="text" class="form-control" name="f_name" value="<?php echo $row['first_name']; ?>">
   </div>
   <div class="form-group">
       <label for="l_name" class="form-label">Last Name</label>
       <input type="text" class="form-control" id="l_name" name="l_name" value="<?php echo $row['last_name']; ?>">
   </div>
   <div class="form-group">
       <label for="age" class="form-label">Age</label>
       <input type="text" class="form-control" id="age" name="age" value="<?php echo $row['age']; ?>">
   </div>
   <input type="submit" value="Update" class="btn btn-success mt-3" name="update_students">
</form>




<?php include('footer.php'); ?>