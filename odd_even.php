<html>
<body>
<h2>Check odd or even</h2>
<form method="post">
enter a number:<input type="number" name="num" required>
<input type="submit" name="submit" value="check">
</form>

<?php
if(isset($_POST['submit'])) {
$num = $_POST['num'];
if ($num % 2 == 0) {
    echo "$num is Even";
} else {
    echo "$num is Odd";
}
}
?>
</body>
</html>
