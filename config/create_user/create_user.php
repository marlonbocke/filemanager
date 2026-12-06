<?php
// is still in development
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(!(isset($_SESSION["loginID"]))) {
    exit("not verificated"); 
} 

if (!isset($_SESSION['user privileges']) || $_SESSION['user privileges'] !== "admin") {
    exit("you have no permission to create new accounts");
}


error_log("--------------------Create account Setup----------------" . date('d.m.Y H:i:s') . "\n", 3, __DIR__ . '/debug.log');

require_once __DIR__ . '/../../db_connections.php';


$step = isset($_GET['step']) ? $_GET['step'] : 'login';


if(!($_POST['action'] === 'create acount')) {
    $_SESSION['error'] = 'Something went wrong';      
    header('Location: index.php?step=create_user');
    exit;
}


error_log("create user \n", 3, __DIR__ . '/debug.log');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$folderName = escapeshellarg($username);
$privilege = $_POST['privilege'] ?? 'unknown';

error_log("privilege:      " .$privilege ." \n", 3, __DIR__ . '/debug.log');


if(empty($username) || empty($password))  {
    $_SESSION['error'] = 'Please provide username, password, email';      
    header('Location: index.php?step=create_user');
    exit;
}
$password = password_hash($password, PASSWORD_DEFAULT);


    
$command = "/var/createfolder.sh $folderName 2>&1";
$output = [];
$status = 0;
exec($command, $output, $status);
$folderName = implode(" | ", $output);

if ($status === 1) {
    error_log("Error (Status $status): " . $output. "\n", 3, __DIR__ . '/debug.log');
    $_SESSION['error'] = 'Error creating folder';
    header('Location: index.php?step=create_user');;
    exit;
} else 
    error_log("Created folder: " . $folderName . "\n", 3, __DIR__ . '/debug.log');



try {
        $new_data = connect_to_db();
        // provived by Google AI-----------
            $stmt = $new_data->prepare(
                    "INSERT INTO `users` (`username`, `credentials`, `user_privileges`, `userpath`) 
                    VALUES (?, ?, ?, ?)"
            );
            // 'ssss' = 4 Strings; bei gehashtem Passwort $hashedPassword statt $password nutzen
            $stmt->bind_param("ssss", $username, $password, $privilege, $folderName);
            $stmt->execute();
        //END--------


    } catch(\Throwable $e){
        $_SESSION['error'] = 'error to store the date in the datebase';          
        error_log($e->getMessage() . "\n", 3, __DIR__ . '/debug.log');
        header('Location: index.php?step=create_user');
        exit;

    }    

$_SESSION['error'] = 'sucess';      
header('Location: index.php?step=create_user');
exit;
