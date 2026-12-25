<?php 
    session_start();
    require_once "../backend/config.php";
    mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
    $message="";
    if($_SERVER["REQUEST_METHOD"]==="POST"){
      try
      {
            $email=$_POST["email"] ?? "";
          $password=$_POST["password"] ?? "";

          
          
          if(empty($email) || empty($password))
            {
               $message='Remplir les champs ';
            }
          else
            {
              $sql= "select * from users where email=? ";
              $stmt = $connection-> prepare($sql);
              $stmt -> bind_param("s",$email);
              $stmt -> execute();
              $result = $stmt->get_result();
              $users= $result-> fetch_assoc();
                if($users === null)
                 {
                   $message='Utilisateur pas trouver';
                  
                 }  
                 else if($password!==$users["password"])
                  {
                   
                     $message="mot de passe Incorrect ";
                  }
                  else
                  {
                        $message="";
                        $_SESSION["user_id"]= $users["id_user"];
                        $_SESSION["type"]=$users["type"];
                        header("Location:reservations.php");
                        exit;
                  }
          
            }
 
      }
      catch(mysqli_sql_exception $e)
      {
           echo "<script> console.log(".$e->getMessage()."); </script>";

      }
           }
   
?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion — CovoitGo</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body class="auth-body">
    <a class="logo auth-logo" href="index.php"
      ><span class="logo-mark">C</span> Covoit<span>Go</span></a
    >
    <main class="auth-card">
   <div style="display: flex; justify-content: space-between; align-items: center;">
    <a class="back-link" href="index.php">← Accueil</a>
    <span class="eyebrow">HEUREUX DE VOUS REVOIR</span>
</div>
      <h1>Connexion</h1>
      <p class="muted">Connectez-vous pour continuer votre voyage.</p>
      <form action="login.php" method="post">
        <label>
          <span>Adresse e-mail</span >
          <input
            type="email"
            placeholder="exemple@email.com" name="email"
            value="<?= htmlspecialchars($_POST["email"]); ?>"
           />
            </label >
            <label>
              <span>Mot de passe</span>
              <input type="password" name="password"
              placeholder="Votre mot de passe"   /></label>
              <small id="Message" style="color: red;background-color:#F8CECC;text-align: center;border-radius:5px;"> <?=$message ?></small>
            <button class="btn btn-primary btn-full" type="submit">
          Se connecter
        </button>
      </form>
      <p class="auth-switch">
        Vous n'avez pas de compte ? <a href="register.php">Créer un compte</a>
      </p>
    </main>
  </body>
</html>
