<?php 
error_log("activate_2FA Script \n", 3, __DIR__ . '/debug.log');
    Session_start();
    require_once '../../vendor/autoload.php';     ///var/www/html/services/filemanager_new/vendor/autoload.php
    require_once __DIR__ . '/../../db_connections.php';

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Invalid request method.';
    $step = 'login';
     header('Location: /services/filemanager_new/2FA-Setup/index.php');

}

    if(!isset($_SESSION['provide_2FA'])){ 
        error_log("User not found. \n", 3, __DIR__ . '/debug.log');     
        $_SESSION['error'] = "User not found";
         header('Location: index.php?step=setup_2fa');
        exit;    
    }
    
    // $connection = connect_to_db();
    // $sql_checkuser = "SELECT * FROM users WHERE username='" . $_SESSION['provide_2FA'] . "'";
    // $result_checkuser = mysqli_query($connection, $sql_checkuser);

    // if(mysqli_num_rows($result_checkuser) == 0)
    // {
    //     error_log("User not found in the database \n", 3, __DIR__ . '/debug.log');     
    //     $error= "User not found in the database";
    //      header('Location: index.php?step=login&error=' . urlencode($error));
    //     exit;
    // }


    use OTPHP\TOTP;
    use Psr\Clock\ClockInterface;

    // PSR-20 Clock Implementierung
    class MyClock implements ClockInterface {
        public function now(): \DateTimeImmutable {
            return new \DateTimeImmutable();
        }
    }
    $clock = new MyClock();

if (!isset($_POST['action_setup']) && !isset($_POST['action'])) {
    $_SESSION['error'] = 'Invalid action.';
    $step = 'login';
    header('Location: /services/filemanager_new/2FA-Setup/index.php');
    exit;
}


if($_POST['action_setup'] === 'request_setup2FA') 
{
    
    error_log("Request to setup 2FA. \n", 3, __DIR__ . '/debug.log');     
    

    if (empty($_POST['email']|| empty($_POST['password'])|| empty($_POST['confirm_password']))) {
        $_SESSION['error'] = 'Email and password are required.';
        header('Location: index.php?step=add_information');
        exit;
    }
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];    


    if ($password !== $confirm_password) {
        $_SESSION['error'] = 'Passwords do not match.';
        header('Location: index.php?step=add_information');
        exit;
    } else 
    $new_credentials = password_hash($password, PASSWORD_DEFAULT);


    $connection = connect_to_db();
    $username = $_SESSION['provide_2FA'];
    $sql="UPDATE `users` SET `email` = '$email', `credentials` = '$new_credentials' WHERE `users`.`username` = '$username';";

        if (!mysqli_query($connection, $sql)) {
            //throw new Exception('Error updating user information: ' . mysqli_error($connection));
            error_log("Error updating user information: " . mysqli_error($connection) . "\n", 3, __DIR__ . '/debug.log');
            mysqli_close($connection);
             $_SESSION['error'] = 'Error updating user information. Please inform Marlon';
            header('Location: index.php?step=add_information');
            exit;        
 }

$_SESSION['error'] = 'sucess';      
header('Location: index.php?step=setup_2fa');
exit;
   
} else if($_POST['action_setup'] === 'setup_2fa') 
{
    error_log("QR Code generation. \n", 3, __DIR__ . '/debug.log');     
    $otp = TOTP::generate($clock, 32);
    $secret = $otp->getSecret();
            
    $_SESSION['temp_secret'] = $secret;
    $otp->setLabel("WebApp - " . $_SESSION['temp_user']);
    $_SESSION['qr_code'] = $otp->getQrCodeUri(
                'https://api.qrserver.com/v1/create-qr-code/?data=[DATA]&size=300x300&ecc=M',
                '[DATA]'
        );
    header('Location: index.php?step=confirm_2fa');
    exit;


} elseif ($_POST['action'] === 'confirm_2fa') {
   
 
    if (!(isset($_SESSION['provide_2FA'])) && !(isset($_SESSION['temp_secret']))) {
        $_SESSION['error']  = 'Something went wrong';
        mysqli_close($connection);               
        header('Location: index.php?step=confirm_2fa');
           

    }
        $code = $_POST['code'] ?? '';
        $username = $_SESSION['provide_2FA'];
        $secret = $_SESSION['temp_secret'];
            
        $otp = TOTP::createFromSecret($secret);
            
        if (!($otp->verify($code, null, 1))) {
            $_SESSION['error']  = 'Invaild code. Please try again';          
            header('Location: index.php?step=confirm_2fa');
            mysqli_close($connection);      
            exit;
                
        }
        $connection = connect_to_db();
        $username_escaped = mysqli_real_escape_string($connection, $username);
        $secret_escaped = mysqli_real_escape_string($connection, $secret);
        $sql = "UPDATE users SET totp_secret='$secret_escaped', totp_enabled=1 WHERE username='$username_escaped'";
                
        if (!(mysqli_query($connection, $sql))) {               
            $_SESSION['error'] = 'Error to store the 2FA secret key. Please inform Marlon';
            mysqli_close($connection);               
            header('Location: index.php?step=confirm_2fa');
            exit;
        }

        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
                    
        unset($_SESSION['temp_user']);
        unset($_SESSION['temp_secret']);
        unset($_SESSION['qr_code']);
        mysqli_close($connection);
               
        $_SESSION['error'] = '2FA Setup is now completed. Please loging to you account again, to ensure everthing works fine';
        header('Location: /services/filemanager_new/2FA-Setup/index.php');
        exit;
    }




