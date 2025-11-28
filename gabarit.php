<!DOCTYPE HTML>
<!--
	Editorial by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html lang="fr">
	<head>
		<!-- Injection du titre dynamique -->
		<title><?= $titre ?></title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<!-- Assurez-vous que le dossier assets est bien au même niveau que ce fichier -->
		<link rel="stylesheet" href="assets/css/main.css" />
	</head>
	<body class="is-preload">

		<!-- Wrapper -->
			<div id="wrapper">

				<!-- Main -->
					<div id="main">
						<div class="inner">

							<!-- Header (Barre du haut avec les réseaux sociaux) -->
								<header id="header">
									<a href="index.php" class="logo"><strong>Mon Blog</strong> (Editorial Theme)</a>
									<ul class="icons">
										<li><a href="#" class="icon brands fa-twitter"><span class="label">Twitter</span></a></li>
										<li><a href="#" class="icon brands fa-facebook-f"><span class="label">Facebook</span></a></li>
										<li><a href="#" class="icon brands fa-snapchat-ghost"><span class="label">Snapchat</span></a></li>
										<li><a href="#" class="icon brands fa-instagram"><span class="label">Instagram</span></a></li>
										<li><a href="#" class="icon brands fa-medium-m"><span class="label">Medium</span></a></li>
									</ul>
								</header>

							<!-- Zone de contenu dynamique -->
							<!-- C'est ici que s'affichera le contenu de vos vues (billets, articles, etc.) -->
								<?= $contenu ?>

						</div>
					</div>

				<!-- Sidebar (Menu latéral, Recherche, Footer) -->
					<div id="sidebar">
						<div class="inner">

							<!-- Search -->
								<section id="search" class="alt">
									<form method="post" action="#">
										<input type="text" name="query" id="query" placeholder="Rechercher" />
									</form>
								</section>

							<!-- Menu -->
								<nav id="menu">
									<header class="major">
										<h2>Menu</h2>
									</header>
									<ul>
										<li><a href="index.php">Accueil</a></li>
										<!-- Exemple de liens -->
										<li><a href="#">Articles</a></li>
										<li><a href="#">A propos</a></li>
									</ul>
								</nav>

							<!-- Section (Exemple Mini-posts dans la barre latérale) -->
								<section>
									<header class="major">
										<h2>Derniers articles</h2>
									</header>
									<div class="mini-posts">
										<article>
											<a href="#" class="image"><img src="images/pic07.jpg" alt="" /></a>
											<p>Aenean ornare velit lacus, ac varius enim lorem ullamcorper dolore aliquam.</p>
										</article>
									</div>
									<ul class="actions">
										<li><a href="#" class="button">Voir plus</a></li>
									</ul>
								</section>

							<!-- Section Contact -->
								<section>
									<header class="major">
										<h2>Contact</h2>
									</header>
									<ul class="contact">
										<li class="icon solid fa-envelope"><a href="#">contact@monblog.tld</a></li>
										<li class="icon solid fa-phone">(000) 000-0000</li>
										<li class="icon solid fa-home">1234 Rue du Blog<br />
										Paris, France</li>
									</ul>
								</section>

							<!-- Footer -->
								<footer id="footer">
									<p class="copyright">
                                        &copy; Mon Blog. All rights reserved.<br>
                                        Blog réalisé avec PHP, HTML5 et CSS.<br>
                                        Design: <a href="https://html5up.net">HTML5 UP</a>.
                                    </p>
								</footer>

						</div>
					</div>

			</div>

		<!-- Scripts -->
		<!-- Assurez-vous que les chemins vers assets/js/ sont corrects -->
			<script src="assets/js/jquery.min.js"></script>
			<script src="assets/js/browser.min.js"></script>
			<script src="assets/js/breakpoints.min.js"></script>
			<script src="assets/js/util.js"></script>
			<script src="assets/js/main.js"></script>

	</body>
</html>