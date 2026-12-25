<?php
session_start();
require_once __DIR__ . '/securite.php';
require_once __DIR__ . '/tarification.php';
if (!isset($_SESSION['role']) ) {
    header('Location: login.php');
    exit;
}
date_default_timezone_set('Europe/Paris');
$voyages_json = file_get_contents("../json/voyages.json");
$voyages = json_decode($voyages_json, true);
$id      = isset($_POST['id']) ? (int)$_POST['id'] : -1;
$voyage  = ($id >= 0 && isset($voyages[$id])) ? $voyages[$id] : null;
if (!$voyage) {
    echo "<p style='color:red;text-align:center;margin:2rem;'>Voyage introuvable.</p>";
    exit;
}
// Récupération des choix utilisateur

$nb_personnes  = min(20, max(1, (int)($_POST['nb_personnes'] ?? 1)));

$titre = $_POST['titre'] ?? '';
$titre2 = $_POST['titre2'] ?? '';

$image = $_POST['image'] ?? '';

// Colonne 1 dates
$date_debut1   = $_POST['date_debut']  ?? $voyage['date_debut'];
$date_fin1     = $_POST['date_fin']    ?? $voyage['date_fin'];
// Colonne 2 dates (commence à la fin de la colonne 1)
$date_debut2   = $_POST['date_debut2'] ?? $date_fin1;
$date_fin2     = $_POST['date_fin2']   ?? $voyage['date_fin'];

// Choix Colonne 1
$heberg1  = $_POST['hebergement']  ?? '';
$restau1  = $_POST['restauration'] ?? '';
$activ1   = $_POST['activites']    ?? [];
$transp1  = $_POST['transport']    ?? '';

// Choix Colonne 2
$heberg2  = $_POST['hebergement2']  ?? '';
$restau2  = $_POST['restauration2'] ?? '';
$activ2   = $_POST['activites2']   ?? [];
$transp2  = $_POST['transport2']   ?? '';

$transp3  = $_POST['transport3']   ?? '';

// Le prix est calculé par le serveur (voir tarification.php)
extract(calculer_tarifs($voyage, [
    'nb_personnes'  => $nb_personnes,
    'date_debut'    => $date_debut1,
    'date_fin'      => $date_fin1,
    'date_debut2'   => $date_debut2,
    'date_fin2'     => $date_fin2,
    'hebergement'   => $heberg1,
    'hebergement2'  => $heberg2,
    'restauration'  => $restau1,
    'restauration2' => $restau2,
    'activites'     => $activ1,
    'activites2'    => $activ2,
    'transport'     => $transp1,
    'transport2'    => $transp2,
    'transport3'    => $transp3,
]));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Récapitulatif Voyage</title>
  <link rel="stylesheet" href="../style/nav_footer.css">
  <link rel="stylesheet" href="../style/recapitulatif.css">
</head>
<body>
<?php include("navbar.php"); ?>
<main class="meilleure-plans-wrapper">

          <!-- Bannière -->
          <section class="hero" style="    background-image: url('<?= e($voyage['image']) ?>'),
                                url('<?= e($voyage['image2']) ?>');
              background-position: left top, right top;
              background-size: 50% 100%, 50% 100%;
              background-repeat: no-repeat, no-repeat;">

            <div class="overlay">
              <h1>Récapitulatif du voyage de <span><?= e($voyage['titre']) ?></span> et <span><?= e($voyage['titre2']) ?></span> !</h1>
            </div>
          </section>

    <div class="form-section">
        <label for="nb_personnes">Nombre de personnes pour le voyage :</label>
        <input type="number" name="nb_personnes" id="nb_personnes"                          readonly
             class="input-date-texte" value="<?= e($nb_personnes) ?>" step="1">
    </div>

    
  <div class="dual-step-container">

    <div class="dual-step">

                <div class="form-section">

                    <div class="bloc-dates">
                      <label>Date de début du voyage de l'étape 1 du voyage:</label>
                      <input type="date"
                             readonly
                             class="input-date-texte"
                             value="<?= (date('Y-m-d', strtotime($date_debut1))) ?>">
                    </div>

                    <div class="bloc-dates">
                      <label>Date de fin de l'étape 1 du voyage :</label>
                      <input type="date"
                             readonly
                             class="input-date-texte"
                             value="<?= (date('Y-m-d', strtotime($date_fin1))) ?>">
                    </div>

        </div>

        
          <div class="form-section">
        <h2>Hébergement pour <?= e($voyage['titre']) ?></h2>
         <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['hebergements'] as $o) if($o['label']===$heberg1) echo $o['image']; ?>" alt>
          <span><?= e($heberg1) ?> - <?= e($prix_heberg1) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
        </div>
      
      <div class="form-section">
        <h2>Restauration pour <?= e($voyage['titre']) ?></h2>
         <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['restaurations'] as $o) if($o['label']===$restau1) echo $o['image']; ?>" alt>
          <span><?= e($restau1) ?> - <?= e($prix_restau1) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
        </div>
      
      <div class="form-section">
        <h2>Activités pour <?= e($voyage['titre']) ?></h2>
        <div class="recap-cards">
        <?php foreach($activ1 as $a): ?>
          <?php foreach($voyage['activites'] as $o) if($o['label']===$a): ?>
            <label class="un-carré-info inclus">
              <img src="<?= e($o['image']) ?>" alt>
              <span><?= e($a) ?> - <?= $o['prix']*$nb_personnes ?> € pour <?= e($nb_personnes) ?> personnes</span>
            </label>
          <?php endif; endforeach; ?>
      </div>
        </div>
      
      <div class="form-section">
        <h2>Transport pour <?= e($voyage['titre']) ?></h2>
        <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['transports'] as $o) if($o['label']===$transp1) echo $o['image']; ?>" alt>
          <span><?= e($transp1) ?> - <?= e($prix_transp1) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
    </div>
       </div>
    <!-- Colonne 2 -->
    <div class="dual-step">

        <div class="form-section">

            <div class="bloc-dates">
              <lo>Date de début de l'étape 2 du voyage :</lo>
              <input type="date"
                     readonly
                     class="input-date-texte"
                     value="<?= (date('Y-m-d', strtotime($date_debut2))) ?>">
            </div>

            <div class="bloc-dates">
              <lo>Date de fin de l'étape 2 du voyage :</lo>
              <input type="date"
                     readonly
                     class="input-date-texte"
                     value="<?= (date('Y-m-d', strtotime($date_fin2))) ?>">
            </div>

</div>
        
      <div class="form-section">
        <h2>Hébergement pour <?= e($voyage['titre2']) ?></h2>
        <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['hebergements2'] as $o) if($o['label2']===$heberg2) echo $o['image2']; ?>" alt>
          <span><?= e($heberg2) ?> - <?= e($prix_heberg2) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
      </div>


      
      <div class="form-section">
        <h2>Restauration pour <?= e($voyage['titre2']) ?></h2>
           <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['restaurations2'] as $o) if($o['label2']===$restau2) echo $o['image2']; ?>" alt>
          <span><?= e($restau2) ?> - <?= e($prix_restau2) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
      </div>
      
      <div class="form-section">
        <h2>Activités pour <?= e($voyage['titre2']) ?></h2>
           <div class="recap-cards">
        <?php foreach($activ2 as $a): ?>
          <?php foreach($voyage['activites2'] as $o) if($o['label2']===$a): ?>
            <label class="un-carré-info inclus">
              <img src="<?= e($o['image2']) ?>" alt>
              <span><?= e($a) ?> - <?= $o['prix2']*$nb_personnes ?> € pour <?= e($nb_personnes) ?> personnes</span>
            </label>
          <?php endif; endforeach; ?>
      </div>
      </div>
      
      <div class="form-section">
        <h2>Transport pour <?= e($voyage['titre2']) ?></h2>
           <div class="recap-cards">
        <label class="un-carré-info inclus">
          <img src="<?php foreach($voyage['transports2'] as $o) if($o['label2']===$transp2) echo $o['image2']; ?>" alt>
          <span><?= e($transp2) ?> - <?= e($prix_transp2) ?> € pour <?= e($nb_personnes) ?> personnes</span>
        </label>
      </div>
    </div>
    </div>
  </div>

        <div class="form-section">
          <h2>Mode de transport pour passer à la prochaine étape : <?= e($voyage['titre2']) ?></h2>
             <div class="recap-cards">
          <label class="un-carré-info inclus">
            <img src="<?php foreach($voyage['transports3'] as $o) if($o['label3']===$transp3) echo $o['image3']; ?>" alt>
            <span><?= e($transp3) ?> - <?= e($prix_transp3) ?> € pour <?= e($nb_personnes) ?> personnes</span>
          </label>
        </div>
      </div>
  </div>
      </div>
</div>
      
      
    <h2 style="text-align:center;">Prix total : <?= e($prix_total) ?> €</p></h2>

  <div style="text-align:center;margin:2rem;">
    <form action="detail_voyage.php" method="GET" style="display:inline-block;margin-right:1rem;">
      <input type="hidden" name="id" value="<?= e($id) ?>">
      <button class="boutton-recherche">Modifier</button>
    </form>
    <form action="paiement.php" method="POST" style="display:inline-block;">
      <input type="hidden" name="id"            value="<?= e($id) ?>">
          <input type="hidden" name="titre"            value="<?= e($voyage['titre']) ?>">
          <input type="hidden" name="titre2"            value="<?= e($voyage['titre2']) ?>">
              <input type="hidden" name="image"            value="<?= e($voyage['image']) ?>">
      <input type="hidden" name="nb_personnes"   value="<?= e($nb_personnes) ?>">
      <input type="hidden" name="date_debut"     value="<?= e($date_debut1) ?>">
      <input type="hidden" name="date_fin"       value="<?= e($date_fin1) ?>">
      <input type="hidden" name="date_debut2"    value="<?= e($date_debut2) ?>">
      <input type="hidden" name="date_fin2"      value="<?= e($date_fin2) ?>">
      <input type="hidden" name="hebergement"    value="<?= e($heberg1) ?>">
      <input type="hidden" name="restauration"   value="<?= e($restau1) ?>">
      <input type="hidden" name="transport"      value="<?= e($transp1) ?>">
      <input type="hidden" name="hebergement2"   value="<?= e($heberg2) ?>">
      <input type="hidden" name="restauration2"  value="<?= e($restau2) ?>">
      <input type="hidden" name="transport2"     value="<?= e($transp2) ?>">
      <input type="hidden" name="transport3"     value="<?= e($transp3) ?>">
      <?php foreach($activ1 as $a): ?><input type="hidden" name="activites[]"  value="<?= e($a) ?>"><?php endforeach; ?>
      <?php foreach($activ2 as $a): ?><input type="hidden" name="activites2[]" value="<?= e($a) ?>"><?php endforeach; ?>
      <button class="boutton-recherche">Confirmer &amp; Payer</button>
    </form>
  </div>

</main>
<?php include("footer.php"); ?>
</body>
</html>

