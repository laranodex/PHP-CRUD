<?php

$conn = mysqli_connect("localhost", "root", "", "php_crud");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check both requests
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    if (!empty($id) && filter_var($id, FILTER_VALIDATE_INT)) {

        $sqlStudent = "DELETE FROM student WHERE id='{$id}'";

        $resStudent = mysqli_query($conn, $sqlStudent) or die("Query Unsuccessful!");

        header("Location: http://localhost/PHP%20CRUD/index.php");

        mysqli_close($conn);
    } else {
        echo "Invalid Student ID!";
    }
} else {
    echo "Invalid Request!";
}

mysqli_close($conn);
