<?php
include 'db.php';

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $photo = $_FILES['photo']['name'];
$temp = $_FILES['photo']['tmp_name'];

move_uploaded_file($temp, "uploads/" . $photo);

    $sql = "INSERT INTO students(name, email, phone, course, photo)
VALUES('$name','$email','$phone','$course','$photo')";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>alert('Student Added Successfully');</script>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add New Student</h2>

<form action="" method="POST"
enctype="multipart/form-data">

<label>Student Name:</label><br>
<input type="text" name="name" required><br><br>

<label>Email:</label><br>
<input type="email" name="email" required><br><br>

<label>Phone:</label><br>
<input type="text" name="phone" required><br><br>

<label>Course:</label><br>
<input type="text" name="course" required><br><br>
<label>Student Photo:</label><br>
<input type="file" name="photo" accept="image/*" required><br><br>
<input type="submit" name="submit" value="Save Student">

</form>

</body>
</html>