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
    $client_id = intval($_POST['client_id']);
    $article_id = intval($_POST['article_id']);
    $quantite = intval($_POST['quantite']);

    if ($client_id <= 0 || $article_id <= 0 || $quantite <= 0) {
        $erreur = "Veuillez remplir correctement tous les champs.";
    } else {
        $article_req = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
        $article_req->execute([$article_id]);
        $article = $article_req->fetch(PDO::FETCH_ASSOC);

        if (!$article) {
            $erreur = "Article introuvable.";
        } elseif ($article['quantite'] < $quantite) {
            $erreur = "Stock insuffisant. Il reste " . $article['quantite'] . " article(s) en stock.";
        } else {
            $client_req = $pdo->prepare("SELECT id FROM clients WHERE id = ?");
            $client_req->execute([$client_id]);
            if ($client_req->rowCount() === 0) {
                $erreur = "Client introuvable.";
            } else {
                $insertion = $pdo->prepare("INSERT INTO ventes (client_id, article_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
                $insertion->execute([$client_id, $article_id, $quantite, $article['prix']]);

                $mise_a_jour = $pdo->prepare("UPDATE articles SET quantite = quantite - ? WHERE id = ?");
                $mise_a_jour->execute([$quantite, $article_id]);

                $succes = "Vente enregistree avec succes.";
            }
        }
    }
}

$ventes = $pdo->query("
    SELECT v.id, v.quantite, v.prix_unitaire, v.date_vente,
           c.nom, c.prenom, a.nom AS article_nom
    FROM ventes v
    JOIN clients c ON v.client_id = c.id
    JOIN articles a ON v.article_id = a.id
    ORDER BY v.date_vente DESC
")->fetchAll(PDO::FETCH_ASSOC);

$clients = $pdo->query("SELECT id, nom, prenom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$articles = $pdo->query("SELECT id, nom, prix, quantite FROM articles WHERE quantite > 0 ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ventes - Plateforme ENEAM</title>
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
        input[type="number"], select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #bbb;
            font-size: 14px;
            font-family: Georgia, serif;
            background-color: #fafafa;
        }
        input:focus, select:focus { outline: none; border-color: #1a3a5c; background-color: white; }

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
        td { padding: 10px 12px; border-bottom: 1px solid #ddd; }
        tr:hover td { background-color: #f0ece4; }

        .aucune-vente { color: #888; font-size: 14px; padding: 15px 0; }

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
    <h1>Ventes</h1>

    <?php if ($erreur): ?>
        <div class="message-erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="message-succes"><?php echo $succes; ?></div>
    <?php endif; ?>

    <div class="formulaire">
        <h2>Effectuer une vente</h2>
        <form method="POST" action="ventes.php">
            <div class="groupe">
                <label>Client</label>
                <select name="client_id">
                    <option value="">-- Choisir un client --</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?php echo $client['id']; ?>">
                            <?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="groupe">
                <label>Article</label>
                <select name="article_id">
                    <option value="">-- Choisir un article --</option>
                    <?php foreach ($articles as $article): ?>
                        <option value="<?php echo $article['id']; ?>">
                            <?php echo htmlspecialchars($article['nom']); ?> - <?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA (stock : <?php echo $article['quantite']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="groupe">
                <label>Quantite</label>
                <input type="number" name="quantite" min="1" value="1">
            </div>
            <button type="submit">Enregistrer la vente</button>
        </form>
    </div>

    <div class="section-liste">
        <h2>Liste des ventes</h2>
        <?php if (count($ventes) === 0): ?>
            <p class="aucune-vente">Aucune vente enregistree pour le moment.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Article</th>
                    <th>Quantite</th>
                    <th>Prix unitaire (FCFA)</th>
                    <th>Total (FCFA)</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($ventes as $vente): ?>
                <tr>
                    <td><?php echo $vente['id']; ?></td>
                    <td><?php echo htmlspecialchars($vente['prenom'] . ' ' . $vente['nom']); ?></td>
                    <td><?php echo htmlspecialchars($vente['article_nom']); ?></td>
                    <td><?php echo $vente['quantite']; ?></td>
                    <td><?php echo number_format($vente['prix_unitaire'], 0, ',', ' '); ?></td>
                    <td><?php echo number_format($vente['prix_unitaire'] * $vente['quantite'], 0, ',', ' '); ?></td>
                    <td><?php echo $vente['date_vente']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="pied-page">Plateforme ENEAM - Universite d'Abomey-Calavi</div>

</body>
</html>
