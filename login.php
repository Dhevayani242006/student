<?php
session_start();

if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=="admin" && $password=="admin123")
    {
        $_SESSION['admin']=$username;
        header("Location:index.php");
    }
    else
    {
        $error="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Student Management System</h1>

<h2>Admin Login</h2>

<?php
if(isset($error))
{
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

<label>Username</label><br>
<input type="text" name="username" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<input type="submit" name="login" value="Login">

</form>

</body>
</html>