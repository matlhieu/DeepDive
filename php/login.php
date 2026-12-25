<?php

session_start();
require_once __DIR__ . '/securite.php';

$file = '../json/utilisateurs.json';
$users = json_decode(file_get_contents($file), true);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = $_POST['mail'] ?? '';
    $mdp = $_POST['mdp'] ?? '';
    $user = is_string($mail) ? ($users[$mail] ?? null) : null;

    // Même message dans les deux cas, pour ne pas révéler quels mails ont un compte
    if (!$user || !is_string($mdp) || !password_verify($mdp, $user['mdp'])) {
        $error = "Mauvais mail ou mot de passe";
    } elseif ($user['bannissement'] === 'BANNI') {
        $error = "Ce compte est suspendu.";
    } else {
        session_regenerate_id(true); // protection contre la fixation de session
        foreach (['nom', 'prenom', 'mail', 'naissance', 'role'] as $champ) {
            $_SESSION[$champ] = $user[$champ];
        }
        header('Location: ' . ($user['role'] === 'Admin' ? 'admin.php' : 'profil.php'));
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr-FR">
<head>
	<meta charset="UTF-8">
	<title>Connexion - DeepDive</title>
	<link rel="stylesheet" href="../style/nav_footer.css">
	<link rel="stylesheet" href="../style/login.css">
</head>

<header>
	<?php include("navbar.php") ?>
</header>
	
<body>
 <section class="connexion">
	<div class="overlay">
    	<h1>Connectez-vous à votre compte DeepDive</h1>
    
    	<form action="" method="POST" autocomplete="off">

        <div class="form-group">
            	<label class="required" for="mail">mail:</label>
            	<input type="email" id="mail" name="mail" required>
        	</div>

        	<div class="form-group">
            	<label class="required" for="mdp">Mot de passe:</label>
            	<input type="password" id="mdp" name="mdp" required minlength="6" pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}" title="Le mot de passe doit contenir au moins 6 caractères, incluant au moins une lettre et un chiffre.">
        	</div>
 	 
        	<input type="submit" value="Se connecter">
    	</form>

		<?php if (!empty($error)) : ?>
            <p style="color:red;"><?php echo e($error); ?></p>
        <?php endif; ?>

    	<div class="login-link">
        	<p>Pas encore membre ? <a href="signup.php">Inscrivez-vous ici</a></p>
    	</div>
   	 
 
	</div>

 </section>

<?php include("footer.php") ?>

<script src="../js/validation_connexion.js"></script>
	
</body>
</html>


