
 <!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
            font-family: Arial, sans-serif;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(45deg, #ff6b6b, #ffa500, #ffff00, #00ff00, #00ffff, #0000ff, #ff00ff);
            background-size: 400% 400%;
            animation: backgroundAnimation 30s ease infinite;
        }

        .login-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }

        .login-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-container .input-container {
            position: relative;
            margin-bottom: 20px;
        }

        .login-container .input-container i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .login-container .input-container input {
            display: block;
            width: 300px;
            padding: 10px 10px 10px 40px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .login-container button {
            display: block;
            width: 320px;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @keyframes backgroundAnimation {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        .login-link {
          font-weight: bold;
          color: white;
          text-decoration: none;
    
        }
        .panel {
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .panel-body {
            padding: 15px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <form class="form" method="post">
    
        <div class="background"></div>
        <div class="login-container">
            <h1>Connexion</h1>
            <?php   if(!empty($error)){ ?>   
          <div class="alert alert-danger text-center" role="alert">
          
           <?= afficher_error($error);?>
         
             </div>
             <?php  }?> 
            <div class="input-container">
                <i class="fas fa-user"></i>
                <input type="text" name="nom" placeholder="Nom" />
            </div>
            <div class="input-container">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Mot de passe" />
            </div>
            <button type="submit" name="submit">Connexion</button>
        </div>
    </form>
</body>
</html>