<?php

$conn = mysqli_connect("localhost", "root", "", "php_crud");

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$class = $_POST['class'];

if (isset($_POST['submit'])) {

    $sqlStudent = "UPDATE student SET name='{$name}', address='{$address}', phone='{$phone}', class='{$class}' WHERE id='{$id}'";

    $resStudent = mysqli_query($conn, $sqlStudent) or die("Query Unsuccessful!");

    header("Location: http://localhost/PHP%20CRUD/index.php");

    mysqli_close($conn);
}
