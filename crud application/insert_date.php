<?php include "crud.php"; ?>
<?php



if(isset($_POST['add_student'])){
   $f_name = $_POST['fname'];
   $l_name = $_POST['lname'];
    $age = $_POST['age'];

    if($f_name == "" || empty($f_name)){
        header("Location: index.php?message=Pleass enter the first name!");
    }

   else {
    $Sql = "INSERT INTO student (F_name, L_name, age) 
            VALUES ('$f_name', '$l_name', $age)";

    $result = mysqli_query($connection, $Sql);

    if(!$result){
        die("Query failed: " . mysqli_error($connection));
    }
    else{
        header("Location: index.php?insertMsg=Your data has been added");
    }
    }
}


?>