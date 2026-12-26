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

if ($type !== "conducteur" && $type !== "passager") {
    header("Location: login.php");
    exit;
}


try
{
  $sql = "select * from users u inner join trips t on u.id_user=t.id_conducteur where id_user=? ";
  $stmt = $connection->prepare($sql);
  $stmt->bind_param("i", $_SESSION["user_id"]);
  $stmt->execute();
  $result = $stmt->get_result();
  $conducteur = $result->fetch_assoc();
 
}
catch (mysqli_sql_exception $e)
{
  echo "<script> console.log('Erreur:',". json_encode($e->getMessage()) .")</script>";
}
?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — CovoitGo</title>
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
        
        <a class="btn btn-primary" href="publish-trip.php"
          >+ Publier un trajet</a
        >
         <div class="header-actions">
            <a class="btn btn-light red-btn" href="logout.php">
                Deconnexion
            </a>
        </div>
      </div>
    </header>
    <main class="page-wrap">
      <div class="page-intro" style ="position:relative">
        <span class="eyebrow">ESPACE PERSONNEL</span>
        <h1>Bonjour,<?= htmlspecialchars($conducteur["name"]); ?>👋</h1>
        <p>Voici un aperçu de votre activité sur CovoitGo.</p>
         <a class="btn btn-primary btn-full" style="position: absolute;top:0;right:0; width:30%" href="trip-details.php"
            >Rechercher un trajet</a
          >
      </div>
      <div class="stats-grid">
        <article class="stat-card">
         <?php 
                    try
                      {
                        $connection->begin_transaction();
                        $sql = "select count(*) as count from  trips  where id_conducteur=?;";
                        $stmt = $connection->prepare($sql);
                        $stmt->bind_param("i", $_SESSION["user_id"]);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $count = $result->fetch_assoc();
                        $stmt->close();
                        $sql = "select count(r.id_reservation) as count from users u inner join trips t  on u.id_user=t.id_conducteur inner join Reservations r  on t.id_trip=r.id_trip where u.id_user=?";
                        $stmt = $connection->prepare($sql);
                        $stmt->bind_param("i", $_SESSION["user_id"]);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $countRes = $result->fetch_assoc();
                        $stmt->close();
                        $sql = " select  sum(t.dispo_seats) as sum from users u inner join trips t  on u.id_user=t.id_conducteur  where u.id_user=?";
                        $stmt = $connection->prepare($sql);
                        $stmt->bind_param("i", $_SESSION["user_id"]);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $countPlace =$result->fetch_assoc();
                        $stmt->close();
                       

                        
                      }
                      catch (mysqli_sql_exception $e)
                      {
                        $connection->rollback();
                        echo "<script> console.log('Erreur:',". json_encode($e->getMessage()) .")</script>";
                      }
          ?>
          <span>Trajets publiés</span><strong><?= htmlspecialchars(json_encode($count["count"])) ?></strong
          ><small>Depuis votre inscription</small>
        </article>
        <article class="stat-card">
          <span>Réservations reçues</span><strong><?= htmlspecialchars(json_encode($countRes["count"])) ?></strong
          ><small>Sur tous vos trajets</small>
        </article>
        <article class="stat-card">
          <span>Places disponibles</span><strong><?= htmlspecialchars(json_encode((int) $countPlace["sum"])) ?></strong
          ><small>Sur vos trajets à venir</small>
        </article>
      </div>
      <div class="section-heading dashboard-heading">
        <div>
          <span class="eyebrow">GESTION</span>
          <h2>Vos raccourcis</h2>
        </div>
      </div>
      <div class="feature-grid">
        <a class="feature-card feature-link" href="publish-trip.php"
          ><span class="feature-icon">＋</span>
          <h3>Publier un trajet</h3>
          <p>Proposez un nouveau voyage.</p></a
        ><a class="feature-card feature-link" href="comment.php"
          ><span class="feature-icon">💬</span>
          <h3>Voir les commentaires</h3>
          <p>Consultez les commentaires disponibles.</p></a
        ><a class="feature-card feature-link" href="reservations.php"
          ><span class="feature-icon">▤</span>
          <h3>Mes réservations</h3>
          <p>Suivez vos réservations.</p></a>
      </div>
    </main>
    <footer class="footer"><small>© 2026 CovoitGo</small></footer>
  </body>
</html>
