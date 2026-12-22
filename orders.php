<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Commandes — FloraDesk</title>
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
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Commandes</strong>
                <div class="profile"><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content">
                <div class="page-heading">
                    <div>
                        <h1>Suivi des commandes</h1>
                        <p>Consultez les commandes et leur état de traitement.</p>
                    </div>
                </div>
                <div class="toolbar"><input placeholder="⌕ Rechercher un client ou un numéro..."><select>
                        <option>Tous les statuts</option>
                        <option>En attente</option>
                        <option>Livrée</option>
                        <option>Annulée</option>
                    </select></div>
                <div class="panel table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>N° commande</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Total</th>
                                <th>Détail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#1008</td>
                                <td>Ahmed El Mansouri</td>
                                <td>20/12/2026</td>
                                <td><span class="pill success">Livrée</span></td>
                                <td><b>350,00 DH</b></td>
                                <td><a class="action" href="order-detail.php">↗</a></td>
                            </tr>
                            <tr>
                                <td>#1007</td>
                                <td>Fatima Zahra</td>
                                <td>18/12/2026</td>
                                <td><span class="pill warning">En attente</span></td>
                                <td><b>280,00 DH</b></td>
                                <td><a class="action" href="order-detail.php">↗</a></td>
                            </tr>
                            <tr>
                                <td>#1006</td>
                                <td>Youssef Benali</td>
                                <td>15/12/2026</td>
                                <td><span class="pill success">Livrée</span></td>
                                <td><b>420,00 DH</b></td>
                                <td><a class="action" href="order-detail.php">↗</a></td>
                            </tr>
                            <tr>
                                <td>#1005</td>
                                <td>Soukaina Ait</td>
                                <td>12/12/2026</td>
                                <td><span class="pill danger">Annulée</span></td>
                                <td><b>120,00 DH</b></td>
                                <td><a class="action" href="order-detail.php">↗</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>