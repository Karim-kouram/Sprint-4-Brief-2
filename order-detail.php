<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Détail commande — FloraDesk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="brand">🌿 <span>FloraDesk<br><small>ADMIN</small></span><button class="close"
                    id="closeMenu">x</button></div>
            <nav><a href="index.php">▦ Tableau de bord</a><a href="plants.php">🌱 Plantes</a><a class="active"
                    href="orders.php">🛒 Commandes</a></nav><a class="logout" href="#">↪ Déconnexion</a>
        </aside>
        <div class="overlay" id="overlay"></div>
        <main class="main">
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Détail de la commande
                    #1008</strong>
                <div class="profile"><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content narrow">
                <div class="page-heading">
                    <div>
                        <h1>Commande #1008</h1>
                        <p>Informations client et produits commandés.</p>
                    </div><a class="btn light" href="orders.php">← Retour aux commandes</a>
                </div>
                <section class="panel">
                    <h2>Informations du client</h2>
                    <div class="info-grid">
                        <p><span class="muted">Nom</span><b>Ahmed El Mansouri</b></p>
                        <p><span class="muted">E-mail</span><b>ahmed@email.com</b></p>
                        <p><span class="muted">Date</span><b>20/12/2026</b></p>
                        <p><span class="muted">Statut</span><b><span class="pill success">Livrée</span></b></p>
                    </div>
                </section>
                <section class="panel detail-panel">
                    <h2>Produits commandés</h2>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Plante</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Rose</td>
                                    <td>2</td>
                                    <td>45,00 DH</td>
                                    <td>90,00 DH</td>
                                </tr>
                                <tr>
                                    <td>Lavande</td>
                                    <td>4</td>
                                    <td>30,00 DH</td>
                                    <td>120,00 DH</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="total">Total commande <strong>350,00 DH</strong></div>
                </section>
            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>