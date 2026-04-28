<!DOCTYPE html>
<html>
<head>
    <title>String Manipulation</title>
</head>
<body>

<h2>String Manipulation Program</h2>

<form method="POST">
    Enter String: <input type="text" name="str" required>
    <br><br>
    <input type="submit" name="submit" value="Process">
</form>

<?php
if(isset($_POST['submit'])) {

    $str = $_POST['str'];

    echo "<h3>Results:</h3>";

    // String Length
    echo "Length: " . strlen($str) . "<br>";

    // Reverse String
    echo "Reverse: " . strrev($str) . "<br>";

    // Substring (first 5 characters)
    echo "Substring (first 5 chars): " . substr($str, 0, 5) . "<br>";
}
?>

</body>
</html>