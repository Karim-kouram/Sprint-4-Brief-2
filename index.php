<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FloraDesk Admin — Tableau de bord</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="layout">
        <aside class="sidebar" id="sidebar">
            <div class="brand">🌿 <span>FloraDesk<br><small>ADMIN</small></span><button class="close"
                    id="closeMenu">x</button></div>
            <nav><a class="active" href="index.php">▦ Tableau de bord</a><a href="plants.php">🌱 Plantes</a><a
                    href="orders.php">🛒 Commandes</a></nav><a class="logout" href="#">↪ Déconnexion</a>
        </aside>
        <div class="overlay" id="overlay"></div>
        <main class="main">
            <header class="topbar"><button class="menu" id="openMenu">☰</button><strong>Tableau de bord</strong>
                <div class="profile"><span class="bell">♧</span><span class="avatar">A</span> Admin⌄</div>
            </header>
            <section class="content">
                <div class="welcome">
                    <div>
                        <h1>Bienvenue sur FloraDesk Admin !</h1>
                        <p>Voici un aperçu de votre pépinière aujourd'hui.</p>
                    </div><span class="leaf">🌿</span>
                </div>
                <div class="stats">
                    <article class="stat"><span>🌱</span>
                        <div>
                            <p>Références</p>
                            <h2>45</h2>
                        </div>
                    </article>
                    <article class="stat"><span>📦</span>
                        <div>
                            <p>Unités en stock</p>
                            <h2>3 250</h2>
                        </div>
                    </article>
                    <article class="stat"><span>💰</span>
                        <div>
                            <p>Valeur du stock</p>
                            <h2>248 750 DH</h2>
                        </div>
                    </article>
                    <article class="stat"><span>📈</span>
                        <div>
                            <p>Chiffre d'affaires</p>
                            <h2>72 300 DH</h2>
                        </div>
                    </article>
                </div>
                <div class="dashboard-grid">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>⚠ Plantes en stock critique</h2><a href="plants.php">Voir tout →</a>
                        </div>
                        <div class="alert-row"><span>🌿 Fougère</span><b class="danger">Stock : 2</b></div>
                        <div class="alert-row"><span>🪻 Lavande</span><b class="danger">Stock : 1</b></div>
                        <div class="alert-row"><span>🌱 Basilic</span><b class="danger">Stock : 3</b></div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Ventes des 6 derniers mois</h2><span class="muted">En DH</span>
                        </div>
                        <div class="bars"><i style="height:35%"></i><i style="height:48%"></i><i
                                style="height:58%"></i><i style="height:52%"></i><i style="height:76%"></i><i
                                style="height:92%"></i></div>
                        <div class="months">
                            <span>Juil.</span><span>Août</span><span>Sept.</span><span>Oct.</span><span>Nov.</span><span>Déc.</span>
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/app.js"></script>
</body>

</html>