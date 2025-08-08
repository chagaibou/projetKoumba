<?php
// logout.php
session_start();            // 1️⃣ Démarre la session
session_unset();            // 2️⃣ Vide toutes les variables de session
session_destroy();          // 3️⃣ Détruit la session côté serveur
header("Location: ../index.html");  // 4️⃣ Redirige vers la page de login
exit;
?>