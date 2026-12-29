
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

// TRAITEMENT DES FORMULAIRES

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ANNULATION PAR LE PASSAGER
    if ($type === "passager" && isset($_POST["annuler"])) {

        $id = (int) $_SESSION["user_id"];
        $idRES = (int) ($_POST["id_reservation"] ?? 0);

        $transactionStarted = false;

        try {

            $connection->begin_transaction();
            $transactionStarted = true;

            // Récupérer les informations de la réservation
            $sql = "SELECT id_trip, nombre_seats
                    FROM Reservations
                    WHERE id_reservation = ?
                    AND id_passager = ?
                    AND status IN ('en_attente', 'confirmée')
                    FOR UPDATE";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param("ii", $idRES, $id);
            $stmt->execute();

            $reservation = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$reservation) {
                throw new Exception("Réservation introuvable.");
            }

            $idTrip = (int) $reservation["id_trip"];
            $seats = (int) $reservation["nombre_seats"];

            // Annuler la réservation
            $status = "annulée";

            $sql = "UPDATE Reservations
                    SET status = ?
                    WHERE id_reservation = ?
                    AND id_passager = ?
                    AND status IN ('en_attente', 'confirmée')";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param("sii", $status, $idRES, $id);
            $stmt->execute();

            if ($stmt->affected_rows !== 1) {
                throw new Exception("Impossible d'annuler cette réservation.");
            }

            $stmt->close();

            // Récupérer les places disponibles
            $sql = "UPDATE trips
                    SET dispo_seats = dispo_seats + ?
                    WHERE id_trip = ?";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param("ii", $seats, $idTrip);
            $stmt->execute();
            $stmt->close();

            $connection->commit();
            $transactionStarted = false;

            header("Location: reservations.php");
            exit;

        } catch (Throwable $e) {

            if ($transactionStarted) {
                $connection->rollback();
            }

            error_log($e->getMessage());
            $errorMessage = "Impossible d'annuler cette réservation.";
        }
    }

    // CONFIRMER OU REFUSER PAR LE CONDUCTEUR
    elseif ($type === "conducteur" && isset($_POST["action"])) {

        $id = (int) $_SESSION["user_id"];
        $idRES = (int) ($_POST["id_reservation"] ?? 0);
        $action = $_POST["action"];

        if ($action === "confirmer") {
            $status = "confirmée";
        } elseif ($action === "refuser") {
            $status = "refusée";
        } else {
            $status = "";
        }

        if ($idRES <= 0 || $status === "") {

            $errorMessage = "Action invalide.";

        } else {

            $transactionStarted = false;

            try {

                $connection->begin_transaction();
                $transactionStarted = true;

                // Vérifier que la réservation appartient au conducteur
                // et qu'elle est encore en attente
                $sql = "SELECT r.id_trip, r.nombre_seats
                        FROM Reservations r
                        INNER JOIN trips t
                        ON t.id_trip = r.id_trip
                        WHERE r.id_reservation = ?
                        AND t.id_conducteur = ?
                        AND r.status = 'en_attente'
                        FOR UPDATE";

                $stmt = $connection->prepare($sql);
                $stmt->bind_param("ii", $idRES, $id);
                $stmt->execute();

                $reservation = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if (!$reservation) {
                    throw new Exception("Réservation introuvable ou déjà traitée.");
                }

                // Modifier le statut
                $sql = "UPDATE Reservations
                        SET status = ?
                        WHERE id_reservation = ?
                        AND status = 'en_attente'";

                $stmt = $connection->prepare($sql);
                $stmt->bind_param("si", $status, $idRES);
                $stmt->execute();

                if ($stmt->affected_rows !== 1) {
                    throw new Exception("Impossible de modifier le statut.");
                }

                $stmt->close();

                // Si le conducteur refuse, récupérer les places
                if ($action === "refuser") {

                    $idTrip = (int) $reservation["id_trip"];
                    $seats = (int) $reservation["nombre_seats"];

                    $sql = "UPDATE trips
                            SET dispo_seats = dispo_seats + ?
                            WHERE id_trip = ?";

                    $stmt = $connection->prepare($sql);
                    $stmt->bind_param("ii", $seats, $idTrip);
                    $stmt->execute();
                    $stmt->close();
                }

                $connection->commit();
                $transactionStarted = false;

                header("Location: reservations.php");
                exit;

            } catch (Throwable $e) {

                if ($transactionStarted) {
                    $connection->rollback();
                }

                error_log($e->getMessage());
                $errorMessage = "Impossible de traiter cette réservation.";
            }
        }
    }
}


// RÉCUPÉRATION DES RÉSERVATIONS

try {

    if ($type === "conducteur") {

        $sql = "SELECT
                    r.id_reservation,
                    r.id_trip,
                    r.nombre_seats,
                    r.status,
                    t.depart_city,
                    t.arrival_city,
                    t.date,
                    t.price,
                    u.email
                FROM Reservations r
                INNER JOIN trips t
                ON t.id_trip = r.id_trip
                INNER JOIN users u
                ON u.id_user = r.id_passager
                WHERE t.id_conducteur = ?
                AND r.status != 'annulée'";

    } else {

        $sql = "SELECT
                    r.id_reservation,
                    r.id_trip,
                    r.nombre_seats,
                    r.status,
                    t.depart_city,
                    t.arrival_city,
                    t.date,
                    t.price,
                    u.email
                FROM Reservations r
                INNER JOIN trips t
                ON t.id_trip = r.id_trip
                INNER JOIN users u
                ON u.id_user = r.id_passager
                WHERE r.id_passager = ?";
    }

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();

    $result = $stmt->get_result();
    $infos = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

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

            <?php if ($type === "conducteur"): ?>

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

                <a class="btn btn-primary"
                   style="position: absolute;top:0;right:0; width:30%"
                   href="publish-trip.php">

                    + Publier un trajet

                </a>

            <?php else: ?>

                <h1>Mes réservations</h1>

                <p>Retrouvez ici vos prochains voyages et leur statut.</p>

                <a class="btn btn-primary"
                   style="position: absolute;top:0;right:0; width:30%"
                   href="trips.php">

                    Reserver un trajet

                </a>

            <?php endif; ?>

        </div>


        <section class="content-card table-card">

            <?php if ($errorMessage !== ""): ?>

                <p class="message error">
                    <?= htmlspecialchars($errorMessage) ?>
                </p>

            <?php endif; ?>


            <?php if (empty($infos)): ?>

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

                                    <th>Statut</th>

                                    <th>Actions</th>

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

                                        <?= htmlspecialchars(
                                            $info["price"] * $info["nombre_seats"]
                                        ) ?> DH

                                    </td>


                                    <?php if ($type === "conducteur"): ?>

                                        <td>
                                            <?= htmlspecialchars($info["email"]) ?>
                                        </td>

                                    <?php endif; ?>


                                    <?php

                                    $status = $info["status"];
                                    $statusClass = "";

                                    if ($status === "confirmée") {
                                        $statusClass = "confirmed";
                                    } elseif (
                                        $status === "annulée" ||
                                        $status === "refusée"
                                    ) {
                                        $statusClass = "refused";
                                    } elseif ($status === "en_attente") {
                                        $statusClass = "pending";
                                    }

                                    ?>


                                    <td>

                                        <span class="<?= $statusClass ?>">
                                            <?= htmlspecialchars($status) ?>
                                        </span>

                                    </td>


                                    <?php if ($type === "conducteur"): ?>

                                        <td>

                                            <?php if ($info["status"] === "en_attente"): ?>

                                                <form method="POST"
                                                      action="reservations.php"
                                                      style="display: flex; justify-content: center; gap:10px;">

                                                    <input type="hidden"
                                                           name="id_reservation"
                                                           value="<?= (int) $info["id_reservation"] ?>">

                                                    <button type="submit"
                                                            class="delete-trip-btn"
                                                            style="width: 40%;"
                                                            name="action"
                                                            value="refuser">

                                                        Refuser

                                                    </button>

                                                    <button type="submit"
                                                            class="edit-trip-btn"
                                                            style="width: 40%;"
                                                            name="action"
                                                            value="confirmer">

                                                        Confirmer

                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                <span>Déjà traitée</span>

                                            <?php endif; ?>

                                        </td>

                                    <?php endif; ?>


                                    <?php if ($type === "passager"): ?>

                                        <td>

                                            <?php if (
                                                $info["status"] === "en_attente" ||
                                                $info["status"] === "confirmée"
                                            ): ?>

                                                <form method="POST"
                                                      action="reservations.php"
                                                      onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?');">

                                                    <input type="hidden"
                                                           name="id_reservation"
                                                           value="<?= (int) $info["id_reservation"] ?>">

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
