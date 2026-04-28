<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        h1{
            width:150px;
            height:70px;
            background:linier-gradient (90deg,red,yellow);
        }
        .y{
            
            border-radius:5opx; 
            border-radius:59px;

        }
      
        </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$conn = new mysqli("localhost", "root", "",
"school_portal");
if($_POST) {
$name = $_POST['name'];
$password = $_POST['password'];
$result = $conn->query("SELECT * FROM students_result
WHERE name='$name' AND password='$password'");
if($row = $result->fetch_assoc()) {
echo "<h1>Welcome $row[Name]!</h1>";
echo "<h2>Your Result: $row[RESULT] out of
100</h2>";
echo "<a
href='antye.php'><button>logout</button></a>";
} else {
echo "<h1>Incorrect Name or Password</h1>";
echo "<a href='antye.php'>Try Again</a>";
}
exit;
}
?>
<div class="y">
<h1 id="s">Students Result</h1>
<form method="POST">
Name: <input type="text" name="name" required><br><br>
Password: <input type="password"name="password"
required><br><br>
<button>Login</button>
</form>
</div>
</body>
</html>