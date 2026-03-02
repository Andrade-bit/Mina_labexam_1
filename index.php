<?php
$conn = mysqli_connect("localhost", "root", "", "studentrecord");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$result = mysqli_query($conn, "SELECT * FROM student_record");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Records</h1>
    <button onclick="window.location.href='student_add.php'">Add Student +</button>

    <table border="1">
        <tr>
            <th>ID Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['ID_number']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td>
                <button onclick="window.location.href='edit.php?id=<?php echo $row['ID_number']; ?>'">Edit</button>
                <button onclick="window.location.href='delete.php?id=<?php echo $row['ID_number']; ?>'">Delete</button>
            </td>
        </tr>
        <?php } ?>

    </table>

</body>
</html>

<?php mysqli_close($conn); ?>