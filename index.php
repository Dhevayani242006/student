<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location:login.php");
    exit();
}

include 'db.php';
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$totalResult = mysqli_fetch_assoc($totalQuery);
$totalStudents = $totalResult['total'];
$countQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$countResult = mysqli_fetch_assoc($countQuery);
$totalStudents = $countResult['total'];
$courseQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT course) AS totalCourses FROM students");
$courseResult = mysqli_fetch_assoc($courseQuery);
$totalCourses = $courseResult['totalCourses'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Student Management System</h1>
<div class="dashboard">

    <div class="card">
        <h2>Total Students</h2>
        <h1><?php echo $totalStudents; ?></h1>
    </div>

    <div class="card">
        <h2>Total Courses</h2>
        <h1><?php echo $totalCourses; ?></h1>
    </div>

</div>

<h3>Welcome, <?php echo $_SESSION['admin']; ?></h3>
<h3>Total Students: <?php echo $totalStudents; ?></h3>
<a href="logout.php">
    <button style="float:right;">Logout</button>
</a>

<a href="add.php">
    <button>Add Student</button>
</a>

<br><br>

<form method="GET">
    <input type="text" name="search" placeholder="Search by Name">
    <input type="submit" value="Search">
</form>

<br>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Action</th>
</tr>

<?php

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = $_GET['search'];
    $sql = "SELECT * FROM students WHERE name LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM students";
}

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td>
    <img src="uploads/<?php echo $row['photo']; ?>"
         width="70"
         height="70"
         style="border-radius:50%;">
</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['course']; ?></td>

<td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>