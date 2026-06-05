<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme ENEAM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Georgia, serif;
            background-color: #f4f1ec;
            color: #2c2c2c;
        }

        .entete {
            background-color: #1a3a5c;
            color: white;
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .entete .logo-texte {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            line-height: 1.4;
        }

        .entete .titre-principal {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            flex: 1;
        }

        .barre-navigation {
            background-color: #2c5282;
            padding: 12px 30px;
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .barre-navigation a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background-color: #1a3a5c;
            border: 1px solid #4a7ab5;
            font-size: 14px;
        }

        .barre-navigation a:hover {
            background-color: #4a7ab5;
        }

        .barre-navigation .btn-quitter {
            margin-left: auto;
            background-color: #8b1a1a;
            border-color: #a52020;
        }

        .barre-navigation .btn-quitter:hover {
            background-color: #a52020;
        }

        .contenu-principal {
            padding: 50px 30px;
            max-width: 900px;
            margin: 0 auto;
        }

        .message-accueil {
            background-color: white;
            border: 1px solid #c8bfad;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
        }

        .message-accueil h2 {
            font-size: 26px;
            color: #1a3a5c;
            margin-bottom: 15px;
        }

        .message-accueil p {
            font-size: 15px;
            color: #555;
            line-height: 1.8;
        }

        .bloc-connexion {
            background-color: white;
            border: 1px solid #c8bfad;
            padding: 30px;
            text-align: center;
        }

        .bloc-connexion p {
            font-size: 15px;
            margin-bottom: 20px;
            color: #444;
        }

        .bloc-connexion .liens-auth {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .bloc-connexion a {
            padding: 10px 25px;
            text-decoration: none;
            font-size: 14px;
            border: 1px solid;
        }

        .btn-inscription {
            background-color: #1a3a5c;
            color: white;
            border-color: #1a3a5c;
        }

        .btn-connexion {
            background-color: white;
            color: #1a3a5c;
            border-color: #1a3a5c;
        }

        .btn-inscription:hover {
            background-color: #2c5282;
        }

        .btn-connexion:hover {
            background-color: #eef2f7;
        }

        .message-connecte {
            background-color: #e8f0e8;
            border: 1px solid #7aab7a;
            padding: 15px 25px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #2d5a2d;
        }

        .pied-page {
            background-color: #1a3a5c;
            color: #aac0d8;
            text-align: center;
            padding: 15px;
            font-size: 13px;
            margin-top: 60px;
        }
    </style>
</head>
<body>

<div class="entete">
    <div class="logo-texte">
        ENEAM<br>
        <span style="font-size:11px; font-weight:normal;">Ecole Nationale d'Economie<br>Appliquee et de Management</span>
    </div>
    <div class="titre-principal">Bienvenue sur ma plateforme</div>
    <div class="logo-texte">
        UAC<br>
        <span style="font-size:11px; font-weight:normal;">Universite d'Abomey-Calavi</span>
    </div>
</div>

<div class="barre-navigation">
    <a href="accueil.php">Accueil</a>
    <a href="articles.php">Articles</a>
    <a href="ventes.php">Ventes</a>
    <a href="liste_clients.php">Liste clients</a>
    <a href="accueil.php" class="btn-quitter">Quitter</a>
</div>

<div class="contenu-principal">

    <?php if (isset($_SESSION['client_id'])): ?>
        <div class="message-connecte">
            Vous etes connecte en tant que : <?php echo htmlspecialchars($_SESSION['client_prenom'] . ' ' . $_SESSION['client_nom']); ?>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            <a href="deconnexion.php" style="color:#1a5c1a;">Se deconnecter</a>
        </div>
    <?php endif; ?>

    <div class="message-accueil">
        <h2>Plateforme de gestion commerciale</h2>
        <p>
            Cette plateforme vous permet de consulter les articles disponibles,
            d'effectuer des ventes et de gerer la liste des clients.
            Pour acceder aux fonctionnalites du site, vous devez vous inscrire
            ou vous connecter si vous avez deja un compte.
        </p>
    </div>

    <?php if (!isset($_SESSION['client_id'])): ?>
        <div class="bloc-connexion">
            <p>Vous devez avoir un compte pour utiliser les fonctionnalites du site.</p>
            <div class="liens-auth">
                <a href="inscription.php" class="btn-inscription">S'inscrire</a>
                <a href="connexion_client.php" class="btn-connexion">Se connecter</a>
            </div>
        </div>
    <?php endif; ?>

</div>

<div class="pied-page">
    Plateforme ENEAM - Universite d'Abomey-Calavi
</div>

</body>
</html>
