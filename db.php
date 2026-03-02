<?php
$conn = mysqli_connect("localhost", "root", "", "studentrecord");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>