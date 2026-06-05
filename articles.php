<?php
session_start();
require 'connexion.php';

if (!isset($_SESSION['client_id'])) {
    header("Location: connexion_client.php");
    exit();
}

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $quantite = intval($_POST['quantite']);

    if (empty($nom) || $prix <= 0 || $quantite < 0) {
        $erreur = "Veuillez remplir correctement tous les champs obligatoires.";
    } else {
        $insertion = $pdo->prepare("INSERT INTO articles (nom, description, prix, quantite) VALUES (?, ?, ?, ?)");
        $insertion->execute([$nom, $description, $prix, $quantite]);
        $succes = "L'article a ete ajoute avec succes.";
    }
}

$articles = $pdo->query("SELECT * FROM articles ORDER BY date_ajout DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles - Plateforme ENEAM</title>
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

        .contenu-principal { padding: 40px 30px; max-width: 1000px; margin: 0 auto; }

        h1 { font-size: 22px; color: #1a3a5c; margin-bottom: 25px; border-bottom: 2px solid #1a3a5c; padding-bottom: 10px; }
        h2 { font-size: 18px; color: #1a3a5c; margin-bottom: 15px; }

        .message-erreur { background-color: #fde8e8; border: 1px solid #e87a7a; color: #7a1a1a; padding: 12px 15px; margin-bottom: 20px; font-size: 14px; }
        .message-succes { background-color: #e8f0e8; border: 1px solid #7aab7a; color: #2d5a2d; padding: 12px 15px; margin-bottom: 20px; font-size: 14px; }

        .formulaire { background-color: white; border: 1px solid #c8bfad; padding: 25px; margin-bottom: 35px; }

        .groupe { margin-bottom: 15px; }
        label { display: block; font-size: 14px; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="number"], textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #bbb;
            font-size: 14px;
            font-family: Georgia, serif;
            background-color: #fafafa;
        }
        textarea { height: 80px; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: #1a3a5c; background-color: white; }

        button[type="submit"] {
            background-color: #1a3a5c;
            color: white;
            border: none;
            padding: 10px 25px;
            font-size: 14px;
            font-family: Georgia, serif;
            cursor: pointer;
        }
        button[type="submit"]:hover { background-color: #2c5282; }

        .section-liste { background-color: white; border: 1px solid #c8bfad; padding: 25px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #1a3a5c; color: white; padding: 10px 12px; text-align: left; font-weight: normal; }
        td { padding: 10px 12px; border-bottom: 1px solid #ddd; vertical-align: top; }
        tr:hover td { background-color: #f0ece4; }

        .aucun-article { color: #888; font-size: 14px; padding: 15px 0; }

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
    <h1>Articles</h1>

    <?php if ($erreur): ?>
        <div class="message-erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="message-succes"><?php echo $succes; ?></div>
    <?php endif; ?>

    <div class="formulaire">
        <h2>Ajouter un article</h2>
        <form method="POST" action="articles.php">
            <div class="groupe">
                <label>Nom de l'article</label>
                <input type="text" name="nom">
            </div>
            <div class="groupe">
                <label>Description</label>
                <textarea name="description"></textarea>
            </div>
            <div class="groupe">
                <label>Prix (FCFA)</label>
                <input type="number" name="prix" step="0.01" min="0">
            </div>
            <div class="groupe">
                <label>Quantite en stock</label>
                <input type="number" name="quantite" min="0">
            </div>
            <button type="submit">Ajouter l'article</button>
        </form>
    </div>

    <div class="section-liste">
        <h2>Liste des articles</h2>
        <?php if (count($articles) === 0): ?>
            <p class="aucun-article">Aucun article enregistre pour le moment.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix (FCFA)</th>
                    <th>Quantite</th>
                    <th>Date d'ajout</th>
                </tr>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?php echo $article['id']; ?></td>
                    <td><?php echo htmlspecialchars($article['nom']); ?></td>
                    <td><?php echo htmlspecialchars($article['description']); ?></td>
                    <td><?php echo number_format($article['prix'], 0, ',', ' '); ?></td>
                    <td><?php echo $article['quantite']; ?></td>
                    <td><?php echo $article['date_ajout']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="pied-page">Plateforme ENEAM - Universite d'Abomey-Calavi</div>

</body>
</html>
