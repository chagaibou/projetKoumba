<?php
// Vérification que l'utilisateur est connecté et est un médecin
if (!isset($_SESSION['user_id']) || $_SESSION['role_nom'] !== 'comptable') {
    header("Location: comptable.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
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

<head>
    <meta charset="UTF-8">
    <title>Gestion des paiements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f9f7;
            padding: 20px;
        }
        h2, h3 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px #ccc;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #c8e6c9;
        }
        form, .filtre {
            background: #ffffff;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px #ddd;
            border-radius: 6px;
        }
        input[type="text"], input[type="number"], input[type="date"], select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            margin-bottom: 10px;
            border: 1px solid #bbb;
            border-radius: 4px;
        }
        button {
            background-color: #4caf50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #43a047;
        }
        .action-buttons a {
            padding: 6px 10px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 5px;
        }
        .modifier {
            background-color: #81c784;
        }
        .supprimer {
            background-color: #e57373;
        }
        .message {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }
        /* Filtre en ligne */
        .filtre select {
            width: auto;
            display: inline-block;
            margin-right: 10px;
        }
        .filtre button {
            padding: 8px 16px;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<h2>Gestion des paiements patients</h2>

<?php if (!empty($message)): ?>
    <div class="message"><?= $message ?></div>
<?php endif; ?>

<!-- Filtre par patient -->
<div class="filtre">
    <form method="get" action="">
        <label for="filtre_patient_id"><strong>Filtrer par patient :</strong></label>
        <select name="filtre_patient_id" id="filtre_patient_id">
            <option value="">-- Tous les patients --</option>
            <?php foreach ($patients as $p): ?>
                <option value="<?= $p['id'] ?>" <?= ($filtre_patient_id == $p['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>
        <a href="gestion_paiements.php" style="margin-left:10px; text-decoration:none; color:#4caf50; font-weight:bold;">Réinitialiser</a>
    </form>
</div>

<h3><?= $edit ? "Modifier un paiement" : "Ajouter un paiement" ?></h3>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <label>Patient :</label>
    <select name="patient_id" required>
        <option value="">-- Choisir un patient --</option>
        <?php foreach ($patients as $p): ?>
            <option value="<?= $p['id'] ?>" <?= isset($edit) && $edit['patient_id'] == $p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Montant (€) :</label>
    <input type="number" step="0.01" name="montant" value="<?= $edit['montant'] ?? '' ?>" required>

    <label>Date de paiement :</label>
    <input type="date" name="date_paiement" value="<?= $edit['date_paiement'] ?? '' ?>" required>

    <label>Remarque :</label>
    <textarea name="remarque" rows="2"><?= $edit['remarque'] ?? '' ?></textarea>

    <button type="submit"><?= $edit ? "Modifier" : "Ajouter" ?> le paiement</button>
</form>

<h3>Historique des paiements <?= $filtre_patient_id ? '(filtré)' : '' ?></h3>
<table>
    <tr>
        <th>Patient</th>
        <th>Montant (€)</th>
        <th>Date</th>
        <th>Remarque</th>
        <th>Actions</th>
    </tr>
    <?php if (count($paiements) === 0): ?>
        <tr><td colspan="5" style="text-align:center; color:#999;">Aucun paiement trouvé.</td></tr>
    <?php else: ?>
        <?php foreach ($paiements as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?></td>
                <td><?= number_format($p['montant'], 2, ',', ' ') ?></td>
                <td><?= $p['date_paiement'] ?></td>
                <td><?= nl2br(htmlspecialchars($p['remarque'])) ?></td>
                <td class="action-buttons">
                    <a href="?edit=<?= $p['id'] ?>" class="modifier">Modifier</a>
                    <a href="?delete=<?= $p['id'] ?>" class="supprimer" onclick="return confirm('Supprimer ce paiement ?');">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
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
<script src="js/bootstrap.min.js"></script>
<script src="js/tm-scripts.js"></script>
</body>
<
</html>
