<?php
$conn = mysqli_connect("localhost", "root", "", "studentrecord");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['ID_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE student_record SET name='$name', email='$email', course='$course' WHERE ID_number='$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM student_record WHERE ID_number='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Student</h1>

    <form method="POST">
        <input type="hidden" name="ID_number" value="<?php echo $row['ID_number']; ?>">

        <label>ID Number:</label><br>
        <input type="text" value="<?php echo $row['ID_number']; ?>" disabled><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

        <label>Email:</label><br>
        <input type="text" name="email" value="<?php echo $row['email']; ?>" required><br><br>

        <label>Course:</label><br>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required><br><br>

        <button type="submit">Save Changes</button>
        <button type="button" onclick="window.location.href='index.php'">Cancel</button>
    </form>

</body>
</html>

<?php mysqli_close($conn); ?>