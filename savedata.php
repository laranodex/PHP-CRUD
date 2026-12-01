<?php

$conn = mysqli_connect("localhost", "root", "", "php_crud");


if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $class = $_POST['class'];

    $sqlStudent = "INSERT INTO student(name, address, phone, class) VALUES ('{$name}', '{$address}', '{$phone}','{$class}')";

    $resStudent = mysqli_query($conn, $sqlStudent) or die("Query Unsuccessful!");

    header("Location: http://localhost/PHP%20CRUD/index.php");

    mysqli_close($conn);
}
