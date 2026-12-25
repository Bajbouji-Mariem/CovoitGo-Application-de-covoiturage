
<?php

require_once "../backend/config.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$message = "";
 $messageType= '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $type = $_POST["type"] ?? "";

    // Validation des données
    
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($type)) {

        $message = "Veuillez remplir tous les champs";
         $messageType= 'Error';
        
    }
    elseif (strlen($name) < 2) {

        $message = "Le nom doit contenir au moins 2 caracteres";
         $messageType= 'Error';

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Adresse email invalide";
         $messageType= 'Error';

    }
    elseif (!preg_match("/^0[5-7][0-9]{8}$/", $phone)) {

        $message = "Numero de telephone invalide";
         $messageType= 'Error';

    }
    elseif (strlen($password) < 8) {

        $message = "Le mot de passe doit contenir au moins 8 caracteres";
         $messageType= 'Error';

    }
    elseif (!in_array($type, ["conducteur", "passager"], true)) {

        $message = "Type de compte invalide";
         $messageType= 'Error';

    }
    else {

        try {

            // Vérifier si email ou téléphone existe déjà

            $sql = "SELECT id_user, email, phone
                    FROM users
                    WHERE email = ? OR phone = ?";

            $stmt = $connection->prepare($sql);

            $stmt->bind_param("ss", $email, $phone);

            $stmt->execute();

            $result = $stmt->get_result();

            $existingUser = $result->fetch_assoc();

            $stmt->close();

            if ($existingUser !== null) {

                if ($existingUser["email"] === $email) {

                    $message = "Cet email existe deja";
                    $messageType= 'Error';
                      
                }
                elseif ($existingUser["phone"] === $phone) {

                    $message = "Ce numéro de telephone existe deja";
                      $messageType= 'Error';
                    
                }

            }
            else {

                // Hasher le mot de passe

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insérer le nouvel utilisateur

                $sql = "INSERT INTO users (name, email, phone, password, type)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $connection->prepare($sql);

                $stmt->bind_param(
                    "sssss",
                    $name,
                    $email,
                    $phone,
                    $hashedPassword,
                    $type
                );

                $stmt->execute();

                $stmt->close();

                $message = "Compte cree avec succes !";
               $messageType= 'success';
                
            }

        }
        catch (mysqli_sql_exception $e) {

            error_log($e->getMessage());

            echo "<script> console.log('Une erreur est survenue lors de l'inscription')</script>";

        }

    }

}

?>

<!doctype html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscription — CovoitGo</title>

    <link rel="stylesheet" href="style.css">

</head>

<body class="auth-body">

    <a class="logo auth-logo" href="index.php">
        <span class="logo-mark">C</span>
        Covoit<span>Go</span>
    </a>

    <main class="auth-card">

        <a class="back-link" href="index.php">← Accueil</a>

        <span class="eyebrow">REJOIGNEZ LA COMMUNAUTÉ</span>

        <h1>Créer un compte</h1>

        <p class="muted">
            Quelques informations et vous êtes prêt à partir.
        </p>

        <form method="POST" action="" novalidate>

            <label>
                <span>Nom complet</span>

                <input
                    type="text"
                    name="name"
                    placeholder="Votre nom"
                    autocomplete="name"
                    value="<?= htmlspecialchars($name ?? '') ?>"
                >
            </label>

            <label>
                <span>Adresse e-mail</span>

                <input
                    type="email"
                    name="email"
                    placeholder="exemple@email.com"
                    autocomplete="email"
                    value="<?= htmlspecialchars($email ?? '') ?>"
                >
            </label>

            <label>
                <span>Téléphone</span>

                <input
                    type="tel"
                    name="phone"
                    placeholder="06XXXXXXXX"
                    autocomplete="tel"
                    value="<?= htmlspecialchars($phone ?? '') ?>"
                >
            </label>

            <label>
                <span>Mot de passe</span>

                <input
                    type="password"
                    name="password"
                    placeholder="Choisissez un mot de passe"
                    autocomplete="new-password"
                >
            </label>

            <label>
                <span>Type de compte</span>

                <select name="type">

                    <option value="">Choisir votre type</option>

                    <option value="conducteur"
                        <?= (($type ?? '') === 'conducteur') ? 'selected' : '' ?>>
                        Conducteur
                    </option>

                    <option value="passager"
                        <?= (($type ?? '') === 'passager') ? 'selected' : '' ?>>
                        Passager
                    </option>

                </select>
            </label>
             <small class="<?= $messageType ?>" style="text-align: center;"> <?php if ($message !== ""): ?>
           <?= json_encode($message) ?>;
                  <?php endif; ?></small>
            <button class="btn btn-primary btn-full" type="submit">
                Créer mon compte
            </button>

        </form>

        <p class="auth-switch">
            Vous avez déjà un compte ?
            <a href="login.php">Se connecter</a>
        </p>

    </main>

   

</body>
</html>
