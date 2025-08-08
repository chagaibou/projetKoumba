<?php
// Affichage des erreurs pour faciliter le debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Connexion à la base
$conn = new mysqli("localhost", "root", "", "physio_db");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'register'
        && isset($_POST['prenom'], $_POST['nom'], $_POST['email'],
                 $_POST['login_register'], $_POST['password_register'], $_POST['role_register'])
    ) {
        // Récupère et nettoie les champs
        $prenom         = trim($_POST['prenom']);
        $nom            = trim($_POST['nom']);
        $email          = trim($_POST['email']);
        $login          = trim($_POST['login_register']);
        $mot_de_passe   = password_hash($_POST['password_register'], PASSWORD_DEFAULT);
        $role_nom       = trim($_POST['role_register']);

        // Récupère l'ID du rôle
        $stmt = $conn->prepare("SELECT id FROM role WHERE nom = ?");
        $stmt->bind_param("s", $role_nom);
        $stmt->execute();
        $stmt->bind_result($role_id);
        $stmt->fetch();
        $stmt->close();

        if (!$role_id) {
            $erreur = "Rôle invalide.";
        } else {
            // Insère l'utilisateur
            $stmt = $conn->prepare("
                INSERT INTO utilisateurs
                  (prenom, nom, email, login, mot_de_passe, role_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "sssssi",
                $prenom, $nom, $email, $login, $mot_de_passe, $role_id
            );

            if ($stmt->execute()) {
                $_SESSION['user'] = $login;
                header("Location: {$role_nom}.php");
                exit;
            } else {
                $erreur = "Erreur lors de l'inscription : " . $conn->error;
            }
            $stmt->close();
        }

    } elseif ($action === 'login'
        && isset($_POST['login'], $_POST['password'], $_POST['role'])
    ) {
        $login    = trim($_POST['login']);
        $password = $_POST['password'];
        $role_nom = trim($_POST['role']);

        // Récupère le hash du mot de passe
        $stmt = $conn->prepare("
            SELECT u.mot_de_passe
            FROM utilisateurs u
            JOIN role r ON u.role_id = r.id
            WHERE u.login = ? AND r.nom = ?
        ");
        $stmt->bind_param("ss", $login, $role_nom);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hash);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                $_SESSION['user'] = $login;
                header("Location: {$role_nom}.php");
                exit;
            } else {
                $erreur = "Mot de passe incorrect.";
            }
        } else {
            $erreur = "Utilisateur non trouvé.";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Connexion / Inscription</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- CSS -->
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/connexion.css">
</head>
<body>
  <div class="form-wrapper">
    <div class="login-box">
      <h2 id="form-title">Connexion</h2>

      <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <form method="POST" id="form">
        <!-- LOGIN -->
        <div id="login-fields">
          <input type="hidden" name="action" value="login">
          <label for="role-login">Rôle :</label>
          <select name="role" id="role-login" required>
            <option value="medecin">Medecin</option>
            <option value="comptable">Comptable</option>
            <option value="patient">Patient</option>
          </select>
          <input type="text" name="login" placeholder="Nom d'utilisateur" required>
          <input type="password" name="password" placeholder="Mot de passe" required>
          <button type="submit" class="btn">Se connecter</button>
        </div>

        <!-- REGISTER -->
        <div id="register-fields" style="display: none;">
          <input type="hidden" name="action" value="register">
          <input type="text" name="prenom" placeholder="Prénom" required>
          <input type="text" name="nom" placeholder="Nom" required>
          <input type="email" name="email" placeholder="Adresse e-mail" required>
          <input type="text" name="login_register" placeholder="Nom d'utilisateur" required>
          <input type="password" name="password_register" placeholder="Mot de passe" required>
          <label for="role-register">Rôle :</label>
          <select name="role_register" id="role-register" required>
            <option value="medecin">Medecin</option>
            <option value="comptable">Comptable</option>
            <option value="patient">Patient</option>
          </select>
          <button type="submit" class="btn">S'inscrire</button>
        </div>
      </form>

      <p id="toggle-text">
        Pas encore de compte ? <a href="#" id="toggle-form">S'inscrire</a>
      </p>
    </div>
  </div>

  <!-- JS pour basculer login / register -->
  <script>
    document.addEventListener("click", function(e) {
      if (e.target && e.target.id === "toggle-form") {
        e.preventDefault();
        const loginFields    = document.getElementById("login-fields");
        const registerFields = document.getElementById("register-fields");
        const formTitle      = document.getElementById("form-title");
        const toggleText     = document.getElementById("toggle-text");

        const showingRegister = registerFields.style.display === "block";
        // Inverse l'affichage
        loginFields.style.display    = showingRegister ? "block" : "none";
        registerFields.style.display = showingRegister ? "none"  : "block";

        if (showingRegister) {
          formTitle.textContent = "Connexion";
          toggleText.innerHTML  = 'Pas encore de compte ? <a href="#" id="toggle-form">S\'inscrire</a>';
        } else {
          formTitle.textContent = "Inscription";
          toggleText.innerHTML  = 'Déjà un compte ? <a href="#" id="toggle-form">Se connecter</a>';
        }
      }
    });
  </script>

  <!-- Styles minimaux (ou gardez votre connexion.css) -->
  <style>
    .form-wrapper {
      display: flex; justify-content: center; align-items: center;
      min-height: 100vh; background: #f5f8fa;
    }
    .login-box {
      background: #fff; padding: 30px; border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1); width: 350px;
    }
    input, select, .btn {
      width: 100%; padding: 10px; margin: 10px 0;
      border-radius: 4px; border: 1px solid #ccc;
    }
    .btn {
      background: #3498db; color: white; border: none;
      cursor: pointer;
    }
    .btn:hover { background: #2980b9; }
    .erreur { color: red; text-align: center; }
    #toggle-text { text-align: center; margin-top: 15px; }
    #toggle-text a { color: #3498db; text-decoration: none; }
    #toggle-text a:hover { text-decoration: underline; }
  </style>
</body>
</html>
