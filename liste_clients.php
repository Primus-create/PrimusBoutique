<?php
session_start();
require 'connexion.php';

if (!isset($_SESSION['client_id'])) {
    header("Location: connexion_client.php");
    exit();
}

$clients = $pdo->query("SELECT id, nom, prenom, age, adresse, ville, mail, telephone, date_inscription FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des clients - Plateforme ENEAM</title>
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

        .contenu-principal { padding: 40px 30px; max-width: 1100px; margin: 0 auto; }

        h1 { font-size: 22px; color: #1a3a5c; margin-bottom: 25px; border-bottom: 2px solid #1a3a5c; padding-bottom: 10px; }

        .section-liste { background-color: white; border: 1px solid #c8bfad; padding: 25px; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 750px; }
        th { background-color: #1a3a5c; color: white; padding: 10px 12px; text-align: left; font-weight: normal; }
        td { padding: 10px 12px; border-bottom: 1px solid #ddd; }
        tr:hover td { background-color: #f0ece4; }

        .aucun-client { color: #888; font-size: 14px; padding: 15px 0; }

        .compteur { font-size: 13px; color: #666; margin-bottom: 15px; }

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
    <h1>Liste des clients</h1>

    <div class="section-liste">
        <p class="compteur">Nombre total de clients : <?php echo count($clients); ?></p>
        <?php if (count($clients) === 0): ?>
            <p class="aucun-client">Aucun client enregistre pour le moment.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Age</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Mail</th>
                    <th>Telephone</th>
                    <th>Inscription</th>
                </tr>
                <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?php echo $client['id']; ?></td>
                    <td><?php echo htmlspecialchars($client['nom']); ?></td>
                    <td><?php echo htmlspecialchars($client['prenom']); ?></td>
                    <td><?php echo $client['age']; ?></td>
                    <td><?php echo htmlspecialchars($client['adresse']); ?></td>
                    <td><?php echo htmlspecialchars($client['ville']); ?></td>
                    <td><?php echo htmlspecialchars($client['mail']); ?></td>
                    <td><?php echo htmlspecialchars($client['telephone']); ?></td>
                    <td><?php echo $client['date_inscription']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="pied-page">Plateforme ENEAM - Universite d'Abomey-Calavi</div>

</body>
</html>
