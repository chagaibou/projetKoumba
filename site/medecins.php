<?php
session_start(); 
require_once 'db.php'; // Connexion à la BDD

// Vérification que l'utilisateur est connecté et est un médecin
if (!isset($_SESSION['user_id']) || $_SESSION['role_nom'] !== 'medecin') {
    header("Location: connexion/login.php");
    exit;
}

// Fonction pour envoyer mail notification
function notifierPatient($email, $message) {
    $subject = "Notification séance médecin";
    $headers = "From: no-reply@tondomaine.com\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    return mail($email, $subject, $message, $headers);
}

// Gérer actions POST (annuler, confirmer, reporter)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['seance_id'])) {
    $action = $_POST['action'];
    $seance_id = (int)$_POST['seance_id'];

    // Récupérer séance + patient email
    $stmt = $pdo->prepare("SELECT s.*, p.email, p.nom, p.prenom, p.id AS patient_id 
                           FROM seances s 
                           JOIN patients p ON s.patient_id = p.id 
                           WHERE s.id = ?");
    $stmt->execute([$seance_id]);
    $seance = $stmt->fetch();

    if ($seance) {
        $newStatut = null;
        $mailMsg   = null;

        switch ($action) {
         case 'confirmer':
        $newStatut = 'terminée';
        $mailMsg = sprintf(
            "Bonjour %s %s, votre séance prévue le %s a été confirmée.",
            htmlspecialchars($seance['prenom']),
            htmlspecialchars($seance['nom']),
            date('d/m/Y H:i', strtotime($seance['date_seance']))
        );
        $sessionMsg = "✅ La séance a été confirmée avec succès.";
        break;

    case 'annuler':
        $newStatut = 'annulée';
        $mailMsg = sprintf(
            "Bonjour %s %s, votre séance prévue le %s a été annulée.",
            htmlspecialchars($seance['prenom']),
            htmlspecialchars($seance['nom']),
            date('d/m/Y H:i', strtotime($seance['date_seance']))
        );
        $sessionMsg = "❌ La séance a été annulée.";
        break;

    case 'reporter':
        $newStatut = 'reportée';
        $mailMsg = sprintf(
            "Bonjour %s %s, votre séance prévue le %s a été reportée.",
            htmlspecialchars($seance['prenom']),
            htmlspecialchars($seance['nom']),
            date('d/m/Y H:i', strtotime($seance['date_seance']))
        );
        $sessionMsg = "⏳ La séance a été reportée.";
        break;

    default:
        $sessionMsg = "⚠️ Action non reconnue.";
        break;
}


        if ($newStatut) {
            // Mettre à jour statut de la séance
               $upd = $pdo->prepare("UPDATE seances SET statut = ? WHERE id = ?");
                $upd->execute([$newStatut, $seance_id]);

            $alert = $pdo->prepare("
             INSERT INTO alertes (patient_id, seance_id, message, date_alerte)
            VALUES (?, ?, ?, NOW())
                ");
            $alert->execute([$seance['patient_id'], $seance_id, $mailMsg]);

            $_SESSION['msg'] = $sessionMsg;
            // Envoyer notification par email
           
        }
    } else {
        $_SESSION['msg'] = "Séance introuvable.";
    }

    header("Location: medecins.php");
    exit();
}

// Charger toutes les séances avec infos patient
$stmt = $pdo->query("SELECT s.id, s.date_seance AS date, s.statut, p.id AS patient_id, p.nom, p.prenom 
                     FROM seances s 
                     JOIN patients p ON s.patient_id = p.id 
                     ORDER BY s.date_seance ASC");
$seances = $stmt->fetchAll();

// Charger dossier médical si demandé
$dossier = [];
$patient_info = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['voir_dossier'], $_POST['patient_id'])) {
    $patient_id = (int)$_POST['patient_id'];

    // Récupération du dossier
    $stmt = $pdo->prepare("SELECT date, description FROM dossiers_medicaux WHERE patient_id = ? ORDER BY date DESC");
    $stmt->execute([$patient_id]);
    $dossier = $stmt->fetchAll();

    // Infos patient
    $stmt2 = $pdo->prepare("SELECT nom, prenom FROM patients WHERE id = ?");
    $stmt2->execute([$patient_id]);
    $patient_info = $stmt2->fetch();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<title>Home</title>
<meta charset="utf-8">    
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="img/favicon.ico" type="image/x-icon">
<link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<meta name="description" content="Your description">
<meta name="keywords" content="Your keywords">
<meta name="author" content="Your name">
<meta name = "format-detection" content = "telephone=no" />
<!--CSS-->
<link rel="stylesheet" href="css/bootstrap.css" >
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/animate.css">
<link rel="stylesheet" href="css/camera.css">
<link rel="stylesheet" href="css/contact-form.css">
<link rel="stylesheet" href="fonts/font-awesome.css">
<!--JS-->
<script src="js/jquery.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/jquery.mobilemenu.js"></script>
<script src="js/jquery.equalheights.js"></script> 
<script src="js/camera.js"></script>
<script src="js/TMForm.js"></script>
<script src="js/modal.js"></script>  
<script src="js/bootstrap-filestyle.js"></script> 

<script>
    $(document).ready(function(){
        jQuery('.camera_wrap').camera();
    });
</script>
<!--[if (gt IE 9)|!(IE)]><!-->
<script src="js/wow/wow.js"></script>
<script src="js/wow/device.min.js"></script>
<script src="js/jquery.mobile.customized.min.js"></script>
<script>
    $(document).ready(function () {       
      if ($('html').hasClass('desktop')) {
        new WOW().init();
      }   
    });
</script>
<!--<![endif]-->

<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>

    <div id="ie6-alert" style="width: 100%; text-align:center;">
    <img src="http://beatie6.frontcube.com/images/ie6.jpg" alt="Upgrade IE 6" width="640" height="344" border="0" usemap="#Map" longdesc="http://die6.frontcube.com" />
      <map name="Map" id="Map"><area shape="rect" coords="496,201,604,329" href="http://www.microsoft.com/windows/internet-explorer/default.aspx" target="_blank" alt="Download Interent Explorer" /><area shape="rect" coords="380,201,488,329" href="http://www.apple.com/safari/download/" target="_blank" alt="Download Apple Safari" /><area shape="rect" coords="268,202,376,330" href="http://www.opera.com/download/" target="_blank" alt="Download Opera" /><area shape="rect" coords="155,202,263,330" href="http://www.mozilla.com/" target="_blank" alt="Download Firefox" />
        <area shape="rect" coords="35,201,143,329" href="http://www.google.com/chrome" target="_blank" alt="Download Google Chrome" />
      </map>
  </div>
  <![endif]-->
<style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #444;
        padding: 12px;
        text-align: left;
    }

    button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 8px 14px;
        margin: 2px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    button:hover:not(:disabled) {
        background-color: #218838;
    }

    button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    h1, h2 {
        margin-top: 30px;
        color: #333;
        font-family: sans-serif;
    }

    strong {
        color: #155724;
    }

    .btn-dossier {
        background-color: #007bff;
    }

    .btn-dossier:hover {
        background-color: #0056b3;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form[action=""]');

    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const action = form.querySelector('button[name="action"]')?.value;
            if (action === 'annuler') {
                const confirmAnnuler = confirm("Es-tu sûr de vouloir annuler cette séance ?");
                if (!confirmAnnuler) {
                    e.preventDefault();
                }
            } else if (action === 'reporter') {
                const confirmReporter = confirm("Es-tu sûr de vouloir reporter cette séance ?");
                if (!confirmReporter) {
                    e.preventDefault();
                }
            }
        });
    });
});
</script>

</head>
<body>
<!--header-->
<header class="clearfix">
    <div class="container">
        <h1 class="navbar-brand navbar-brand_"><a href="index.html"><img src="img/slogan (1).jpg" alt="logo" height="100" width="200"></a></h1>
        <div class="box1 clearfix">
            <div class="box2 clearfix">
                <img src="img/slogan (1).jpg" alt="Logo physio" height="65" width="70.6" >
                <p>Un coup de main vers une santé optimale<br>Bienvenu(e) à Vous!! - <span>75-02-59-59</span></p>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-default navbar-static-top tm_navbar clearfix" role="navigation">
        <div class="container">
            <ul class="nav sf-menu clearfix">
                <li class="active"><a href="index.html">Accueil</a></li>
                <li class="sub-menu"><a href="index-1.html">A propos de Nous</a><span></span>
                    <ul class="submenu">        				
        				<li><a href="#">Temoignages</a></li>
        			</ul>
                </li>
                <li><a href="index-2.html">Departements</a></li>
                <li><a href="index-3.html">blog</a></li>
                <li><a href="index-4.html">Contact</a></li>
                <li class="sub-menu"><a href="connexion.php">Connexion</a></li>
            </ul>
            <form id="search" class="search" action="search.php" method="GET" accept-charset="utf-8">
                <input type="text" name="s" value="" onfocus="if (this.value == '') {this.value=''}" onblur="if (this.value == '') {this.value=''}">
                <a href="#" onClick="document.getElementById('search').submit()"><img src="img/magnify.png" alt=""></a>
            </form><br>
            <ul class="follow_icon">
                <li><a href="https://www.facebook.com/share/1Eyqc1a5dh/?mibextid=wwXIfr" ><i class="fa-brands fa-facebook"></i></a></li>
                <li><a href="https://www.instagram.com/physio.phelms?igsh=enBnN3Q3cWpmdnEy" class="fa fa-instagram"></a></li>
                <li><a href="https://www.tiktok.com/@physio.phelms?is_from_webapp=1&sender_device=pc"> <i class="fa-brands fa-tiktok"></i></a></li>
                <li><a href="https://wa.me/22375025959" target="_blank" style="margin: 0 10px; "><i class="fa-brands fa-whatsapp"></i></a></li>                
            </ul>
        </div>
    </nav>
</header>


<h1>Tableau de bord médecin</h1>

<?php if (isset($_SESSION['msg'])): ?>
    <p><strong><?= htmlspecialchars($_SESSION['msg']) ?></strong></p>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<h2>Liste des séances</h2>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Patient</th>
            <th>Statut</th>
            <th>Actions</th>
            <th>Dossier médical</th>
        </tr>
    </thead>
    <tbody>
 
        <?php foreach ($seances as $seance): ?>
            <tr>
                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($seance['date']))) ?></td>
                <td><?= htmlspecialchars($seance['prenom'] . ' ' . $seance['nom']) ?></td>
                <td><?= htmlspecialchars($seance['statut']) ?></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="seance_id" value="<?= $seance['id'] ?>">
                        <button type="submit" name="action" value="confirmer" <?= $seance['statut'] === 'confirmée' ? 'disabled' : '' ?>>Confirmer</button>
                    </form>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="seance_id" value="<?= $seance['id'] ?>">
                        <button type="submit" name="action" value="annuler" <?= $seance['statut'] === 'annulé' ? 'disabled' : '' ?>>Annuler</button>
                    </form>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="seance_id" value="<?= $seance['id'] ?>">
                        <button type="submit" name="action" value="reporter" <?= $seance['statut'] === 'reportée' ? 'disabled' : '' ?>>Reporter</button>
                    </form>
                </td>
                <td>
                    <form method="post">
                        <input type="hidden" name="patient_id" value="<?= $seance['patient_id'] ?>">
                        <button type="submit" name="voir_dossier" class="btn-dossier">Voir dossier</button>

                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($dossier && $patient_info): ?>
    <h2>Dossier médical de <?= htmlspecialchars($patient_info['prenom'] . ' ' . $patient_info['nom']) ?></h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dossier as $entry): ?>
                <tr>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($entry['date']))) ?></td>
                    <td><?= nl2br(htmlspecialchars($entry['description'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 indent maxheight2 wow fadeInUp">
                <p class="title">Nos sites</p>
                <p class="prev">&copy; <em id="copyright-year"></em> <a href="index-5.html">#</a></p>
                <!--
                <ul class="follow_icon2">
                    <li><a href="#" class="fa fa-facebook"></a></li>
                    <li><a href="#" class="fa fa-rss"></a></li>
                    <li><a href="#" class="fa fa-pinterest"></a></li>
                    <li><a href="#" class="fa fa-linkedin"></a></li>
                </ul>-->
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 maxheight2 wow fadeInUp" data-wow-delay="0.1s">
                <p class="title">Liens importants</p>
                <ul class="list1">
                    <li><a href="https://www.facebook.com/share/1Eyqc1a5dh/?mibextid=wwXIfr">Facebook</a></li>
                    <li><a href="https://www.instagram.com/physio.phelms?igsh=enBnN3Q3cWpmdnEy">Instagram</a></li>
                    <li><a href="https://www.tiktok.com/@physio.phelms?is_from_webapp=1&sender_device=pc">Tiktok</a></li>
                    <li><a href="https://wa.me/22375025959">Whatsaap</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 maxheight2 wow fadeInUp" data-wow-delay="0.2s">
                <p class="title">Menu de Support</p>
                <ul class="list1">
                    <li><a href="#">Mot de passe oublié?</a></li>
                    <li><a href="#">Nom d'utilisateur oublié?</a></li>
                    <li><a href="#">Votre adhesion</a></li>
                    <li><a href="#">Votre compte</a></li>
                    <li><a href="#">Forum d'assistance</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6 maxheight2 wow fadeInUp" data-wow-delay="0.3s">
                <p class="title">A propos de Nous</p>
                <ul class="list1">
                    <li><a href="index-1.html">Orientation client</a></li>
                    <li><a href="#">Performance</a></li>
                    <li><a href="#">Innovation</a></li>
                    <li><a href="#">Responsabilité</a></li>
                </ul>
            </div>
        </div>
    </div>
  <!-- {%FOOTER_LINK} -->
</footer>

</body>
</html> *