<?php
$name  = $_POST['name']  ?? '';
$email = $_POST['email'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form B</title>
</head>
<body>

<h3>Form B (Auto Filled via POST)</h3>

<form>
    Name: <input type="text" value="<?php echo htmlspecialchars($name); ?>"><br><br>
    Email: <input type="email" value="<?php echo htmlspecialchars($email); ?>"><br>
</form>

</body>
</html>
