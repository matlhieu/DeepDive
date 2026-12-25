<?php
/**
 * Calcul du prix d'un voyage, toujours fait côté serveur.
 *
 * Le prix ne doit jamais venir du navigateur : un champ caché se modifie
 * en quelques secondes avec les outils de développement.
 */

function calc_nuits($d1, $d2)
{
    $t1 = strtotime($d1);
    $t2 = strtotime($d2);
    if (!$t1 || !$t2 || $t2 <= $t1) return 1;
    return max(1, ceil(($t2 - $t1) / 86400));
}

/** Prix unitaire de l'option choisie, ou 0 si elle n'existe pas dans le catalogue. */
function prix_option(array $options, $choix, string $suffixe = '')
{
    foreach ($options as $o) {
        if ($o['label' . $suffixe] === $choix) {
            return $o['prix' . $suffixe];
        }
    }
    return 0;
}

/** Une voiture compte pour 5 personnes, les autres transports sont par personne. */
function prix_transport(array $options, $choix, int $personnes, $jours, string $suffixe = '')
{
    $unites = stripos((string) $choix, 'voiture') !== false ? ceil($personnes / 5) : $personnes;
    return prix_option($options, $choix, $suffixe) * $unites * $jours;
}

function prix_activites(array $options, array $choix, int $personnes, string $suffixe = '')
{
    $total = 0;
    foreach (array_unique($choix) as $activite) {
        $total += prix_option($options, $activite, $suffixe) * $personnes;
    }
    return $total;
}

/** Détail des prix par étape, et prix total. */
function calculer_tarifs(array $voyage, array $c): array
{
    $p = $c['nb_personnes'];
    $nuits1 = calc_nuits($c['date_debut'], $c['date_fin']);
    $nuits2 = calc_nuits($c['date_debut2'], $c['date_fin2']);

    $prix = [
        'prix_heberg1' => prix_option($voyage['hebergements'], $c['hebergement']) * ceil($p / 2) * $nuits1,
        'prix_restau1' => prix_option($voyage['restaurations'], $c['restauration']) * $p * ($nuits1 + 1),
        'prix_activ1'  => prix_activites($voyage['activites'], $c['activites'], $p),
        'prix_transp1' => prix_transport($voyage['transports'], $c['transport'], $p, $nuits1 + 1),
        'prix_heberg2' => prix_option($voyage['hebergements2'], $c['hebergement2'], '2') * ceil($p / 2) * $nuits2,
        'prix_restau2' => prix_option($voyage['restaurations2'], $c['restauration2'], '2') * $p * ($nuits2 + 1),
        'prix_activ2'  => prix_activites($voyage['activites2'], $c['activites2'], $p, '2'),
        'prix_transp2' => prix_transport($voyage['transports2'], $c['transport2'], $p, $nuits2 + 1, '2'),
        'prix_transp3' => prix_option($voyage['transports3'], $c['transport3'], '3') * $p,
    ];
    $prix['prix_total'] = array_sum($prix);
    return $prix;
}
