<?php 
// Démarrage de la session

require_once "config.php"; // Connexion à la BDD

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom   = trim($_POST['prenom']   ?? '');
    $nom      = trim($_POST['nom']      ?? '');
    $email    = trim($_POST['email']    ?? '');
    $login    = trim($_POST['login']    ?? '');
    $password = $_POST['password']      ?? '';
    $role     = trim($_POST['role']     ?? '');

    if ($prenom && $nom && $email && $login && $password && $role) {

        // Vérifier que le rôle est valide (optionnel mais conseillé)
        $roles_valides = ['patient', 'medecin', 'comptable'];
        if (!in_array($role, $roles_valides)) {
            $erreur = "Rôle invalide.";
        } else {
            // Vérifier si login ou email existe déjà
            $stmt = $mysqli->prepare("SELECT id FROM utilisateurs WHERE email = ? OR login = ?");
            $stmt->bind_param("ss", $email, $login);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $erreur = "Email ou login déjà utilisé.";
            } else {
                // Hash du mot de passe
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Insertion dans la table utilisateurs
                $stmt = $mysqli->prepare("
                  INSERT INTO utilisateurs
                    (prenom, nom, email, login, mot_de_passe, role)
                  VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("ssssss", $prenom, $nom, $email, $login, $hash, $role);

                if ($stmt->execute()) {
                    $user_id = $mysqli->insert_id;

                    // Stockage en session
                    $_SESSION['user_id']   = $user_id;
                    $_SESSION['user']      = $login;
                    $_SESSION['prenom']    = $prenom;
                    $_SESSION['nom']       = $nom;
                    $_SESSION['role_nom']  = $role;

                    // Redirection
                    header("Location: ../index.html");
                    exit;
                } else {
                    $erreur = "Erreur lors de l'inscription : " . $mysqli->error;
                }
            }
            $stmt->close();
        }

    } else {
        $erreur = "Tous les champs sont obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Inscription</title>
  <style>
    /* CSS formulaire Inscription */
    * { box-sizing: border-box; margin:0; padding:0; }
    body, html {
      height:100%; font-family:'Segoe UI', Tahoma, sans-serif;
      background:#fff; color:#333;
    }
    .form-wrapper {
      display:flex; align-items:center; justify-content:center;
      height:100%; padding:1rem;
    }
    .login-box {
      background:#fff; padding:1.5rem; border-radius:12px;
      box-shadow:0 8px 20px rgba(0,0,0,0.08);
      width:300px; max-width:90%;
    }
    .login-box h2 {
      text-align:center; margin-bottom:1rem;
      font-size:1.6rem; color:#2c3e50;
    }
    .erreur {
      background:#ffe6e6; color:#e74c3c;
      padding:0.6rem; border-radius:4px;
      margin-bottom:0.8rem; text-align:center;
      font-size:0.9rem;
    }
    .login-box input,
    .login-box select {
      width:100%; padding:0.65rem 0.9rem;
      margin-bottom:0.9rem; border:1px solid #ccc;
      border-radius:6px; font-size:0.95rem;
      transition:border-color 0.2s;
    }
    .login-box input:focus,
    .login-box select:focus {
      border-color:#28a745; outline:none;
    }
    .btn {
      display:block; width:100%; padding:0.7rem;
      margin-top:0.4rem; background:#28a745;
      color:#fff; text-align:center; font-size:0.95rem;
      border:none; border-radius:6px; cursor:pointer;
      transition:background 0.3s;
    }
    .btn:hover { background:#218838; }
    .small {
      text-align:center; margin-top:0.9rem;
      font-size:0.85rem; color:#555;
    }
    .small a {
      color:#28a745; text-decoration:none; font-weight:500;
    }
    .small a:hover { text-decoration:underline; }
  </style>
</head>
<body>
  <div class="form-wrapper">
    <form method="POST" class="login-box" novalidate>
      <h2>Inscription</h2>

      <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <input type="text"    name="prenom"   placeholder="Prénom"
             value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
      <input type="text"    name="nom"      placeholder="Nom"
             value="<?= htmlspecialchars($_POST['nom']    ?? '') ?>" required>
      <input type="email"   name="email"    placeholder="E‑mail"
             value="<?= htmlspecialchars($_POST['email']  ?? '') ?>" required>
      <input type="text"    name="login"    placeholder="Nom d'utilisateur"
             value="<?= htmlspecialchars($_POST['login']  ?? '') ?>" required>
      <input type="password"name="password" placeholder="Mot de passe" required>

      <label for="role-register">Rôle :</label>
      <select name="role" id="role-register" required>
        <option value="">Sélectionnez un rôle</option>
        <option value="medecin"
          <?= (($_POST['role']??'')==='medecin')?'selected':'' ?>>
          Médecin
        </option>
        <option value="comptable"
          <?= (($_POST['role']??'')==='comptable')?'selected':'' ?>>
          Comptable
        </option>
        <option value="patient"
          <?= (($_POST['role']??'')==='patient')?'selected':'' ?>>
          Patient
        </option>
      </select>

      <button type="submit" class="btn">S'inscrire</button>

      <p class="small">
        Déjà un compte ? <a href="login.php">Se connecter</a>
      </p>
    </form>
  </div>
</body>
</html>
