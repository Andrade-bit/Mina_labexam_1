<?php
$conn = mysqli_connect("localhost", "root", "", "studentrecord");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET['id'];
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    $sql = "DELETE FROM student_record WHERE ID_number='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    $result = mysqli_query($conn, "SELECT * FROM student_record WHERE ID_number='$id'");
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "Student not found!";
        echo '<br><a href="index.php">Back to Student List</a>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Delete Student</h1>

    <p>Are you sure you want to delete this student?</p>

    <table border="1">
        <tr>
            <th>ID Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
        </tr>
        <tr>
            <td><?php echo $row['ID_number']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course']; ?></td>
        </tr>
    </table>

    <br>
    <button onclick="window.location.href='delete.php?id=<?php echo $id; ?>&confirm=yes'">Yes, Delete</button>
    <button onclick="window.location.href='index.php'">Cancel</button>

</body>
</html>

<?php mysqli_close($conn); ?>