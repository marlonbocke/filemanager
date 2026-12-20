<?php
Session_start();
if(!isset($_SESSION['provide_2FA'])){ 
  error_log("User not found. \n", 3, __DIR__ . '/debug.log');     
 header('Location: /services/filemanager_new/');
exit;
}

//error_log("It's works. \n", 3, __DIR__ . '/debug.log');     




?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>" />

    <title>Account Setup</title>
    </style>
</head>
<body>

    <div class="container">

        <div class="card">
        
            <?php if(isset($_SESSION['error'])): ?>
            <div class="alert-danger"> 
            <?php echo $_SESSION['error'] ?>
                </div>    
                <?php  
                unset($_SESSION['error']);
                endif; ?>

        
        <?php if ($_GET['step'] === 'add_information'): ?>
                <div class="header">
                    <h1>Hello <?php echo htmlspecialchars($_SESSION['provide_2FA']); ?></h1>
                      <p>Complete Your Profile to use the file manager</p>  
                </div>
                 <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="activate_2FA.php">
                    <input type="hidden" name="action_setup" value="request_setup2FA" required/>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="text" id="email" name="email" required />
                    </div>
                    <div class="form-group">
                        <label for="password"> Please set a new password:</label>
                        <input type="password" id="password" name="password" required/>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password"> Please confirm your password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required/>
                    </div>
                    <label class="radio-option">
                        <input type="radio" name="privilege" value="check_agree" required>
                        <span> I have understand the risks to use the file manager. </span>
                        </label>       

                    <button type="submit" class="btn">Submit</button>       
                </form>
     
        <?php elseif ($_GET['step'] === 'setup_2fa'): 
            error_log("Step: 2fa_setup. \n", 3, __DIR__ . '/debug.log');
            
            ?>
                <div class="header">
                    <h1>🛡️2FA-Setup</h1>
                    <p>Improve the security of your data</p>
                </div>
                 <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
                <?php endif; ?>

                <div class="info-box">
                    <strong>ℹ️ Two factor authentication</strong><br>
                    Die 2FA bietet zusätzlichen Schutz für deinen Account. Du benötigst eine Authenticator-App wie:
                    <ul>
                        <li>Google Authenticator</li>
                        <li>Microsoft Authenticator</li>
                        <li>Authy</li>
                    </ul>
                </div>

                <form method="POST" action="activate_2FA.php">
                    <input type="hidden" name="action_setup" value="setup_2fa">
                    <button type="submit" class="btn">activate 2FA now</button>
                </form>
                <form method="POST" action="activate_2FA.php" style="margin-top: 10px;">
                    <input type="hidden" name="action" value="skip_2fa">
                    <button type="submit" class="btn btn-secondary">Set up later</button>
                </form>

        <?php elseif ($_GET['step'] === 'confirm_2fa'): ?>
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

                <form method="POST" action="activate_2FA.php" >
                    <input type="hidden" name="action" value="confirm_2fa">
                    
                    <div class="form-group">
                        <label for="code">6-stelliger Code:</label>
                        <input type="text" id="code" name="code" required maxlength="6" pattern="\d{6}" placeholder="123456" autofocus>
                    </div>
                
                    <button type="submit" class="btn">2FA aktivieren</button>
                </form>

            <?php elseif ($_GET['step'] === 'verify_2fa'): ?>
                <div class="header">
                    <h1>🔒 2FA-Verifizierung</h1>
                    <p>Gib deinen 6-stelligen Code ein</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="info-box">
                    Öffne deine Authenticator-App und gib den aktuellen 6-stelligen Code ein.
                </div>

                <form method="POST" action="activate_2FA.php">
                    <input type="hidden" name="action" value="verify_2fa">
                    
                    <div class="form-group">
                        <label for="code">2FA-Code:</label>
                        <input type="text" id="code" name="code" required maxlength="6" pattern="\d{6}" placeholder="123456" autofocus>
                    </div>

                    <button type="submit" class="btn">Verifizieren</button>
                </form>

                <div class="link-text">
                    <a href="?step=login">Zurück zum Login</a>
                </div>
            <?php endif; ?>

            <p style="text-align: center; font-size: 0.9em; color: #666; margin-top: 20px;">© 2026 Ugreen NAS Server. Besitzer ist <a href="https://bockelmanncloud.de/about-me.html" style="color: #667eea; text-decoration: none;">Marlon Bockelmann</a>.</p>

        </div>
    </div>
</body>
</html>