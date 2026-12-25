<?php
session_start();
require_once __DIR__ . '/securite.php';

date_default_timezone_set('Europe/Paris');
$voyages_json = file_get_contents("../json/voyages.json");
$voyages_all = json_decode($voyages_json, true);
$voyages = array_slice($voyages_all, -4, null, true); 
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
 <meta charset="UTF-8">
 <link rel="stylesheet" href="../style/style.css"> 
 <link rel="stylesheet" href="../style/nav_footer.css">
 <title>Accueil - DeepDive</title>
</head>
<header>
	<?php include("navbar.php") ?>
</header>
  <body>
 <section class="home"> 
	<div class="section-titre">
	 <h1 class="slogan">
	  <p>Plongée au coeur des<br>océans avec Deep<span>Dive</span> !</p>
	 </h1>
	 <a href="recherche.php" class="btn-plongez">Plongez dès Maintenant</a>
	</div>
 </section>
 
 <section class="hero">
	<h2>Bienvenue sur Deep<span>Dive</span></h2>
	<h4>Plongez au cœur des plus <span><u>beaux sites sous-marins de Méditerranée</u></span>. 
	Que vous soyez débutant ou plongeur expérimenté, nous proposons 
	des séjours adaptés à tous !</h4>
 </section>
 
	<section class="destinations">
		<h2>Nos voyages les plus <span>Populaires</span></h2>

				<div class="box-content">
						<?php if (is_array($voyages)): ?>

								<?php foreach ($voyages as $realIndex => $voyage): ?>
										<div class="box">
												<img src="<?= e($voyage['image']) ?>" alt="<?= e($voyage['titre']) ?>">
												<div class="content">
													<h3> Étape 1 : <?= e($voyage['titre']) ?> <br>
													  Étape 2 : <?= e($voyage['titre2']) ?> </h3>
														<p>
																📅 Du <?= date('d/m/Y', strtotime($voyage['date_debut'])) ?> au <?= date('d/m/Y', strtotime($voyage['date_fin2'])) ?><br>
																💶 <?= e($voyage['prix']) ?> pour <?= e($voyage['nb_personnes']) ?> personne(s)<br>
																<span class="stars"><?= e($voyage['etoiles']) ?></span> (<?= e($voyage['avis']) ?> avis)
															<br>
															Vous pourrez modifier les options du voyages tels que le nombre de personnes, les activités, les hébergements... et donc le prix en cliquant sur Réserver
														</p>
												</div>
												<button class="btn">
													<a href="detail_voyage.php?id=<?= e($realIndex) ?>">Réserver</a>
												</button>
										</div>
								<?php endforeach; ?>
						<?php else: ?>
								<p style="color: red; text-align: center;">Erreur : impossible de lire les données. Vérifie le fichier <code>voyages.json</code>.</p>
						<?php endif; ?>
				</div>
		</section>

<?php include("footer.php") ?>
	
 </body>
</html>
