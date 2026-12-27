
<?php
   
   
    require_once "../backend/config.php";
     session_start();

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
      
    
            $type = $_SESSION["type"];
        
     
      
     

    if(empty($_GET["id_trip"]))
      {
        header("Location:trips.php");
        exit;
      }
    $sql ="select * from trips t inner join users u on t.id_conducteur=u.id_user where id_trip=?";
    $stmt=$connection->prepare($sql);
    $stmt->bind_param("s", $_GET["id_trip"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $trip= $result->fetch_assoc();
    $stmt->close();
    // echo "<script>console.log(".json_encode($trip).") </script>";
    


?>


<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Détails du trajet — CovoitGo</title>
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
    <main class="page-wrap narrow">
      <a class="back-link" href="trips.php">← Retour aux trajets</a>
      <div class="page-intro">
        <span class="eyebrow">DÉTAILS DU VOYAGE</span>
        <h1><?= htmlspecialchars($trip["depart_city"]) ?> <em>→</em> <?= htmlspecialchars($trip["arrival_city"]) ?></h1>
        <p>Un trajet confortable, partagé avec la communauté CovoitGo.</p>
      </div>
      <div class="detail-layout">
        <section class="content-card">
          <h2>Informations du trajet</h2>
          <div class="detail-route">
            <div><strong><?= htmlspecialchars($trip["depart_city"]) ?> <em>→</em> <?= htmlspecialchars($trip["arrival_city"]) ?></strong></div>
          </div>
          <div class="info-grid">
            <div><small>Date</small><strong><?= htmlspecialchars($trip["date"]) ?></strong></div>
            <div>
              <small>Places disponibles</small><strong><?= htmlspecialchars($trip["dispo_seats"]) ?></strong>
            </div>
            <div><small>Prix par place</small><strong><?= htmlspecialchars($trip["price"]) ?> DH</strong></div>
            <div><small>Heurs </small> <strong><?= substr(htmlspecialchars($trip["hour"]) ,0,5) ?></strong></div>
          </div>
          <hr />
          <h2>À propos du conducteur</h2>
          <div class="driver">
            <div class="driver-avatar">Y</div>
            <div>
              <strong><?= htmlspecialchars($trip["name"]) ?></strong
              ><small>Conducteur · ⭐ 
                <?php
                 $moyen= "select avg(rv.rating) as moyenn from Reservations r inner join Reviews rv on r.id_reservation = rv.id_reservation inner join trips t on r.id_trip=t.id_trip where t.id_trip=?;";
                 $stmt2=$connection->prepare($moyen);
                 $stmt2->bind_param("d",$trip["id_trip"]);
                 $stmt2->execute();
                 $result2 = $stmt2->get_result();
                 $stmt2->close();
                 $avg = $result2->fetch_assoc();
                 echo $avg["moyenn"] ;
                 ?> /5</small>
            </div>
          </div>
          <p class="muted">
            Bonjour ! Je propose ce trajet dans une ambiance conviviale. Soyez à
            l'heure au point de rendez-vous.
          </p>
        </section>
        <form class="booking-card" method="POST">
          <span class="eyebrow">VOTRE RÉSERVATION</span>
          <h2><?= htmlspecialchars($trip["price"]) ?> DH <small>/ place</small></h2>
          <label
            ><span>Nombre de places</span
            ><input type="number" name="seats" placeholder="5 places .."/>
            <input type="text" hidden value="<?=htmlspecialchars($_SESSION["user_id"])  ?>" />
</label
          >
          <?php
          
         
       if ($_SERVER["REQUEST_METHOD"] === "POST") {

      // Vérification de la connexion
      if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"]) ) {
          header("Location: login.php");
          exit;
      }
      
         
     $id_passager = $_SESSION["user_id"];
    $id_trip = (int)$_GET["id_trip"];
    $seats = trim($_POST["seats"] ?? "");
    $status = "en_attente";
   
    // 1. Vérification du nombre de places

    if ($seats === "" || !ctype_digit($seats) || (int)$seats <= 0) {

        $message = "Veuillez choisir un nombre de places valide.";

        $typeMessage = "Error";
    } else {

        $seats = (int)$seats;

        try {

            $connection->begin_transaction();

            // 2. Vérifier et diminuer les places disponibles

            $sql = "UPDATE trips
                    SET dispo_seats = dispo_seats - ?
                    WHERE id_trip = ?
                    AND dispo_seats >= ?";

            $stmt = $connection->prepare($sql);

            $stmt->bind_param("iii", $seats, $id_trip, $seats);

            $stmt->execute();

            // 3. Vérifier si une ligne a été modifiée

            if ($stmt->affected_rows === 0) {

                $connection->rollback();

                $message = "Désolé, aucune place disponible ou nombre de places insuffisant.";
                $typeMessage = "Error";

            } else {

                $stmt->close();

                // 4. Ajouter la réservation

                $sql = "INSERT INTO Reservations
                        (id_passager, id_trip, nombre_seats, `date`, status)
                        VALUES (?, ?, ?, CURDATE(), ?)";

                $stmt = $connection->prepare($sql);

                $stmt->bind_param(
                    "iiis",
                    $id_passager,
                    $id_trip,
                    $seats,
                    $status
                );

                $stmt->execute();

                $stmt->close();

                // 5. Valider la transaction

                $connection->commit();

                
                 header("Location: reservations.php");
                exit;

            }
         if (isset($_GET["success"])) {
               $message = "Réservation effectuée avec succès !";
                $typeMessage = "success";
            }
        } catch (Throwable $e) {

            $connection->rollback();

            error_log($e->getMessage());

            $message = "Une erreur est survenue lors de la réservation.";
           $typeMessage = "Error";
        }
    }

    
}
          ?>
          <?php if (!empty($message)): ?>
          <div class="<?= $typeMessage; ?>" style="width:100%;text-align: center;padding: 2px;font-size: 13px; "><?=htmlspecialchars($message) ?></div>
        
         <?php endif; ?>
          <button class="btn btn-primary btn-full" style="margin-top: 5px;" type="submit"
            >Réserver maintenant</button >
    </form>
      </div>
      <section >

    <h2>Avis des passagers</h2>
    <section class="reviews-section">

   
    <?php
    
      $comm= "select * from Reservations r inner join Reviews rv on r.id_reservation = rv.id_reservation inner join trips t on r.id_trip=t.id_trip  inner join users u on r.id_passager=u.id_user where t.id_conducteur=?;";
      $stmt3=$connection->prepare($comm);
      $stmt3->bind_param("i",$trip["id_user"]);
      $stmt3->execute();
      $result3= $stmt3->get_result();
      $reviews =$result3-> fetch_all(MYSQLI_ASSOC);
     if (empty($reviews)): ?>

        <p>Aucun avis pour le moment.</p>

    <?php else: ?>

        <?php foreach ($reviews as $review): ?>

            <div class="review-card">

                <strong>
                    <?= htmlspecialchars($review["name"]) ?>
                </strong>

                <span class="review-rating">
                    <?=  str_repeat("★", (int)$review["rating"]) ?>
                </span>

                <p>
                    <?= htmlspecialchars($review["avis"]) ?>
                </p>

                <small>
                    <?= htmlspecialchars($review["date"]) ?>
                </small>

            </div>

              <?php endforeach; ?>

          <?php endif; ?>
      </section>
       </section>
    </main>
    <footer class="footer">
      <a class="logo" href="index.php">Covoit<span>Go</span></a
      ><small>© 2026 CovoitGo</small>
    </footer>
  </body>
</html>
