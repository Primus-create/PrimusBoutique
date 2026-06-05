<?php
session_start();
require 'connexion.php';

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = trim($_POST['mail']);
    $mot_de_passe = $_POST['mot_de_passe'];

    if (empty($mail) || empty($mot_de_passe)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $requete = $pdo->prepare("SELECT * FROM clients WHERE mail = ?");
        $requete->execute([$mail]);
        $client = $requete->fetch(PDO::FETCH_ASSOC);

        if ($client && password_verify($mot_de_passe, $client['mot_de_passe'])) {
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_nom'] = $client['nom'];
            $_SESSION['client_prenom'] = $client['prenom'];
            header("Location: accueil.php");
            exit();
        } else {
            $erreur = "Adresse mail ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Plateforme ENEAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Georgia, serif; background-color: #f4f1ec; color: #2c2c2c; }

        .entete {
            background-color: #1a3a5c;
            color: white;
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .entete .logo-texte { font-size: 13px; font-weight: bold; text-align: center; line-height: 1.4; }
        .entete .titre-principal { font-size: 22px; font-weight: bold; text-align: center; flex: 1; }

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
        .barre-navigation a:hover { background-color: #4a7ab5; }
        .barre-navigation .btn-quitter { margin-left: auto; background-color: #8b1a1a; border-color: #a52020; }
        .barre-navigation .btn-quitter:hover { background-color: #a52020; }

        .contenu-principal { padding: 40px 30px; max-width: 480px; margin: 0 auto; }

        h1 { font-size: 22px; color: #1a3a5c; margin-bottom: 25px; border-bottom: 2px solid #1a3a5c; padding-bottom: 10px; }

        .message-erreur {
            background-color: #fde8e8;
            border: 1px solid #e87a7a;
            color: #7a1a1a;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .formulaire { background-color: white; border: 1px solid #c8bfad; padding: 30px; }

        .groupe { margin-bottom: 18px; }

        label { display: block; font-size: 14px; margin-bottom: 6px; color: #333; }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #bbb;
            font-size: 14px;
            font-family: Georgia, serif;
            background-color: #fafafa;
        }

        input:focus { outline: none; border-color: #1a3a5c; background-color: white; }

        button[type="submit"] {
            background-color: #1a3a5c;
            color: white;
            border: none;
            padding: 11px 30px;
            font-size: 14px;
            font-family: Georgia, serif;
            cursor: pointer;
            margin-top: 10px;
        }
        button[type="submit"]:hover { background-color: #2c5282; }

        .lien-inscription { margin-top: 20px; font-size: 13px; color: #555; }
        .lien-inscription a { color: #1a3a5c; }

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
    <div class="logo-texte">ENEAM<br><span style="font-size:11px; font-weight:normal;">Ecole Nationale d'Economie<br>Appliquee et de Management</span></div>
    <div class="titre-principal">Bienvenue sur ma plateforme</div>
    <div class="logo-texte">UAC<br><span style="font-size:11px; font-weight:normal;">Universite d'Abomey-Calavi</span></div>
</div>

<div class="barre-navigation">
    <a href="accueil.php">Accueil</a>
    <a href="articles.php">Articles</a>
    <a href="ventes.php">Ventes</a>
    <a href="liste_clients.php">Liste clients</a>
    <a href="accueil.php" class="btn-quitter">Quitter</a>
</div>

<div class="contenu-principal">
    <h1>Connexion</h1>

    <?php if ($erreur): ?>
        <div class="message-erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <div class="formulaire">
        <form method="POST" action="connexion_client.php">
            <div class="groupe">
                <label>Adresse mail</label>
                <input type="email" name="mail" value="<?php echo isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe">
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </div>

    <div class="lien-inscription">
        Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
    </div>
</div>

<div class="pied-page">Plateforme ENEAM - Universite d'Abomey-Calavi</div>

</body>
</html>
