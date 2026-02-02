<?php
$host = 'db';
$user = 'sunny';
$pass = 'password';
$dbname = 'asm_php2';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
echo "<h1>Kết nối CSDL thành công!</h1>";
echo "<p>Chào mừng đến với ASM PHP 2.</p>";
phpinfo();
?>
