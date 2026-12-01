<?php include 'header.php';

$conn = mysqli_connect("localhost", "root", "", "php_crud");

$sqlStudent = "SELECT s.*, c.name as className FROM student s
        INNER JOIN class c ON s.class = c.id ORDER BY id DESC";

$resStudent = mysqli_query($conn, $sqlStudent);
?>
<div id="main-content">
    <h2>All Records</h2>
    <table cellpadding="7px">
        <thead>
            <th>Id</th>
            <th>Name</th>
            <th>Address</th>
            <th>Class</th>
            <th>Phone</th>
            <th>Action</th>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($resStudent) > 0) :
                $i = 1;
                while ($rowStudent = mysqli_fetch_assoc($resStudent)):
            ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $rowStudent['name']; ?></td>
                        <td><?php echo $rowStudent['address']; ?></td>
                        <td><?php echo $rowStudent['className']; ?></td>
                        <td><?php echo $rowStudent['phone']; ?></td>
                        <td>
                            <a href='edit.php?id=<?php echo $rowStudent['id']; ?>'>Edit</a>
                            <!-- <a href='deletedata.php?id=<?php echo $rowStudent['id']; ?>'>Delete</a> -->

                            <form action="deletedata.php" method="post" style="display:inline;">
                                <input type="hidden" name="id"
                                    value="<?php echo $rowStudent['id']; ?>">

                                <button type="submit" name="delete" onclick="return confirm('Are you sure you want to delete this record?')">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
            <?php endwhile;
            endif;
            ?>
        </tbody>
    </table>
</div>
</div>
</body>

</html>