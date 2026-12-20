<?php 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    exit('Forbidden');
}

if(!isset($_POST['ip']) || !isset($_POST['port']) || !isset($_POST['user']) || !isset($_POST['password']) || !isset($_POST['db_name'])) 
{
    echo "<script>alert('Please try again'); window.location.href = 'index.html';</script>";
    exit;
} 

$ip = $_POST['ip'];
$port = $_POST['port'];
$user = $_POST['user'];
$password = $_POST['password'];
$db_name = $_POST['db_name'];

$file = '/var/config.json';
$jsondata = file_get_contents($file);
$config = json_decode($jsondata, true); 



if (!is_array($config)) {
        $config = [];
    }
 

$config[0] = 
[
    "ip_address" => $ip,
    "port" => $port,
    "username" => $user,
    "password" => $password,
    "databasename" => $db_name,

];

$saved=file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

if ($saved) {
    echo "<script>alert('Config saved'); window.location.href = '/services/filemanager_new/index.php';</script>";
} else {
    echo "<script>alert('Config haven't been saved. Please try again')</script>";
    return;
}


//comming soon: 
// function check_2fa_columns() {
   
// $check = connect_to_db(); // Use the connection from db_connections.php
// $result = mysqli_query($check, "SHOW COLUMNS FROM users LIKE 'totp_secret'");
// error_log("result: " . mysqli_num_rows($result) . "\n", 3, __DIR__ . '/debug.log');
   

// if(mysqli_num_rows($result) == 0) {
//     mysqli_query($check, "ALTER TABLE users ADD COLUMN totp_secret VARCHAR(255) NULL");
// }

// $result = mysqli_query($check, "SHOW COLUMNS FROM users LIKE 'totp_enabled'");

// if(mysqli_num_rows($result) == 0) {
//     mysqli_query($check, "ALTER TABLE users ADD COLUMN totp_enabled TINYINT(1) DEFAULT 0");
// }
// mysqli_close($check);

// }

// check_2fa_columns();
