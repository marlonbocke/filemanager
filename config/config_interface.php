<?php 
session_start();
if(!($_SESSION["loginID"])){
       exit("not verificated"); 
   } 

if(!isset($_SESSION['user privileges']) &&$_SESSION['user privileges'] =="admin"){
     exit("you have not permission, to create new accounts ");
}


?>



<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Config</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>" />
    <style>
      * {
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
      }

      body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: url("DJI_0566.jpeg") no-repeat center center fixed;
      }

      .config-container {
        background: #ffffff;
        padding: 30px;
        width: 600px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      }

      .config-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
      }

      label {
        display: block;
        margin-bottom: 2px;
        font-weight: bold;
        color: #555;
      }

      input[type="text"],
      input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
      }

      input:focus {
        outline: none;
        border-color: #4caf50;
        box-shadow: 0 0 5px rgba(76, 175, 80, 0.4);
      }

      button {
        width: 100%;
        padding: 12px;
        background-color: #4caf50;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
      }

      button:hover {
        background-color: #43a047;
      }
    </style>
  </head>
  <body>
    <div class="config-container">
      <h2>Config Window</h2>
      <lable>Here you can connect your datebase with filemanager. </lable>
      <br />
      <br />
      <form method="post" action="config.php">
        <label>IP adress</label>
        <input type="text" name="ip" value="127.0.0.1" required />

        <label>Port</label>
        <input type="text" name="port" value="3306" required />

        <label>Username</label>
        <input type="text" name="user" value="admin" required />

        <label>Passwort</label>
        <input type="password" name="password" value="M10%bock" required />

        <label>Name of the Database</label>
        <input type="text" name="db_name" value="filemanager" required />

        <button type="submit">Commit</button>
      </form>
    </div>
  </body>
</html>
