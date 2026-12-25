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
        <a href="dashboard.php">Dashboard</a>
        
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
      <div class="page-intro">
        <span class="eyebrow">ESPACE PERSONNEL</span>
        <h1>Bonjour,👋</h1>
        <p>Voici un aperçu de votre activité sur CovoitGo.</p>
      </div>
      <div class="stats-grid">
        <article class="stat-card">
          <span>Trajets publiés</span><strong>08</strong
          ><small>Depuis votre inscription</small>
        </article>
        <article class="stat-card">
          <span>Réservations reçues</span><strong>24</strong
          ><small>Sur tous vos trajets</small>
        </article>
        <article class="stat-card">
          <span>Places disponibles</span><strong>12</strong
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
        ><a class="feature-card feature-link" href="trips.php"
          ><span class="feature-icon">⌕</span>
          <h3>Voir les trajets</h3>
          <p>Consultez les trajets disponibles.</p></a
        ><a class="feature-card feature-link" href="reservations.php"
          ><span class="feature-icon">▤</span>
          <h3>Mes réservations</h3>
          <p>Suivez vos réservations.</p></a
        >
      </div>
    </main>
    <footer class="footer"><small>© 2026 CovoitGo</small></footer>
  </body>
</html>
