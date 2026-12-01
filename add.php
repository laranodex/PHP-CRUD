<?php include 'header.php';

$conn = mysqli_connect("localhost", "root", "", "php_crud");

// Fetch all Classes
$sqlClasses = "SELECT * FROM class";
$resClasses = mysqli_query($conn, $sqlClasses);

?>
<div id="main-content">
    <h2>Add New Record</h2>
    <form class="post-form" action="savedata.php" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" />
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" />
        </div>
        <div class="form-group">
            <label>Class</label>
            <select name="class">
                <option value="" selected disabled>Select Class</option>

                <?php
                if (mysqli_num_rows($resClasses) > 0) :
                    while ($rowClasses = mysqli_fetch_assoc($resClasses)):
                        echo '<option value="' . $rowClasses['id'] . '">' . $rowClasses['name'] . '</option>';
                    endwhile;
                endif;
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" />
        </div>
        <input class="submit" type="submit" name="submit" value="Save" />
    </form>
</div>
</div>
</body>

</html>