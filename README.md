# DeepDive

Site d'agence de voyages de plongée : recherche de séjours, personnalisation, panier et paiement simulé.

*Dive travel agency website in PHP and JavaScript, later reviewed and hardened for security.*

**Projet d'équipe (4 personnes), CY Tech, 2024-2025** · PHP · JavaScript · HTML/CSS · JSON

## Fonctionnalités

- Recherche par destination et par dates, tri des résultats
- Séjours en deux étapes : hébergement, repas, activités, transport
- Prix mis à jour en direct dans la page, puis recalculé par le serveur
- Comptes clients, panier, historique des réservations
- Paiement par CYBank, la banque fictive de l'école

## Lancer le site

Il faut PHP 8.

```sh
php -S localhost:8000
```

Ouvrir ensuite <http://localhost:8000/php/index.php>.

Comptes de démonstration, à usage local (mot de passe `Demo1361plongee`) :

| Compte | Rôle |
|---|---|
| `client@deepdive.example` | client |
| `admin@deepdive.example` | administrateur |
| `suspendu@deepdive.example` | compte suspendu |

## Sécurité

Le code a été relu après le projet. Failles trouvées et corrigées :

| Faille | Correction |
|---|---|
| Un client pouvait se donner le rôle administrateur en modifiant son profil | Liste blanche des champs modifiables |
| Le prix à payer venait d'un champ caché du navigateur | Prix recalculé par le serveur (`tarification.php`) |
| N'importe qui pouvait lire une commande avec son numéro | Vérification du propriétaire |
| Le contenu saisi était affiché tel quel (XSS) | Échappement HTML (`securite.php`) |
| Une réponse de paiement n'était pas liée à la commande | Transaction et montant comparés à la session |
| Identifiant de session placé dans une URL, et conservé à la connexion | Retiré de l'URL, renouvelé à la connexion |
| Un compte suspendu pouvait se connecter | Contrôle à la connexion |
| Fichiers de données téléchargeables | Accès bloqué sous Apache (`json/.htaccess`) |

### Limites connues

- Pas de jeton anti-CSRF ni de limite d'essais à la connexion.
- Les données sont dans des fichiers JSON : pas adapté à plusieurs écritures en même temps.
- Le serveur `php -S` ignore `.htaccess` : à réserver au développement.
- Les boutons « VIP » et « Bannir » de l'administration sont une simulation.
- La signature MD5 du paiement est imposée par CYBank.

## Organisation

```
php/      pages, tarification et fonctions de sécurité
js/       scripts des pages
style/    feuilles de style et images
json/     données (comptes fictifs, voyages, commandes)
docs/     rapports et direction artistique
```

## Équipe

Mathieu Nguyen, Lucien Boyer, Marc-Antoine Abale, Ayman Ghomari.

Mathieu : accueil, navigation, pied de page, page « À propos » et conception visuelle.
