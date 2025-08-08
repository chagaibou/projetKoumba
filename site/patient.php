<?php
session_start();

// Sécurité : accès réservé au patient
if (!isset($_SESSION['user_id']) || ($_SESSION['role_nom'] ?? '') !== 'patient') {
    header("Location: connexion/login.php");
    exit;
}

$patient_id = $_SESSION['user_id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=physio_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Paiements
    $stmt = $pdo->prepare("
        SELECT date_paiement, montant, remarque
        FROM paiements
        WHERE utilisateur_id = ?
        ORDER BY date_paiement DESC
    ");
    $stmt->execute([$patient_id]);
    $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Séances à venir
    $stmt = $pdo->prepare("
        SELECT date_seance, duree, status
        FROM seances
        WHERE utilisateur_id = ?
          AND date_seance >= CURDATE()
        ORDER BY date_seance
    ");
    $stmt->execute([$patient_id]);
    $seances = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Alertes
    $stmt = $pdo->prepare("
        SELECT date_alerte, message
        FROM alertes
        WHERE utilisateur_id = ?
        ORDER BY date_alerte DESC
    ");
    $stmt->execute([$patient_id]);
    $alertes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Espace patient</title>
<style>
table { border-collapse: collapse; width: 100%; margin-top: 10px; }
th, td { border: 1px solid #ccc; padding: 8px; }
.alerte { background: #f8d7da; padding: 10px; margin-bottom: 10px; }
</style>
</head>
<body>
<h1>Bienvenue dans votre espace patient</h1>

<h2>🚨 Alertes</h2>
<?php if (empty($alertes)): ?>
<p>Aucune alerte</p>
<?php else: foreach ($alertes as $a): ?>
<div class="alerte">
<strong><?= htmlspecialchars($a['date_alerte']) ?> :</strong>
<?= htmlspecialchars($a['message']) ?>
</div>
<?php endforeach; endif; ?>

<h2>💳 Paiements</h2>
<?php if (empty($paiements)): ?>
<p>Aucun paiement trouvé.</p>
<?php else: ?>
<table>
<tr><th>Date</th><th>Montant (€)</th><th>Remarque</th></tr>
<?php foreach ($paiements as $p): ?>
<tr>
<td><?= htmlspecialchars($p['date_paiement']) ?></td>
<td><?= htmlspecialchars($p['montant']) ?></td>
<td><?= htmlspecialchars($p['remarque']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<h2>📅 Séances à venir</h2>
<?php
$statusLabels = [
    0 => 'En attente',
    1 => 'Confirmée',
    2 => 'Annulée',
    3 => 'Reportée'
];
?>
<?php if (empty($seances)): ?>
<p>Aucune séance à venir.</p>
<?php else: ?>
<table>
<tr><th>Date & heure</th><th>Durée (min)</th><th>Statut</th></tr>
<?php foreach ($seances as $s): ?>
<tr>
<td><?= htmlspecialchars($s['date_seance']) ?></td>
<td><?= htmlspecialchars($s['duree']) ?></td>
<td><?= $statusLabels[$s['status']] ?? 'Inconnu' ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body>
</html>
