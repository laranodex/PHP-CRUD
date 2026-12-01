<?php include 'header.php';

$conn = mysqli_connect("localhost", "root", "", "php_crud");

$id = $_GET['id'];

// Fetch all Classes
$sqlClasses = "SELECT * FROM class";
$resClasses = mysqli_query($conn, $sqlClasses);

// Fetch student record
$sqlStudent = "SELECT s.*, c.id as classId, c.name as className FROM student s
        INNER JOIN class c ON s.class = c.id WHERE s.id = $id";

$resStudent = mysqli_query($conn, $sqlStudent) or die("Query Unsuccessful!");

if (mysqli_num_rows($resStudent) > 0) {
    $rowStudent = mysqli_fetch_assoc($resStudent);
?>
    <div id="main-content">
        <h2>Update Record</h2>
        <form class="post-form" action="updatedata.php" method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="hidden" name="id" value="<?php echo $rowStudent['id']; ?>" />

                <input type="text" name="name" value="<?php echo $rowStudent['name']; ?>" />
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" value="<?php echo $rowStudent['address']; ?>" />
            </div>
            <div class="form-group">
                <label>Class</label>
                <select name="class">
                    <option value="" selected disabled>Select Class</option>

                    <?php
                    if (mysqli_num_rows($resClasses) > 0) :
                        while ($rowClasses = mysqli_fetch_assoc($resClasses)):
                            if ($rowClasses['id'] == $rowStudent['class']) {
                                echo '<option value="' . $rowClasses['id'] . '" selected>' . $rowClasses['name'] . '</option>';
                            } else {
                                echo '<option value="' . $rowClasses['id'] . '">' . $rowClasses['name'] . '</option>';
                            }
                        endwhile;
                    endif;
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $rowStudent['phone']; ?>" />
            </div>
            <input class="submit" type="submit" name="submit" value=" Update" />
        </form>
    </div>
<?php } ?>

</body>

</html>