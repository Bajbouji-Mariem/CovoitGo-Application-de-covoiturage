<?php
  session_start();

      require_once "../backend/config.php";

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

      // Vérification de la connexion
      if (!isset($_SESSION["user_id"]) || !isset($_SESSION["type"])) {
          header("Location: login.php");
          exit;
      }
      $type = $_SESSION["type"];

      if ($type !== "conducteur" ) {
          header("Location: index.php");
          exit;
      }
      
    
      
?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Publier un trajet — CovoitGo</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="site-header">
      <a class="logo" href="index.php"
        ><span class="logo-mark">C</span> Covoit<span>Go</span></a
      >
      <nav class="nav">
        <a href="index.php">Accueil</a><a href="trips.php">Trajets</a
        ><a href="reservations.php">Mes réservations</a>
        <a class="active"  href="dashboard.php">Dashboard</a>
      </nav>
      <div class="header-actions">
    <?php     
    session_start();
    if (isset($_SESSION["user_id"]) || isset($_SESSION["type"])) :?>
   <div class="header-actions">
            <a class="btn btn-light red-btn" href="logout.php">
                Deconnexion
            </a>
        </div>
    <?php else:  ?>  

  <div class="header-actions"><a class="btn btn-light" href="login.php">Connexion</a><a class="btn btn-primary" href="register.php">Créer un compte</a></div>
   <?php endif; ?>
      </div>
    </header>
    <main class="page-wrap narrow">
      <div class="page-intro">
        <span class="eyebrow">CONDUCTEUR</span>
        <h1>Publier un trajet</h1>
        <p>Partagez votre trajet et proposez vos places disponibles.</p>
      </div>
      <section class="content-card">
        <form class="form-grid">
          <label
            ><span>Ville de départ</span
            ><input type="text" placeholder="Ex. Rabat" required /></label
          ><label
            ><span>Ville d'arrivée</span
            ><input type="text" placeholder="Ex. Casablanca" required /></label
          ><label
            ><span>Date du trajet</span><input type="date" required /></label
          ><label
            ><span>Heure de départ</span><input type="time" required /></label
          ><label
            ><span>Prix par place (DH)</span
            ><input type="number" min="1" placeholder="60" required /></label
          ><label
            ><span>Nombre de places</span
            ><input
              type="number"
              min="1"
              max="8"
              placeholder="3"
              required /></label
          ><label class="full-field"
            ><span>Description (facultatif)</span
            ><textarea
              rows="4"
              placeholder="Ajoutez des informations utiles..."
            ></textarea></label
          ><button class="btn btn-primary full-field" type="submit">
            Publier le trajet
          </button>
        </form>
      </section>
    </main>
    <footer class="footer"><small>© 2026 CovoitGo</small></footer>
  </body>
</html>
