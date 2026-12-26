<?php
   
   
    require_once "../backend/config.php";
     session_start();

      mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
      
        // Vérification de la connexion
        if (!isset($_SESSION["user_id"]) || !isset($_SESSION["type"])) {
            header("Location: login.php");
            exit;
        }
     
    

    // if(empty($_GET["id_trip"]))
    //   {
    //     header("Location:trips.php");
    //     exit;
    //   }*
    try{

    
    $sql ="SELECT rv.avis, rv.rating, rv.date,
                   u.name ,
                   t.depart_city, t.arrival_city

            FROM Reviews rv

            INNER JOIN Reservations r
                ON rv.id_reservation = r.id_reservation

            INNER JOIN trips t
                ON r.id_trip = t.id_trip

            INNER JOIN users u
                ON r.id_passager = u.id_user

            WHERE t.id_conducteur = ?

           ORDER BY rv.date DESC";
            $stmt=$connection->prepare($sql);
            $stmt->bind_param("s", $_SESSION["user_id"]);
            $stmt->execute();
            $result = $stmt->get_result();
            $infos= $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            $sql = "SELECT
            AVG(rv.rating) AS moyenne,
            COUNT(rv.id_review) AS total
                FROM Reviews rv
                INNER JOIN Reservations r
                    ON rv.id_reservation = r.id_reservation
                INNER JOIN trips t
                    ON r.id_trip = t.id_trip
                WHERE t.id_conducteur = ?";
            $stmt=$connection->prepare($sql);
            $stmt->bind_param("s", $_SESSION["user_id"]);
            $stmt->execute();
            $result = $stmt->get_result();
            $reviews= $result->fetch_assoc();
            $stmt->close();
           
    }
    catch(mysqli_sql_exception $e){

        echo "<script> console.log(Erreur:,".json_encode($e->getMessage()).")</script>";
    }  


?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes avis reçus - CovoitGo</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <a class="logo" href="index.php">
        <span class="logo-mark">C</span>
        Covoit<span>Go</span>
    </a>

    <nav class="nav">
        <a href="index.php">Accueil</a>
        <a href="trips.php">Trajets</a>
        <a href="reservations.php">Mes réservations</a>
        <a class="active" href="avis.php">Mes avis</a>
    </nav>

    <div class="header-actions">
        <a class="btn btn-light red-btn" href="logout.php">
            Déconnexion
        </a>
    </div>

</header>


<main class="page-wrap">

    <div class="page-intro">

        <span class="eyebrow">VOTRE ESPACE</span>

        <h1>Mes avis reçus</h1>

        <p>Découvrez les commentaires des passagers sur vos trajets.</p>

    </div>


   

        <!-- Statistiques -->

        <section class="reviews-stats">

            <div class="content-card">
                <span>Note moyenne</span>

                <h2>
                    
                    ⭐ <?= htmlspecialchars($reviews["moyenne"]); ?> / 5
                </h2>
            </div>

            <div class="content-card">
                <span>Total des avis</span>

                <h2><?= htmlspecialchars($reviews["total"]); ?></h2>
            </div>

        </section>


        <!-- Commentaires -->

        <section class="content-card reviews-container">

            <h2>Commentaires des passagers</h2>

            <?php if (empty($reviews)): ?>

                <p>Aucun avis pour le moment.</p>

            <?php else: ?>

                <?php foreach ($infos as $info): ?>

                    <div class="review-card">

                        <div class="review-header">

                            <strong>
                                <?= htmlspecialchars($info["name"]) ?>
                            </strong>

                            <span class="review-rating">
                                <?= str_repeat("★", (int)$info["rating"]) ?>
                            </span>

                        </div>

                        <small class="review-trip">

                            <?= htmlspecialchars($info["depart_city"]) ?>

                            →

                            <?= htmlspecialchars($info["arrival_city"]) ?>

                        </small>

                        <p class="review-comment">
                            <?= htmlspecialchars($info["avis"]) ?>
                        </p>

                        <small class="review-date">
                            <?= htmlspecialchars($info["date"]) ?>
                        </small>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

   

</main>


<footer class="footer">
    <small>© 2026 CovoitGo</small>
</footer>

</body>
</html>