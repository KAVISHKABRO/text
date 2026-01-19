<?php include "header.php"; ?>
<?php include "crud.php"; ?>

    <?php
    if(isset($_GET['ID'])){
        $id = $_GET['ID'];
    

        $quary = "SELECT * FROM student WHERE ID = $id";
        $resalt = mysqli_query($connection, $quary);
        if(!$resalt){
            die("Query Failed". mysqli_error());
        }
        else{
            $row = mysqli_fetch_assoc($resalt);             
        }
    }

    ?>

    <?php
        if(isset($_POST['update_student'])){
            if(isset($_GET['id_new'])){
                $idnew = $_GET['id_new'];
            }

            $f_name = $_POST['fname'];
            $l_name = $_POST['lname'];    
            $age = $_POST['age'];

            $quary = "UPDATE student 
          SET F_name='$f_name', L_name='$l_name', age='$age' 
          WHERE ID=$idnew";
            

            $resalt = mysqli_query($connection, $quary);

            if(!$resalt){
                die("quary fail".mysqli_error());
            }
            else {
                    header('location:index.php?update_msg=You have successfuly update the data.');
            }
        }
    
    ?>
    <form action="update_page_1.php?id_new=<?php echo $id ?>" method="POST">
        <div class="form-group">
               <lable for="fname">First Name</lable>
               <input type="text" class="form-control" name="fname" placeholder="Enter First Name" value="<?php echo $row['F_name']?>">
            </div>
            <div class="form-group">
                <lable for="lname">Last Name</lable>
                <input type="text" class="form-control" name="lname" placeholder="Enter Last Name" value="<?php echo $row['L_name']?>">
            </div>
            <div class="form-group">
                <lable for="age">Age</lable>
                <input type="text" class="form-control" name="age" placeholder="Enter the age" value="<?php echo $row['age']?>">
            </div>
                <input type="submit" value="Update" class="btn btn-success" name="update_student" id="updatebtn">
            
    </form>     

<?php include "footer.php"; ?> 