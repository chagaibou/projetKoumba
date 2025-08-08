<?php
session_start();
require_once 'db.php';

// Vérification : seul un médecin connecté peut accéder à cette page
if (!isset($_SESSION['user_id']) || $_SESSION['role_nom'] !== 'medecin') {
    header("Location: connexion/login.php");
    exit;
}

$medecin_id = $_SESSION['user_id'];
$msg = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id   = $_POST['patient_id'] ?? null;
    $date_seance  = $_POST['date_seance'] ?? '';
    $commentaires = trim($_POST['commentaires'] ?? '');

    if ($patient_id && $date_seance) {
        $stmt = $pdo->prepare("
            INSERT INTO seances (patient_id, medecin_id, date_seance, statut, commentaires)
            VALUES (?, ?, ?, 'prévue', ?)
        ");
        $stmt->execute([$patient_id, $medecin_id, $date_seance, $commentaires]);

        $msg = "✅ Séance ajoutée avec succès.";
    } else {
        $msg = "⚠️ Veuillez remplir tous les champs.";
    }
}

// Charger uniquement les utilisateurs ayant le rôle "patient"
$patients = $pdo->query("
    SELECT id, nom, prenom 
    FROM utilisateurs 
    WHERE role = 'patient' 
    ORDER BY nom ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une séance</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 2rem;
      background: #f4f4f4;
    }
    form {
      background: white;
      padding: 20px;
      max-width: 500px;
      margin: 0 auto;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: #28a745;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background: #218838;
    }
    .msg {
      text-align: center;
      margin-bottom: 1rem;
      color: #155724;
      font-weight: bold;
    }
  </style>
</head>
<body>

<?php if ($msg): ?>
  <p class="msg"><?= htmlspecialchars($msg) ?></p>
<?php endif; ?>

<form method="POST" action="">
  <h2>Ajouter une séance</h2>

  <label for="patient_id">Patient :</label>
  <select name="patient_id" id="patient_id" required>
    <option value="">-- Sélectionner un patient --</option>
    <?php foreach ($patients as $p): ?>
      <option value="<?= $p['id'] ?>">
        <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="date_seance">Date et heure de la séance :</label>
  <input type="datetime-local" name="date_seance" id="date_seance" required>

  <label for="commentaires">Commentaires :</label>
  <textarea name="commentaires" id="commentaires" rows="4"></textarea>

  <button type="submit">Créer la séance</button>
</form>

</body>
</html>
