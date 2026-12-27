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

      if ($type !== "conducteur" ) {
          header("Location: index.php");
          exit;
      }


    

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $depart = trim($_POST["depart_city"] ?? "");
    $arrival = trim($_POST["arrival_city"] ?? "");
    $date = $_POST["date_trip"] ?? "";
    $hour = $_POST["heure_depart"] ?? "";
    $price = $_POST["price"] ?? "";
    $places = $_POST["dispo_seats"] ?? "";
    $id_conducteur =$_SESSION["user_id"];
    // Ville de départ
    if (empty($depart)) {
        $errors["depart_city"] = "Veuillez saisir la ville de départ.";
    }

    // Ville d'arrivée
    if (empty($arrival)) {
        $errors["arrival_city"] = "Veuillez saisir la ville d'arrivée.";
    }

    // Date
    if (empty($date)) {
        $errors["date_trip"] = "Veuillez choisir une date.";
    } elseif ($date < date("Y-m-d")) {
        $errors["date_trip"] = "La date doit être aujourd'hui ou dans le futur.";
    }

    // Heure
    if (empty($hour)) {
        $errors["heure_depart"] = "Veuillez choisir une heure.";
    }

    // Prix
    if ($price === "" || !is_numeric($price) || $price <= 0) {
        $errors["price"] = "Veuillez saisir un prix supérieur à 0.";
    }

    // Places
    if ($places === "" || !ctype_digit($places) || (int)$places <= 0) {
        $errors["dispo_seats"] = "Veuillez saisir un nombre de places valide.";
    }

    // Si aucune erreur
    if (empty($errors)) {

        try {

            $status = "planifié";

            $sql = "INSERT INTO trips
                      (id_conducteur, depart_city, arrival_city,
                     date, hour, price,
                     dispo_seats, status_trip)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $connection->prepare($sql);

            $stmt->bind_param(
                "issssdis",
                $id_conducteur,
                $depart,
                $arrival,
                $date,
                $hour,
                $price,
                $places,
                $status
            );

            $stmt->execute();
            $stmt->close();
            $message = "Trajet Bien publier";
        } catch (mysqli_sql_exception $e) {

            error_log($e->getMessage());

            $message = "Une erreur est survenue lors de la publication.";
        }

    }
}

    
      
?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Publier un trajet — CovoitGo</title>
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
        <a href="MesTrajets.php">Mes Trajets</a>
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
      <div class="page-intro">
        <span class="eyebrow">CONDUCTEUR</span>
        <h1>Publier un trajet</h1>
        <p>Partagez votre trajet et proposez vos places disponibles.</p>
      </div>
      <section class="content-card">
    <form class="form-grid" method="POST" novalidate>

    <div class="form-field">
        <label>
            <span>Ville de départ</span>
            <input type="text"
                   name="depart_city"
                   value="<?= htmlspecialchars($_POST["depart_city"] ?? "") ?>"
                   placeholder="Ex. Rabat">
        </label>

        <?php if (isset($errors["depart_city"])): ?>
            <small class="field-error">
                <?= $errors["depart_city"] ?>
            </small>
        <?php endif; ?>
    </div>


    <div class="form-field">
        <label>
            <span>Ville d'arrivée</span>
            <input type="text"
                   name="arrival_city"
                   value="<?= htmlspecialchars($_POST["arrival_city"] ?? "") ?>"
                   placeholder="Ex. Casablanca">
        </label>

        <?php if (isset($errors["arrival_city"])): ?>
            <small class="field-error">
                <?= $errors["arrival_city"] ?>
            </small>
        <?php endif; ?>
    </div>


    <div class="form-field">
        <label>
            <span>Date du trajet</span>
            <input type="date"
                   name="date_trip"
                   value="<?= htmlspecialchars($_POST["date_trip"] ?? "") ?>">
        </label>

        <?php if (isset($errors["date_trip"])): ?>
            <small class="field-error">
                <?= $errors["date_trip"] ?>
            </small>
        <?php endif; ?>
    </div>


    <div class="form-field">
        <label>
            <span>Heure de départ</span>
            <input type="time"
                   name="heure_depart"
                   value="<?= htmlspecialchars($_POST["heure_depart"] ?? "") ?>">
        </label>

        <?php if (isset($errors["heure_depart"])): ?>
            <small class="field-error">
                <?= $errors["heure_depart"] ?>
            </small>
        <?php endif; ?>
    </div>


    <div class="form-field">
        <label>
            <span>Prix par place (DH)</span>
            <input type="number"
                   name="price"
                   value="<?= htmlspecialchars($_POST["price"] ?? "") ?>"
                   placeholder="60">
        </label>

        <?php if (isset($errors["price"])): ?>
            <small class="field-error">
                <?= $errors["price"] ?>
            </small>
        <?php endif; ?>
    </div>


    <div class="form-field">
        <label>
            <span>Nombre de places</span>
            <input type="number"
                   name="dispo_seats"
                   value="<?= htmlspecialchars($_POST["dispo_seats"] ?? "") ?>"
                   placeholder="3">
        </label>

        <?php if (isset($errors["dispo_seats"])): ?>
            <small class="field-error">
                <?= $errors["dispo_seats"] ?>
            </small>
        <?php endif; ?>
    </div>


  
    
        <?php if(isset($message)) : ?>
          <p  class="success full-field" style="text-align: center;"><?= htmlspecialchars($message); ?></p>
          <?php endif; ?>
   
    <button class="btn btn-primary full-field" type="submit">
        Publier le trajet
    </button>

</form>
      </section>
    </main>
    <footer class="footer"><small>© 2026 CovoitGo</small></footer>
  </body>
</html>
