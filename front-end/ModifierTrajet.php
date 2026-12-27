
<?php
session_start();
require_once "../backend/config.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION["user_id"]) || $_SESSION["type"] !== "conducteur") {
    header("Location: login.php");
    exit;
}

$id_conducteur = (int) $_SESSION["user_id"];
$id_trip = (int) ($_POST["id_trip"] ?? '');
$message = "";

if ($id_trip <= 0) {
    header("Location: MesTrajets.php");
    exit;
}

// Modification
if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"]==="modifier") {

    $depart = trim($_POST["depart_city"] ?? "");
    $arrival = trim($_POST["arrival_city"] ?? "");
    $date = $_POST["date"] ?? "";
    $hour = $_POST["hour"] ?? "";
    $price = (float) ($_POST["price"] ?? -1);
    $seats = (int) ($_POST["dispo_seats"] ?? -1);

    try {

        if (
            $depart === "" || $arrival === "" ||
            $date === "" || $hour === "" ||
            $price < 0 || $seats < 0
        ) {
            throw new Exception("Veuillez vérifier les informations.");
        }

        $sql = "UPDATE trips
                SET depart_city = ?,
                    arrival_city = ?,
                    `date` = ?,
                    hour = ?,
                    price = ?,
                    dispo_seats = ?
                WHERE id_trip = ?
                AND id_conducteur = ?
                AND status_trip = 'planifié'";

        $stmt = $connection->prepare($sql);
        $stmt->bind_param(
            "ssssdiii",
            $depart,
            $arrival,
            $date,
            $hour,
            $price,
            $seats,
            $id_trip,
            $id_conducteur
        );

        $stmt->execute();
        $stmt->close();

        header("Location: MesTrajets.php");
        exit;

    } catch (Throwable $e) {
        error_log($e->getMessage());
        $message = "Une erreur est survenue lors de la modification.";
    }
}

// Récupérer les informations du trajet
$sql = "SELECT * FROM trips
        WHERE id_trip = ?
        AND id_conducteur = ?
        AND status_trip = 'planifié'";

$stmt = $connection->prepare($sql);
$stmt->bind_param("ii", $id_trip, $id_conducteur);
$stmt->execute();

$trip = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$trip) {
    header("Location: MesTrajets.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un trajet - CovoitGo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f7faf9;
            color: #1b3038;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */

        .site-header {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8efec;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #19313b;
            font-size: 22px;
            font-weight: bold;
        }

        .logo-mark {
            background: #187f70;
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav a {
            text-decoration: none;
            color: #647a7d;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav a:hover,
        .nav a.active {
            color: #187f70;
        }

        .logout {
            background: #eaf5f2;
            color: #187f70;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
        }

        /* MAIN */

        main {
            width: min(1000px, 90%);
            margin: 55px auto;
            flex: 1;
        }

        .intro {
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #187f70;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .intro h1 {
            font-size: 34px;
            margin: 12px 0;
            color: #1b3038;
        }

        .intro p {
            color: #829194;
            font-size: 15px;
            line-height: 1.6;
        }

        /* FORMULAIRE */

        .form-card {
            background: white;
            border: 1px solid #e5eeeb;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(30, 70, 60, .04);
        }

        .form-title {
            margin-bottom: 28px;
        }

        .form-title h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .form-title p {
            font-size: 13px;
            color: #8a9b9c;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 23px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: bold;
            color: #344d52;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 1px solid #e2eae7;
            border-radius: 10px;
            outline: none;
            background: #fcfefd;
            color: #263d40;
            font-size: 14px;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #187f70;
            box-shadow: 0 0 0 3px rgba(24, 127, 112, .10);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 13px;
            margin-top: 32px;
            padding-top: 25px;
            border-top: 1px solid #edf1ef;
        }

        .btn {
            padding: 14px 22px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-back {
            background: #edf4f1;
            color: #526b68;
        }

        .btn-back:hover {
            background: #e1ece7;
        }

        .btn-save {
            background: #187f70;
            color: white;
        }

        .btn-save:hover {
            background: #126b5e;
            transform: translateY(-2px);
        }

        .error-message {
            background: #fff0ed;
            color: #bd4938;
            border: 1px solid #f7d6d0;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* FOOTER */

        .footer {
            background: #183b3a;
            color: #d3e5df;
            text-align: center;
            padding: 25px;
            font-size: 13px;
        }

        @media(max-width: 850px) {
            .site-header {
                flex-wrap: wrap;
                gap: 20px;
            }

            .nav {
                order: 3;
                width: 100%;
                flex-wrap: wrap;
                gap: 15px;
            }
        }

        @media(max-width: 600px) {
            main {
                margin: 35px auto;
            }

            .intro h1 {
                font-size: 27px;
            }

            .form-card {
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="site-header">

        <a href="index.php" class="logo">
            <span class="logo-mark">C</span>
            CovoitGo
        </a>

        <nav class="nav">
            <a href="index.php">Accueil</a>
            <a href="trips.php">Trajets</a>
            <a href="reservations.php">Mes réservations</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="MesTrajets.php" class="active">Mes Trajets</a>
        </nav>

        <a href="logout.php" class="logout">Déconnexion</a>

    </header>


    <!-- CONTENU PRINCIPAL -->
    <main>

        <div class="intro">
            <span class="eyebrow">VOTRE ESPACE CONDUCTEUR</span>

            <h1>Modifier votre trajet</h1>

            <p>
                Mettez à jour les informations de votre voyage
                et partagez votre prochain déplacement.
            </p>
        </div>


        <?php if ($message !== ""): ?>
            <div class="error-message">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>


        <section class="form-card">

            <div class="form-title">
                <h2>Informations du trajet</h2>
                <p>Modifiez les informations ci-dessous.</p>
            </div>


            <form method="POST"
                  action="ModifierTrajet.php?id_trip=<?= $id_trip ?>">
                    <input type="hidden" name="action" value="modifier">
                <input type="hidden"
                       name="id_trip"
                       value="<?= (int)$trip["id_trip"] ?>">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="depart_city">Ville de départ</label>
                        <input type="text"
                               id="depart_city"
                               name="depart_city"
                               value="<?= htmlspecialchars($trip["depart_city"], ENT_QUOTES) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="arrival_city">Ville d'arrivée</label>
                        <input type="text"
                               id="arrival_city"
                               name="arrival_city"
                               value="<?= htmlspecialchars($trip["arrival_city"], ENT_QUOTES) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="date">Date du trajet</label>
                        <input type="date"
                               id="date"
                               name="date"
                               value="<?= htmlspecialchars($trip["date"], ENT_QUOTES) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="hour">Heure de départ</label>
                        <input type="time"
                               id="hour"
                               name="hour"
                               value="<?= htmlspecialchars(substr($trip["hour"], 0, 5), ENT_QUOTES) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="price">Prix par place (DH)</label>
                        <input type="number"
                               id="price"
                               name="price"
                               min="0"
                               step="0.01"
                               value="<?= htmlspecialchars((string)$trip["price"], ENT_QUOTES) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="dispo_seats">Places disponibles</label>
                        <input type="number"
                               id="dispo_seats"
                               name="dispo_seats"
                               min="0"
                               step="1"
                               value="<?= (int)$trip["dispo_seats"] ?>"
                               required>
                    </div>

                </div>


                <div class="form-actions">

                    <a href="MesTrajets.php" class="btn btn-back">
                        Retour
                    </a>

                    <button type="submit" class="btn btn-save">
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        <small>© 2026 CovoitGo. Tous droits réservés.</small>
    </footer>

</body>
</html>
