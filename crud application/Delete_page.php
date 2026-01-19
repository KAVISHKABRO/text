<?php include "crud.php"; ?>
<?php 

    if(isset($_GET['ID'])){
        $id = $_GET['ID'];
    
    $quary = "DELETE FROM student WHERE ID = $id ";
    $resalt = mysqli_query($connection, $quary);   
    
    if(!$resalt){
        die("quary fail".mysqli_error());
    }
    else{
        header('location:index.php?delete_msg=You have successfuly delete the data.');
    }
    
    }
?>