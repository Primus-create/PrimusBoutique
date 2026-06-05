<?php
session_start();
require 'connexion.php';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $age = intval($_POST['age']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $mail = trim($_POST['mail']);
    $telephone = trim($_POST['telephone']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    if (empty($nom) || empty($prenom) || empty($age) || empty($adresse) || empty($ville) || empty($mail) || empty($telephone) || empty($mot_de_passe)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif ($age < 1 || $age > 120) {
        $erreur = "L'age indique n'est pas valide.";
    } else {
        $verification = $pdo->prepare("SELECT id FROM clients WHERE mail = ?");
        $verification->execute([$mail]);

        if ($verification->rowCount() > 0) {
            $erreur = "Cette adresse mail est deja utilisee.";
        } else {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $insertion = $pdo->prepare("INSERT INTO clients (nom, prenom, age, adresse, ville, mail, telephone, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $insertion->execute([$nom, $prenom, $age, $adresse, $ville, $mail, $telephone, $hash]);
            $succes = "Inscription reussie. Vous pouvez maintenant vous connecter.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Plateforme ENEAM</title>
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

        .contenu-principal { padding: 40px 30px; max-width: 650px; margin: 0 auto; }

        h1 { font-size: 22px; color: #1a3a5c; margin-bottom: 25px; border-bottom: 2px solid #1a3a5c; padding-bottom: 10px; }

        .message-erreur {
            background-color: #fde8e8;
            border: 1px solid #e87a7a;
            color: #7a1a1a;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .message-succes {
            background-color: #e8f0e8;
            border: 1px solid #7aab7a;
            color: #2d5a2d;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .formulaire { background-color: white; border: 1px solid #c8bfad; padding: 30px; }

        .groupe {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #bbb;
            font-size: 14px;
            font-family: Georgia, serif;
            background-color: #fafafa;
        }

        input:focus {
            outline: none;
            border-color: #1a3a5c;
            background-color: white;
        }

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

        .lien-connexion {
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }

        .lien-connexion a { color: #1a3a5c; }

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
    <h1>Formulaire d'inscription</h1>

    <?php if ($erreur): ?>
        <div class="message-erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="message-succes">
            <?php echo $succes; ?>
            <br><a href="connexion_client.php">Cliquez ici pour vous connecter</a>
        </div>
    <?php else: ?>

    <div class="formulaire">
        <form method="POST" action="inscription.php">
            <div class="groupe">
                <label>Nom</label>
                <input type="text" name="nom" value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Prenom</label>
                <input type="text" name="prenom" value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Age</label>
                <input type="number" name="age" value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Adresse</label>
                <input type="text" name="adresse" value="<?php echo isset($_POST['adresse']) ? htmlspecialchars($_POST['adresse']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Ville</label>
                <input type="text" name="ville" value="<?php echo isset($_POST['ville']) ? htmlspecialchars($_POST['ville']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Adresse mail</label>
                <input type="email" name="mail" value="<?php echo isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Numero de telephone</label>
                <input type="tel" name="telephone" value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>">
            </div>
            <div class="groupe">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe">
            </div>
            <div class="groupe">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirmation">
            </div>
            <button type="submit">S'inscrire</button>
        </form>
    </div>

    <div class="lien-connexion">
        Vous avez deja un compte ? <a href="connexion_client.php">Se connecter</a>
    </div>

    <?php endif; ?>
</div>

<div class="pied-page">Plateforme ENEAM - Universite d'Abomey-Calavi</div>

</body>
</html>
