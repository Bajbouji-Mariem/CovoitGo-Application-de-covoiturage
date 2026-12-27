<?php
    require_once "../backend/config.php";
     require_once "../backend/config.php";
     session_start();

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

      // Vérification de la connexion
    
      $type = $_SESSION["type"];

     
    
   $depart = trim($_POST["depart"] ?? "");
   $arrival = trim($_POST["arrival"] ?? "");
   $date = trim($_POST["date"] ?? "");
    if(empty($depart) || empty($arrival) || empty($date))
      {
        $sql = "SELECT * FROM trips as t inner join users u on t. id_conducteur= u.id_user";
        
      }
    else 
      {
       $sql = " SELECT * FROM trips as t inner join users u on t. id_conducteur= u.id_user where depart_city='$depart' and arrival_city='$arrival' and date='$date'";
      
  

      }
     
      
       $result = $connection -> query($sql);
       
       
       if (!$result) {
          die("Erreur SQL : " . $connection->error);
      }

       $trips=$result -> fetch_all(MYSQLI_ASSOC);
       
     
 ?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trajets — CovoitGo</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="site-header">
      <a class="logo" href="index.php"
        ><span class="logo-mark">C</span> Covoit<span>Go</span></a
      >
      <nav class="nav">
        <a href="index.php">Accueil</a
        ><a class="active" href="trips.php">Trajets</a
        ><a href="reservations.php">Mes réservations</a>
        <?php if($type === "conducteur") : ?>
             <a href="dashboard.php">Dashboard</a>
             <a href="MesTrajets.php">Mes Trajets</a>
             <?php endif; ?>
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
    <main class="page-wrap">
      <div class="page-intro">
        <span class="eyebrow">CHOISISSEZ VOTRE DESTINATION</span>
        <h1>Tous les trajets</h1>
        <p>Découvrez les trajets proposés par notre communauté.</p>
      </div>
      <form class="filter-panel" action="trips.php" method="post">
        <label><span>Ville de départ</span><input placeholder="Ex. Rabat"  name="depart" /></label><label >
          <span>Destination</span><input placeholder="Ex. Marrakech" name="arrival" /></label
        ><label><span>Date du voyage</span><input type="date"  name="date" /></label
        ><button class="btn btn-primary" type="submit">Rechercher</button>
      </form>
      <div >
         <div style="text-align: center;font-weight: bolder; font-size: 24px;">
           <?php
              if(empty($trips))
              {
                echo "Aucun trajet disponible";
              }
           ?>
        </div>
        
      </div>
      <div class="trip-list">
        <?php if(!empty($trips)) : ?>
       <div class="results-top">
        <h2>Trajets disponibles <span class="count"><?= count($trips) ?></span></h2>
        <span class="muted"
          >Exemples de trajets à remplacer par les données MySQL</span
        >
        </div>
        <?php endif; ?>
        <?php foreach($trips as $trip) : ?>
         
         <article class="trip-card">
          <div class="trip-route">
            <div class="route-time">
              <strong><?= htmlspecialchars($trip["depart_city"]) ?></strong>
            </div>
            <div class="route-line"><i></i><span><?= substr(htmlspecialchars($trip["hour"]),0,5); ?></span><i></i></div>
            <div class="route-time">
              <strong><?= htmlspecialchars($trip["arrival_city"]) ?></strong>
            </div>
          </div>
          <div class="trip-meta">
            <span>👤 <?= htmlspecialchars($trip["name"]) ?></span><span>💺 <?= htmlspecialchars($trip["dispo_seats"]) ?> places</span>
          </div>
          <div class="trip-price">
            <strong><?= htmlspecialchars($trip["price"]) ?><small>DH</small></strong >
            <a class="btn btn-primary" href="trip-details.php?id_trip=<?=$trip["id_trip"];?>" >Voir détails</a >
          </div>
         </article>
      
          <?php endforeach; ?>
      </div>
    </main>
    <footer class="footer">
      <a class="logo" href="index.php">Covoit<span>Go</span></a>
      <p>Voyagez ensemble. Allez plus loin.</p>
      <small>© 2026 CovoitGo</small>
    </footer>
  </body>
</html>
