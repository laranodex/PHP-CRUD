<?php include 'header.php'; ?>


<div id="main-content">
    <h2>Delete Record</h2>
    <form class="post-form" action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
        <div class="form-group">
            <label>Id</label>
            <input type="text" name="id" />
        </div>
        <input class="submit" type="submit" name="deletebtn" value="Show" />
    </form>

    <?php
    if (isset($_POST['deletebtn'])) {

        $conn = mysqli_connect("localhost", "root", "", "php_crud");

        $id = $_POST['id'];

        if (empty($id)) {
            echo "<p style='color:red; text-align: center; '>Please Enter Student ID.</p>";
        } else {

            // Fetch all Classes
            $sqlClasses = "SELECT * FROM class";
            $resClasses = mysqli_query($conn, $sqlClasses);

            // Fetch student record
            $sqlStudent = "SELECT s.*, c.id as classId, c.name as className
                       FROM student s
                       INNER JOIN class c ON s.class = c.id
                       WHERE s.id = $id";

            $resStudent = mysqli_query($conn, $sqlStudent);

            if (mysqli_num_rows($resStudent) > 0) {

                $rowStudent = mysqli_fetch_assoc($resStudent);
    ?>


                <form class="post-form" action="deletedata.php" method="post">

                    <div class="form-group">
                        <label>Name</label>
                        <input type="hidden" name="id"
                            value="<?php echo $rowStudent['id']; ?>" />

                        <input type="text" name="name"
                            value="<?php echo $rowStudent['name']; ?>" readonly />
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address"
                            value="<?php echo $rowStudent['address']; ?>" readonly />
                    </div>

                    <div class="form-group">
                        <label>Class</label>
                        <select name="class" disabled>
                            <?php
                            if (mysqli_num_rows($resClasses) > 0):
                                while ($rowClasses = mysqli_fetch_assoc($resClasses)):
                                    if ($rowClasses['id'] == $rowStudent['class']) {
                                        echo '<option value="' . $rowClasses['id'] . '" selected>'
                                            . htmlspecialchars($rowClasses['name']) .
                                            '</option>';
                                    }
                                endwhile;
                            endif;
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone"
                            value="<?php echo $rowStudent['phone']; ?>" readonly />
                    </div>

                    <!-- <input class="submit" type="submit" name="submit" value="Delete" /> -->

                    <input class="submit" type="submit" name="delete" value="Delete"
                        onclick="return confirm('Are you sure you want to delete this record?')" />

                </form>


    <?php
            } else {
                echo "<p style='color:red;text-align: center; '>No Student Found with this ID.</p>";
            }
        }
    }
    ?>


</div>
</body>

</html>