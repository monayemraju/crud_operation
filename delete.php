<?php include('dbcon.php')?>

<?php 

if(isset($_GET['id'])){
    $id = $_GET['id'];
}

$quary = "DELETE FROM `students` WHERE `id` = '$id'";
$result = mysqli_query($connection, $quary);

if(!$result){
    die("Quary Failed". mysqli_error($connection));
}

else{
    header("Location: index.php?delete_msg=Data Deleted Successfully.");
}


?>