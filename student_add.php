<?php
$conn = mysqli_connect("localhost", "root", "", "studentrecord");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_number = $_POST['ID_number'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    $sql = "INSERT INTO student_record (ID_number, name, email, course) 
            VALUES ('$id_number', '$name', '$email', '$course')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Create Student Record</h1>
    <form class="form" method="POST">
        <label for="ID_number">ID Number:</label><br>
        <input type="text" id="ID_number" name="ID_number" required><br><br>

        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="course">Course:</label><br>
        <input type="text" id="course" name="course" required><br><br>

        <input type="submit" value="Add Student">
        <br>
        <a href="index.php">Back to Student List</a>
    </form>
    
    
</body>
</html>