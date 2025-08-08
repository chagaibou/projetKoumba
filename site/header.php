<?php

<header class="clearfix">
    <div class="container">
       // <?php 
       // if (isset($_SESSION['nom'])) {
        //    echo '<div style="float:right; font-weight:bold;">Bienvenue, ' . htmlspecialchars($_SESSION['nom']) . ' !</div>';
        //}
        //?>
        <h1 class="navbar-brand navbar-brand_"><a href="index.html"><img src="img/slogan (1).jpg" alt="logo" height="100" width="200"></a></h1>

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
                <li><a href="patient.php">Medecins</a></li>
                <li><a href="index-3.html">blog</a></li>
                <li><a href="index-4.html">Contact</a></li>
                <li class="sub-menu"><a href="./connexion/login.php">Connexion</a></li>
                <li class="sub-menu"><a href="./connexion/logout.php">Deconnexion</a></li>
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
?>