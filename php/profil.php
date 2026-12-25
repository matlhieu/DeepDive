<?php
session_start();
require_once __DIR__ . '/securite.php';
if (!isset($_SESSION['role'])){		
	header('Location: login.php');
	exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Utilisateur</title>
    <link rel="stylesheet" href="../style/nav_footer.css">
    <link rel="stylesheet" href="../style/profil.css">
</head>
<body>
<header>
    <?php include("navbar.php") ?>
</header>

<section class="profil">
    <div class="box-container">
        <h1>Vos Informations</h1>
	    
        <div class="side">
            <button onclick="window.location.href='profil.php'">Mes infos</button>
            <button onclick="window.location.href='mes_reservations.php'">Mes réservations</button>
        </div>

        <div class="profile-field">
            <label for="nom">Nom :</label>
            <span id="nom"><?php echo e($_SESSION['nom']); ?></span>
            <button class="edit-btn">Modifier</button>
        </div>

        <div class="profile-field">
            <label for="prenom">Prénom :</label>
            <span id="prenom"><?php echo e($_SESSION['prenom']); ?></span>
            <button class="edit-btn">Modifier</button>
        </div>

        <div class="profile-field">
            <label for="email">Email:</label>
            <span id="email"><?php echo e($_SESSION['mail']); ?></span>
        </div>

        <div class="profile-field">
            <label for="naissance">Date de naissance:</label>
            <span id="naissance"><?php echo e($_SESSION['naissance']); ?></span>
            <button class="edit-btn">Modifier</button>
        </div>

        <div class="profile-field">
            <label for="role">Statut :</label>
            <span id="role"><?php echo e($_SESSION['role']); ?></span>
        </div>

        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</section>

<script src="../js/profil.js"></script>
<?php include("footer.php") ?>
</body>
</html>
