
<?php

session_start();

require_once "../backend/config.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Vérification de connexion
if (!isset($_SESSION["user_id"]) || $_SESSION["type"] !== "conducteur") {
    header("Location: login.php");
    exit;
}

$id_conducteur = $_SESSION["user_id"];

$trips = [];
$message = "";

try {

    // Récupérer les trajets du conducteur connecté
    $sql = "SELECT * FROM trips
            WHERE id_conducteur = ?
            ORDER BY date DESC, hour ASC";

    $stmt = $connection->prepare($sql);

    $stmt->bind_param("i", $id_conducteur);

    $stmt->execute();

    $result = $stmt->get_result();

    $trips = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $message = "Une erreur est survenue lors du chargement des trajets.";
}

   if($_SERVER["REQUEST_METHOD"]==="POST")
    {

     $id_conducteur = $_SESSION["user_id"];
     $id_trip = $_POST["id_trip"];
    
     $status_trip = "annulé";
     $status_reservation="annulée";

     try
     {

      $connection->begin_transaction();

            // 2. Vérifier et diminuer les places disponibles

            $sql = "update  trips  set status_trip=? where id_conducteur=? and id_trip=? ";

            $stmt = $connection->prepare($sql);

            $stmt->bind_param("sii", $status_trip, $id_conducteur, $id_trip);

            $stmt->execute();


            if ($stmt->affected_rows === 0) {
    
                throw new Exception("Trajet introuvable ou déjà annulé.");
            }

             $stmt->close();

             $sql = "update Reservations set status=? where id_trip=? AND status IN ('en_attente', 'confirmée')";

            $stmt = $connection->prepare($sql);

            $stmt->bind_param("si", $status_reservation, $id_trip);

            $stmt->execute();
            
            $stmt->close();
            
            $connection->commit();
            header("Location:MesTrajets.php");
            exit;

     }
     catch(mysqli_sql_exception $e)
     {
        $connection -> rollback();
        echo "<script>console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
     }
          
    }

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes trajets - CovoitGo</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- HEADER -->

    <header class="site-header">

        <a href="index.php" class="logo">
            <span class="logo-mark" style="color: white;"> C</span>
            CovoitGo
        </a>

        <nav class="nav">

            <a href="index.php">Accueil</a>

            <a href="trips.php">Trajets</a>

            <a href="reservations.php">Mes réservations</a>
              <a href="dashboard.php" >dashboard</a>

            <a href="MesTrajets.php" class="active">Mes Trajets</a>

        </nav>

        <div class="header-actions">

            <a href="logout.php" class="btn btn-light red-btn">
                Déconnexion
            </a>

        </div>

    </header>


    <!-- MAIN -->

    <main class="my-trips-page">

        <div class="my-trips-intro">

            <div>

                <span class="eyebrow">VOTRE ESPACE</span>

                <h1>Mes trajets</h1>

                <p>Gérez et suivez les trajets que vous avez publiés.</p>

            </div>

            <a href="publish-trip.php" class="publish-btn">
                + Publier un trajet
            </a>

        </div>


        <!-- MESSAGE -->

        <?php if (!empty($message)): ?>

            <p class="error-message">
                <?= htmlspecialchars($message) ?>
            </p>

        <?php endif; ?>


        <!-- TRIPS CARDS -->

        <section class="my-trips-grid">

            <?php if (empty($trips)): ?>

                <div class="empty-trips">

                    <h3>Aucun trajet publié</h3>

                    <p>Vous n'avez pas encore publié de trajet.</p>

                    <a href="publish-trip.php" class="publish-btn">
                        Publier mon premier trajet
                    </a>

                </div>

            <?php else: ?>


                <?php foreach ($trips as $trip): ?>

                    <?php

                    $statusClass = "";

                    if ($trip["status_trip"] === "planifié") {
                        $statusClass = "planned";

                    } elseif ($trip["status_trip"] === "en_cours") {
                        $statusClass = "ongoing";

                    } elseif ($trip["status_trip"] === "terminé") {
                        $statusClass = "completed";

                    } elseif ($trip["status_trip"] === "annulé") {
                        $statusClass = "cancelled";
                    }

                    ?>


                    <article class="my-trip-card">


                        <!-- CARD HEADER -->

                        <div class="my-trip-header">

                            <span class="my-trip-status <?= $statusClass ?>">

                                <?= htmlspecialchars($trip["status_trip"]) ?>

                            </span>

                            <div class="my-trip-price">

                                <strong>
                                    <?= number_format((float)$trip["price"], 2) ?> DH
                                </strong>

                                <span>/ place</span>

                            </div>

                        </div>


                        <!-- ROUTE -->

                        <div class="my-trip-route">


                            <div class="my-trip-city">

                                <span class="departure-dot"></span>

                                <div>

                                    <small>Départ</small>

                                    <h3>
                                        <?= htmlspecialchars($trip["depart_city"]) ?>
                                    </h3>

                                </div>

                            </div>


                            <span class="my-trip-arrow">⟶</span>


                            <div class="my-trip-city">

                                <span class="arrival-dot"></span>

                                <div>

                                    <small>Arrivée</small>

                                    <h3>
                                        <?= htmlspecialchars($trip["arrival_city"]) ?>
                                    </h3>

                                </div>

                            </div>

                        </div>


                        <!-- TRIP DETAILS -->

                        <div class="my-trip-info">

                            <div>

                                <small>Date</small>

                                <strong>
                                    <?= htmlspecialchars($trip["date"]) ?>
                                </strong>

                            </div>


                            <div>

                                <small>Heure</small>

                                <strong>
                                    <?= htmlspecialchars($trip["hour"]) ?>
                                </strong>

                            </div>


                            <div>

                                <small>Places disponibles</small>

                                <strong>
                                    <?= (int)$trip["dispo_seats"] ?>
                                </strong>

                            </div>

                        </div>


                        <!-- ACTIONS -->
                        <div style="display: flex; width: 100%;align-items:center;justify-content: center; gap: 15px;">
                             <form method="POST" style="width: 40%;"
                                  action="ModifierTrajet.php">

                                <input type="hidden"
                                       name="id_trip"
                                       value="<?=(int)$trip["id_trip"] ?>">
                                
                                <button type="submit"
                                        name="modifier"
                                        class="edit-trip-btn">
                                        Modifier
                                   

                                </button>

                            </form>


                            <form method="POST" style="width: 40%;"
                                  action="MesTrajets.php"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');">

                                <input type="hidden"
                                       name="id_trip"
                                       value="<?=(int)$trip["id_trip"] ?>">
                             
                                <button type="submit"
                                        name="supprimer"
                                        class="delete-trip-btn" <?= $trip["status_trip"] === "annulé" ? "disabled" : "" ?>>
                                        <?= $trip["status_trip"] === "annulé" ? "Déja Annulé" : " 🗑 Annullé" ?>
                                   

                                </button>

                            </form>


                        </div>
                        

                        </div>


                    </article>


                <?php endforeach; ?>


            <?php endif; ?>

        </section>
       
    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <small>© 2026 CovoitGo. Tous droits réservés.</small>

    </footer>

</body>

</html>
