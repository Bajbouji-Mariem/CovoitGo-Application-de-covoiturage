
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

$infos = [];
$errorMessage = "";

try {

    if($type === "conducteur") {

        // Réservations des trajets publiés par le conducteur

        $sql = "SELECT *  FROM Reservations r INNER JOIN trips t  ON t.id_trip = r.id_trip  INNER JOIN users u  ON u.id_user = r.id_passager   WHERE t.id_conducteur =?";

    } else {

        // Réservations faites par le passager

        $sql = "SELECT *   FROM Reservations r INNER JOIN trips t  ON t.id_trip = r.id_trip inner join users u on u.id_user=r.id_passager  WHERE r.id_passager = ?";
    }

    $stmt = $connection->prepare($sql);

    $stmt->bind_param("i", $_SESSION["user_id"]);

    $stmt->execute();

    $result = $stmt->get_result();

    $infos = $result->fetch_all(MYSQLI_ASSOC);
  
    $stmt->close();
    
    if($_SERVER["REQUEST_METHOD"] === "POST") {
    $connection -> begin_transaction(); 
    $id= $_SESSION["user_id"];
    $idRES=$_POST["id_reservation"];
    $idTrip=$_POST["id_trip"];
    $seats = $_POST["nombre_seats"];
   
     try{
         $status="annulée";
        //modifier les status de réservations 
        $sql = "update Reservations set status=?  where  id_reservation = ? AND id_passager = ?";
        $stmt=$connection->prepare($sql);
        $smt = $stmt->bind_param("sii",$status,$idRES,$id);
        $stmt->execute();
        $stmt->close();
        //update the nombre des places dispo dans le trajets 
        $sql = "update trips set dispo_seats=dispo_seats+?  where id_trip=?";
        $stmt=$connection->prepare($sql);
        $smt = $stmt->bind_param("ii", $seats,$idTrip);
        $stmt->execute();
        $stmt->close();

        $connection->commit();  
       header("Location:reservations.php");
       exit;
     }  
     catch(Exception $e) {
        echo "<script> console.log('Erreur:',".json_encode($e->getMessage()).")</script>";
        $connection->rollback();
     
     }
  }
} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    $errorMessage = "Une erreur est survenue.";

}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes réservations — CovoitGo</title>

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
            <a class="active" href="reservations.php">Mes réservations</a>
            <?php if($type === "conducteur") : ?>
             <a href="dashboard.php">Dashboard</a>
             <a href="MesTrajets.php">Mes Trajets</a>
             <?php endif; ?>
        </nav>

        <div class="header-actions">
            <a class="btn btn-light red-btn" href="logout.php">
                Deconnexion
            </a>
        </div>

    </header>


    <main class="page-wrap">


        <div class="page-intro" style="position: relative;">

            <span class="eyebrow">VOTRE ESPACE</span>


            <?php if ($type === "conducteur"): ?>

                <h1>Réservations reçues</h1>

                <p>Retrouvez les passagers qui ont réservé vos trajets.</p>
                   <a class="btn btn-primary" style="position: absolute;top:0;right:0; width:30%" href="publish-trip.php"
          >+ Publier un trajet</a>

            <?php else: ?>

                <h1>Mes réservations</h1>

                <p>Retrouvez ici vos prochains voyages et leur statut.</p>
                   <a class="btn btn-primary" style="position: absolute;top:0;right:0; width:30%" href="publish-trip.php"
          >Reserver un trajet</a
        >
            <?php endif; ?>
          

        </div>


        <section class="content-card table-card">

            <?php if ($errorMessage !== ""): ?>

                <p class="message error">
                    <?= htmlspecialchars($errorMessage) ?>
                </p>

            <?php elseif (empty($infos)): ?>

                <p>Aucune réservation trouvée.</p>

            <?php else: ?>

                <div class="table-scroll">

                    <table>

                        <thead>

                            <tr>

                                <th>Trajet</th>

                                <th>Date</th>

                                <th>Places</th>

                                <th>Total</th>
                                <?php if ($type === "conducteur"): ?>

                                    <th>Passager</th>

                                <?php endif; ?>

                               

                                
                                <?php if ($type === "passager"): ?>
                                     <th>Statut</th>
                                    <th>Annulation</th>

                                <?php endif; ?>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($infos as $info): ?>

                                <tr>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($info["depart_city"]) ?>
                                            ->
                                            <?= htmlspecialchars($info["arrival_city"]) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($info["date"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($info["nombre_seats"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($info["price"]*$info["nombre_seats"]) ?> DH
                                    </td>
                                    <?php if($type==="passager") :?>

                                    <td>

                                      <?php

                                                $status = "";
                                                $statusClass = "";

                                                if ($type === "conducteur") {

                                                    $status = $info["status_trip"];

                                                    if ($status === "terminé") {
                                                        $statusClass = "refused";
                                                    }
                                                    elseif ($status === "annulé") {
                                                        $statusClass = "cancelled";
                                                    }
                                                    elseif ( $status === "en_cours") {
                                                        $statusClass = "pending";
                                                    }
                                                    else
                                                        {
                                                            $statusClass = "confirmed";
                                                        }

                                                } elseif ($type === "passager") {

                                                    $status = $info["status"];

                                                    if ($status === "confirmée") {
                                                        $statusClass = "confirmed";
                                                    }
                                                    elseif ($status === "annulée" || $status === "refusée") {
                                                        $statusClass = "refused";
                                                    }
                                                    elseif ($status === "en_attente") {
                                                        $statusClass = "pending";
                                                    }

                                                }

                                                ?>

                                                <span class="<?= $statusClass ?>">
                                                    <?= htmlspecialchars($status) ?>
                                                </span>
                                                                                        
                                      

                                    </td>

                                    <?php endif; ?>
                                    <?php if ($type === "conducteur"): ?>

                                        <td >
                                            <?= htmlspecialchars($info["email"]) ?>
                                        </td>

                                    <?php endif; ?>
                                    <?php if ($type === "passager"): ?>

                                            <td>

                                                <?php if (
                                                    $info["status"] === "en_attente" ||
                                                    $info["status"] === "confirmée"
                                                ): ?>
                                                   
                                                    <form method="POST"
                                                        onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?');">

                                                       
                                                             <input type="hidden"
                                                            name="id_reservation"
                                                            value="<?= $info["id_reservation"] ?>"> 
                                                          <input type="hidden"
                                                            name="nombre_seats"
                                                            value="<?= $info["nombre_seats"] ?>"> 
                                                             <input type="hidden"
                                                            name="id_trip"
                                                            value="<?= $info["id_trip"] ?>"> 
                                                    <button type="submit"
                                                            name="annuler"
                                                            value="1"
                                                            class="btn-cancel">

                                                        Annuler

                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                <span>______</span>

                                            <?php endif; ?>

                                        </td>
                                       <?php endif; ?>

                                </tr>

                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    </main>


    <footer class="footer">
        <small>© 2026 CovoitGo</small>
    </footer>

</body>

</html>
