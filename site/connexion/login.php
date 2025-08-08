<?php

require_once "config.php";

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login']    ?? '');
    $password = $_POST['password']      ?? '';
    $role_nom = trim($_POST['role']     ?? '');

    if ($login && $password && $role_nom) {

        // Vérification du rôle (sécurité minimale)
        $roles_valides = ['patient', 'medecin', 'comptable'];
        if (!in_array($role_nom, $roles_valides)) {
            $erreur = "Rôle invalide.";
        } else {
            // Requête sans jointure
            $stmt = $mysqli->prepare("
              SELECT id, mot_de_passe, prenom, nom
              FROM utilisateurs
              WHERE login = ? AND role = ?
            ");
            $stmt->bind_param("ss", $login, $role_nom);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($user_id, $hash, $prenom, $nom);
                $stmt->fetch();

                if (password_verify($password, $hash)) {
                    // Connexion réussie
                    $_SESSION['user_id']   = $user_id;
                    $_SESSION['user']      = $login;
                    $_SESSION['prenom']    = $prenom;
                    $_SESSION['nom']       = $nom;
                    $_SESSION['role_nom']  = $role_nom;

                    header("Location: ../index.html");
                    exit;
                } else {
                    $erreur = "Mot de passe incorrect.";
                }
            } else {
                $erreur = "Identifiants invalides ou rôle incorrect.";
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
  <title>Connexion</title>
  <style>
    /* CSS formulaire Connexion */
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
    .login-box label {
      display:block; margin-bottom:0.4rem; color:#555;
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
      <h2>Connexion</h2>

      <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <label for="role-login">Rôle :</label>
      <select name="role" id="role-login" required>
        <option value="">Sélectionnez un rôle</option>
        <option value="medecin"   <?= (($_POST['role']??'')==='medecin')   ? 'selected' : '' ?>>Médecin</option>
        <option value="comptable" <?= (($_POST['role']??'')==='comptable') ? 'selected' : '' ?>>Comptable</option>
        <option value="patient"   <?= (($_POST['role']??'')==='patient')   ? 'selected' : '' ?>>Patient</option>
      </select>

      <label for="login">Nom d'utilisateur :</label>
      <input type="text"    name="login" id="login"
             value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
             placeholder="Votre login" required>

      <label for="password">Mot de passe :</label>
      <input type="password" name="password" id="password"
             placeholder="Votre mot de passe" required>

      <button type="submit" class="btn">Se connecter</button>

      <p class="small">
        Pas encore de compte ? <a href="register.php">S'inscrire</a>
      </p>
    </form>
  </div>
</body>
</html>
