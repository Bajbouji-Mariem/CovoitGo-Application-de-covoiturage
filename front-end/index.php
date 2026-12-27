
<?php

  require_once "../backend/config.php";
     session_start();

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

      // Vérification de la connexion
      

      $type = $_SESSION["type"];

     
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CovoitGo — Voyagez ensemble</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="index.php"><span class="logo-mark">C</span> Covoit<span>Go</span></a>
  <nav class="nav">
    <a class="active" href="index.php">Accueil</a><a href="trips.php">Trajets</a>
    <a href="reservations.php">Mes réservations</a>
    <?php if($type === "conducteur") : ?>
             <a href="dashboard.php">Dashboard</a>
             <a href="MesTrajets.php">Mes Trajets</a>
             <?php endif; ?>
  </nav>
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
</header>
<main>
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow">LE COVOITURAGE, PLUS SIMPLE</span>
      <h1>La route est plus belle <em>à plusieurs.</em></h1>
      <p>Trouvez un trajet, partagez les frais et faites de belles rencontres. Votre prochain voyage commence ici.</p>
      <a class="btn btn-primary btn-large" href="trips.php">Trouver un trajet <span>→</span></a>
      <div class="trust-row"><div class="avatar-stack"><i>Y</i><i>S</i><i>M</i><i>+</i></div><span><strong>Une communauté</strong><br>qui voyage ensemble</span></div>
    </div>
    <div class="hero-art">
      <div class="sun"></div><div class="road"></div>
      <div class="trip-float"><span class="float-icon">✦</span><div><strong>Voyagez malin</strong><small>Économisez sur vos trajets</small></div></div>
      <div class="car">🚙</div>
      <div class="location-tag"><span>📍</span> Marrakech → Casablanca</div>
    </div>
  </section>

 


  <section class="section">
    <div class="section-heading"><div><span class="eyebrow">SIMPLE COMME BONJOUR</span><h2>Comment ça marche ?</h2></div><p>Partez l'esprit tranquille en trois étapes.</p></div>
    <div class="feature-grid">
      <article class="feature-card"><span class="feature-icon">⌕</span><h3>1. Trouvez</h3><p>Recherchez un trajet selon votre ville de départ, destination et date.</p></article>
      <article class="feature-card"><span class="feature-icon">♧</span><h3>2. Réservez</h3><p>Choisissez le trajet qui vous convient et réservez vos places.</p></article>
      <article class="feature-card"><span class="feature-icon">↗</span><h3>3. Voyagez</h3><p>Rencontrez votre conducteur et profitez du voyage ensemble.</p></article>
    </div>
  </section>
  <?php if($type === "conducteur") : ?>
  <section class="cta-band"><div><span class="eyebrow">VOUS AVEZ UNE VOITURE ?</span><h2>Transformez vos places libres en belles rencontres.</h2></div><a class="btn btn-white" href="publish-trip.php">Publier un trajet →</a></section>
  <?php endif; ?>
</main>
<footer class="footer"><a class="logo" href="index.php">Covoit<span>Go</span></a><p>Voyagez ensemble. Allez plus loin.</p><small>© 2026 CovoitGo — Tous droits réservés.</small></footer>
</body></html>
