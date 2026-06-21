 <?php
$servername = "localhost"; 
$username = "root";  
$password = "";  // Blank password for XAMPP
$database = "dataauth";  
$port = 3306;  // Use 3306 if you changed it in my.ini

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 

<!-- uyuyfyig -->



