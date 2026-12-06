<?php
session_start();
if(!($_SESSION["loginID"])){
       exit("not verificated"); 
   } 

if(!isset($_SESSION['user privileges']) &&$_SESSION['user privileges'] =="admin"){
     exit("you have not permission, to create new accounts ");
}


if(!(isset($step))){
  $step = $_GET['step'] ?? 'create_user';  
} 

?>


<html lang="de">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>" />
    <title>Account registration</title>
  </head>

  <body>

    <?php if($_SESSION['error']): ?>
    <script>alert('<?php echo htmlspecialchars($_SESSION['error']); ?>');</script>
    <?php unset($_SESSION['error']); ?>   
    <?php endif; ?>
   
<div class="container">
     <div class="card">

    <?php if ($step === 'create_user'): ?>
        <h1>Create account</h1>
        <br>
        <br>          
        <form method="POST" action="create_user.php">
            <input type="hidden" name="action" value="create acount" required/>
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required />
            </div>
                <div class="form-group">
                <label for="password">OneTime Password:</label>
                <input type="password" id="password" name="password" required/>
            </div>


            <lable for="privilege">Privilege </lable>
                <label class="radio-option">
                <input type="radio" name="privilege" value="admin">
                <span>Admin</span>
             </label>
            <label class="radio-option">
                <input type="radio" name="privilege" value="user">
                <span>User</span>
            </label>     
            <button type="submit" class="btn">Create</button>
        </form>



    <?php elseif ($step === 'setup 2FA verfication'): ?>


                <div class="header">
                    <h1>🛡️ 2FA Einrichten</h1>
                    <p>Erhöhe die Sicherheit deines Accounts</p>
                </div>

                <div class="info-box">
                    <strong>ℹ️ Zwei-Faktor-Authentifizierung</strong><br>
                    Die 2FA bietet zusätzlichen Schutz für deinen Account. Du benötigst eine Authenticator-App wie:
                    <ul>
                        <li>Google Authenticator</li>
                        <li>Microsoft Authenticator</li>
                        <li>Authy</li>
                    </ul>
                </div>

                <form method="POST">
                    <input type="hidden" name="action" value="setup_2fa">
                    <button type="submit" class="btn">2FA jetzt aktivieren</button>
                </form>

                <form method="POST" style="margin-top: 10px;">
                    <input type="hidden" name="action" value="skip_2fa">
                    <button type="submit" class="btn btn-secondary">Später einrichten</button>
                </form>

        <?php elseif ($step === 'confirm_2fa'): ?>


                <div class="header">
                    <h1>📱 QR-Code scannen</h1>
                    <p>Scanne den Code mit deiner Authenticator-App</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="qr-container">
                    <img src="<?php echo htmlspecialchars($_SESSION['qr_code']); ?>" alt="QR Code">
                </div>

                <div class="info-box">
                    <strong>Schritte:</strong><br>
                    1. Öffne deine Authenticator-App<br>
                    2. Wähle "Account hinzufügen"<br>
                    3. Scanne den QR-Code<br>
                    4. Gib den 6-stelligen Code unten ein
                </div>

                <div class="secret-display">
                    Manueller Key: <?php echo htmlspecialchars($_SESSION['temp_secret']); ?>
                </div>

                <div class="warning-box">
                    ⚠️ Wichtig: Nach der Bestätigung wird dieser Key sicher in deiner Datenbank gespeichert!
                </div>

                <form method="POST">
                    <input type="hidden" name="action" value="confirm_2fa">
                    
                    <div class="form-group">
                        <label for="code">6-stelliger Code:</label>
                        <input type="text" id="code" name="code" required maxlength="6" pattern="\d{6}" placeholder="123456" autofocus>
                    </div>

                    <button type="submit" class="btn">2FA aktivieren</button>
                </form>


        <?php else: ?>







        <?php endif; ?>



  </div>
    </div>
  </body>
</html>
