    <?php include 'header.php'; ?>
    <?php include 'crud.php'; ?>
    <div class="box">
        <h2>All student</h2>
        <Button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Stduent</Button>
    </div>
        <table class="table table-hover table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php 

            $query = "SELECT * FROM student";
            $resalt = mysqli_query($connection, $query);
            if(!$resalt){
                die("Query Failed". mysqli_error());
            }
            else{
                while($row = mysqli_fetch_assoc($resalt)){
                    ?>
                    <tr>
                        <td> <?php echo $row['ID'] ?></td>
                        <td> <?php echo $row['F_name'] ?></td>
                        <td> <?php echo $row['L_name'] ?></td>
                        <td> <?php echo $row['age'] ?></td>
                        <td> <a href="update_page_1.php?ID=<?php echo $row['ID'] ?>" class="btn btn-success">Update</a></td>
                        <td> <a href="Delete_page.php?ID=<?php echo $row['ID'] ?>" class="btn btn-danger">Delete</a></td>
                    </tr>

                    <?php
                }                

            }

            ?>
        </tbody>
    </table>

    <?php
     
     if(isset($_GET['message'])){
        echo "<h6>". $_GET['message'] . "</h6>";
     }

    ?>
    <?php
     
     if(isset($_GET['insertMsg'])){
        echo "<h6>". $_GET['insertMsg'] . "</h6>";
     }

    ?>

    <?php
     
     if(isset($_GET['delete_msg'])){
        echo "<h6>". $_GET['delete_msg'] . "</h6>";
     }

    ?>

    <!-- Modal -->
<form action="insert_date.php" method="POST">
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
            <div class="form-group">
               <lable for="fname">First Name</lable>
               <input type="text" class="form-control" name="fname" placeholder="Enter First Name">
            </div>
            <div class="form-group">
                <lable for="lname">Last Name</lable>
                <input type="text" class="form-control" name="lname" placeholder="Enter Last Name">
            </div>
            <div class="form-group">
                <lable for="age">Age</lable>
                <input type="text" class="form-control" name="age" placeholder="Enter the age"
            </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="add_student" value="Add" >
      </div>
    </div>
  </div>
</div>
</form>


    <?php include 'footer.php'; ?>