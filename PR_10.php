<!DOCTYPE html>
<html>
<head>
    <title>PHP POST Form</title>
</head>
<body>

<h2>User Form</h2>

<form method="POST" action="">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    echo "<h3>Entered Details:</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email;
}
?>

</body>
</html>