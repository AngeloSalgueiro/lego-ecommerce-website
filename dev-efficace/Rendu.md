---
title: "SAE301 - Développement d'une application"
subtitle: "R3.02 - algos corrects efficaces"
author: "Chianti GALLY, Andy MÉTHION, Pacôme MORICEAU-MOINARD, Matys RACAPÉ, Angelo SALGUEIRO-FRÉMONT"
---

Contexte: Nous sommes une entreprise de développement qui travaille sur le projet de conception de développement d’un
site type e-commerce de vente de Legos.

# 1. Mise en place de méthodes pour montrer que l’application est correcte

## Fonctionnalité : Authentification d’un utilisateur

Fichier: LoginController.php
Description : Permet à un utilisateur existant de se connecter à son espace personnel.
- L’utilisateur possède un compte enregistré en base de données
- L’adresse email respecte le format d’une adresse email standard.
- Le mot de passe :
- contient entre 8 et 64 caractères
- contient au moins :
- une minuscule
- une majuscule
- un chiffre
- un caractère spécial
Ces préconditions sont explicitement vérifiées par les règles de validation suivantes :

```php
$rules = [
 	'email' => 'valid_email|required',
 	'password' => 'min_length[8]|max_length[64]|regex_match[(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*\W)]|	required',
];
if (!$this->validateData($data, $rules)) {
	return $this->index();
}
```

Cela garantit que la fonctionnalité n’est utilisée que dans un contexte valide, ce qui contribue à la correction de
l’algorithme.

### Résultat attendu :

    - Si les identifiants sont valides :
        - ouverture de session sécurisée
        - redirection vers /account
    - Sinon :
        - retour à la page précédente
        - affichage d’un message d’erreur

Assertion(s) dans le code:

`assert($this->validateData($data, $rules));`

## Fonctionnalité : Accès à l’espace personnel de l’utilisateur

Fichier: AccountController.php
Description : Cette fonctionnalité permet à un utilisateur authentifié d’accéder à son espace personnel et de consulter
ses informations de compte.
Préconditions d’utilisation
Pour que la fonctionnalité soit utilisée correctement, les conditions suivantes doivent être respectées :
- une session utilisateur active existe ;
- l’utilisateur est authentifié ;
- l’identifiant de l’utilisateur (userId) est présent en session ;
- l’identifiant correspond à un utilisateur existant en base de données.
Ces préconditions sont vérifiées au début de la méthode par les contrôles suivants :

```php
$session = session();

if (!$session->get('isLoggedIn')) {
    return redirect()->to('/login');
}

$userModel = model("UserModel");
$userData = $userModel->find($session->get('userId'));

if (!$userData) {
    session()->destroy();
    return redirect()->to('/login');
}
```

Ces vérifications empêchent l’accès à la fonctionnalité en l’absence de session valide ou en cas d’incohérence des
données de session, ce qui garantit une utilisation correcte de l’algorithme.

### Résultat attendu :

    - Si les préconditions sont respectées :
        - les informations de l’utilisateur sont récupérées depuis la base de données ;
        - les données sont transmises à la vue account ;
        - la page « Account » est affichée.
    - Si les préconditions ne sont pas respectées :
        - l’utilisateur est redirigé vers la page de connexion (/login) ;
        - la session est invalidée afin d’éviter toute incohérence.

Assertions et vérification de la correction
Assertion(s) dans le code :
`assert($session->get('isLoggedIn')); assert($userData !== null);`

## Fonctionnalité : Accès à la page produit.

Fichier: ProductController.php
Description : Cette fonctionnalité permet de récupérer un produit à partir de son « slug » et de le renvoyer vers la
vue. Préconditions d’utilisation
Pour que la fonctionnalité soit utilisée correctement, les conditions suivantes doivent être respectées :

- Il faut que le slug soit lié à un produit en base de données ;
Ces préconditions sont vérifiées au début de la méthode par les contrôles suivants :

```php
$productModel = model('ProductModel');
$product = $productModel->findBySlug($slug);

if ($product === null) {
	throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
}
```

Cette vérification empêche l’accès à la fonctionnalité en l’absence d’un slug lié à un produit en BD, ce qui garantit
une utilisation correcte de l’algorithme.

### Résultat attendu :

    - Si les préconditions sont respectées :
        - les informations du produit sont récupérées depuis la BD
        - les données sont transmises à la vue product ;
        - la page « Product » est affichée.
    - Si les préconditions ne sont pas respectées :
        - Une exception PageNotFoundException est levée ;

Assertions et vérification de la correction
Assertion(s) dans le code :
`assert($product != null) ;`

# 2. Montrer que l’application n’est pas coûteuse

## Traitement optimal des données (Normalisation 3NF)

L'architecture de la base de données a été conçue pour respecter la 3ème Forme Normale (3NF), ce qui réduit la
redondance des données et optimise l'espace de stockage ainsi que les temps de mise à jour.

- **Atomicité et Séparation** : Les entités principales telles que les Produits (`products`), les Utilisateurs (`users`)
  et les Commandes (`orders`) sont isolées dans leurs propres tables. Par exemple, les informations d'un utilisateur ne
  sont pas dupliquées dans chaque commande, mais référencées via une clé étrangère `user_id`.
- **Gestion des relations complexes** :
    - La table `sub_orders` agit comme une table de jointure pour la relation "Many-to-Many" entre les Commandes et les
      Produits. Cela permet de stocker la quantité pour chaque produit d'une commande sans répéter les informations du
      produit (prix, description) ni de la commande (date, client).
    - La table `product_images` permet de gérer un nombre variable d'images par produit sans violer la 1NF (pas de
      colonnes répétitives type image1, image2) et sans alourdir la table `products` avec des chemins d'accès inutiles
      pour les produits sans images.
- **Intégrité Référentielle** : Les migrations définissent explicitement des clés étrangères (`addForeignKey`) avec des
  politiques de suppression/mise à jour (`CASCADE`, `RESTRICT`). Cela délègue la vérification de l'intégrité au moteur
  de base de données, qui est beaucoup plus performant que des vérifications manuelles dans le code PHP.

## SGBD Choisi

L'application utilise **SQLite** (configuré via le driver `SQLite3` dans `data/CI4/app/Config/Database.php`). Ce choix
représente un compromis entre simplicité et performance :

- **Avantages (Lecture)** : En tant que moteur "In-Process", SQLite est très performant pour les opérations de lecture (
  affichage catalogue), car il évite la latence réseau d'un serveur de base de données séparé.
- **Indexation** : Les migrations mettent en place des index sur les champs essentiels (`slug`, `id`). Cela permet à
  l'application de trouver directement les données sans avoir besoin de parcourir toute la base, garantissant une
  navigation fluide.
- **Limitations (Écriture & I/O)** : Bien que le stockage en fichier unique simplifie la gestion, il impose des
  contraintes I/O. SQLite gère moins bien la haute concurrence en écriture qu'un SGBD serveur comme MySQL. Pour un site
  à très fort trafic transactionnel, cette architecture pourrait nécessiter une migration vers un système plus robuste.

## Procédures Ad Hoc et Optimisations Logicielles

Le développement s'appuie sur les capacités du framework CodeIgniter 4 pour minimiser les coûts d'exécution :

- **Requêtes Jointes Optimisées** : Dans le `ProductController`, la récupération des avis (`reviews`) utilise une
  jointure SQL (`JOIN users ON ...`) pour obtenir le nom de l'auteur de l'avis en même temps que le contenu. Cela évite
  le problème de performance "N+1", où une requête supplémentaire serait nécessaire pour chaque avis affiché.
- **Système de Pagination** : Au lieu d'afficher l'intégralité du catalogue simultanément, l'application utilise un
  système de pagination strict (affichant un maximum de 20 produits par page). Cela permet de faire défiler les produits
  progressivement, garantissant que la consommation mémoire et le temps de génération de la page restent faibles et
  constants, quel que soit le nombre total de références en base.
- **Abstraction via les Modèles** : L'utilisation de classes `Model` (ex: `ProductModel`) permet de centraliser et
  d'optimiser les requêtes SQL (préparation des requêtes), assurant une exécution rapide et sécurisée.

## Performance du site et optimisation restante à faire

Premièrement nous nous sommes intéressés à la rapidité et à l'efficacité d'affichage du site niveau client.

Pour ce faire nous avons procédé de deux manières :

- Sur une machine classique, en activant la vue développeur sur Firefox/Chrome sur l'onglet réseau.
- Avec PageSpeed Insights, de Google, pour avoir une analyse approfondie en testant plusieurs cas.

De plus, le mode debug de CodeIgniter 4 indique un temps de rendu PHP vers HTML d'environ 20 ms.

### Sur une machine classique, dans le navigateur

Dans le navigateur nous avons fait "CTRL+SHIFT+I" pour ouvrir les outils de développement, nous avons alors une vue
s'ouvrant nous permettant de voir la structure du site et autres fonctionnalités, nous allons sur l'onglet "Réseau".

![img/outils_dev.png](img/outils_dev.png)

Une fois sur l'onglet réseau nous désactivons le cache :

![img/onglet_reseau_1.png](img/onglet_reseau_1.png)

Maintenant que le cache est désactivé nous pouvons actualiser la page afin de voir l'ensemble des requêtes et du
trafic :

![img/trafic.png](img/trafic.png)

Les requêtes sont affichées dans le temps, les premières en haut et les dernières en bas. Nous observons que les images
sont les requêtes qui prennent le plus de temps, en triant par la colonne de temps nous observons que le principal
problème est en lien avec les images non-produit : bannière, image de fond, illustration.

![img/delais_image.png](img/delais_image.png)

Ceci est dû au fait qu'elles ne sont pas au format WebP, optimisé pour le web et supportant une compression à perte ou
non, en effet les images PNG sont à compression sans perte et mal optimisées pour le web.

Étant donné que les images PNG, lourdes, monopolisent la bande passante, le reste des images qui sont optimisées
prennent donc plus de temps et de même avec le reste du site.

Il est cependant à noter que le test effectué est dépendant du matériel de la machine client ainsi que de sa connexion,
c'est pourquoi la deuxième méthode que nous avons utilisée pour tester le site est plus pertinente.

### Testons avec  PageSpeed Insights

Lien du rapport : https://pagespeed.web.dev/analysis/https-lego-skitou-fr/f2yrya6thj?hl=fr&form_factor=desktop

Premièrement PageSpeed nous fait un rapport sur deux plateformes : Smartphone et un Ordinateur classique, ceci est
intéressant car ces deux plateformes utilisent du matériel très différent et utilisent des connexions internet
différentes : 4G/5G, wifi, ethernet etc...

Nous allons observer d'abord le rapport pour bureau :

![img/pagespeed.png](img/pagespeed.png)
Avant de nous intéresser aux notes obtenues il est important de relever les conditions du test :

![img/info1.png](img/info1.png)

![img/info2.png](img/info2.png)

Le test émule un ordinateur avec une bande passante de 10Mb/s, soit 1Mo/s ce qui correspond à une connexion ADSL
classique.

Maintenant analysons les indices de performances :

Globalement les métriques sont bonnes et le site se charge rapidement avec un First Contentful Paint de 0.7 seconde,
indiquant que le premier contenu est affiché rapidement.

Le Largest Contentful Paint de 1.3 seconde montre que le contenu principal est chargé efficacement. Cependant, une
pénalisation est observée due à des images lourdes non optimisées au format WebP. Avec un Total Blocking Time de
seulement 10 ms, principalement dû au mode "debug" de CodeIgniter, le site reste très réactif aux interactions
utilisateur.

Le Cumulative Layout Shift de 0.066 souligne une bonne stabilité visuelle, évitant les déplacements inattendus de
contenu. Enfin, le Speed Index de 0.8 seconde confirme une expérience de chargement fluide et rapide pour les
utilisateurs.

PageSpeed nous donne les conseils suivants :

![img/stats.png](img/stats.png)

Ceci concorde avec nos premières observations dans Firefox.

### Analyse des performances après optimisation

Afin d'optimiser les images nous allons compresser les images restantes non WebP avec FFmpeg afin de les compresser au
format WebP avec une qualité de 70%.

On utilise la commande suivante pour itérer tous les fichiers .png du dossier courant :

```bash
for file in *.png; do ffmpeg -i "$file" -qscale 70 "${file%.png}.webp"; done
```

Suivi de :

```bash
find . -name "*.php" -type f -exec sed -i 's/\.png/\.webp/g' {} +
```

dans le dossier View pour remplacer les .png en .webp.

Nous allons aussi modifier les paramètres de configuration de CodeIgniter pour désactiver le mode debug.

---
Nous relançons l'onglet "Réseau" dans Firefox :

![img/firefox_apres_opti.png](img/firefox_apres_opti.png)

Nous observons une nette baisse au niveau des durées de chargement/transferts, on passe de +4s à 600ms et le reste des
images charge beaucoup plus vite qu'avant.

Il y a aussi moins de données totales transférées :

Avant :
![img/transf_avant.png](img/transf_avant.png)
Après:
![img/transf_après.png](img/transf_après.png)

Enfin relançons une analyse PageSpeed :

Lien de cette analyse : https://pagespeed.web.dev/analysis/https-lego-skitou-fr/vtdyn7vah2?hl=fr&form_factor=desktop

![img/pagespeed2.png](img/pagespeed2.png)

Nous voyons tout de suite une amélioration du score, de 96 à 99 pour un ordinateur avec une baisse du
`Largest Contentful Paint` de 1.3 à 0.7 seconde, ce qui correspond au rendu des images. Les autres métriques sont aussi
très légèrement plus basses dû à la désactivation du mode debug.

Il est à noter que les performances sont très similaires mais les temps sont un peu plus longs dû au matériel émulé (
voir le lien du rapport).

PageSpeed nous indique aussi des points d'amélioration, notamment en mettant une valeur de cache (côté navigateur) plus
élevée sur les images ainsi que sur le temps de chargement des ressources externes (css, polices, etc).

### Test de charge sur site avec JMeter

Nous avons vu l'efficacité du site, plus précisément de son rendu avec un seul client. Ici nous allons voir l'efficacité
et l'optimisation du site niveau serveur avec JMeter.

#### Contexte :

Le site étant conteneurisé via Docker/Podman, il est assez simple de le déployer sur serveur, pour les tests précédents
et suivants nous avons utilisé un VPS (Virtual Private Server) situé dans un datacenter au Royaume-Uni, il est équipé de
1 cœur CPU virtuel, de 1GB de RAM et de 8GB/s symétriques de bande passante avec un ping moyen de 10ms.

La machine exécutant JMeter possède une connexion de 1 Gb/s et un processeur AMD Ryzen 5 9600X avec 12 cœurs/24 threads
à 5.5 GHz.

Bien que nous configurations 50, 100, 500 et 1000 utilisateurs concurrents, en raison des limitations du processeur en
termes de threads, il est impossible d'avoir réellement 1000 utilisateurs en même temps, bien que JMeter crée bien 1000
threads.

Nous allons effectuer les tests sur la version "optimisée" du site.

#### Tests avec JMeter

Nous avons créé un test avec JMeter nous permettant d'afficher la plupart des pages globales du site ainsi que d'
afficher toutes les pages de chaque produit (~800-900 produits).

Pour lancer ce test (où  `Jusers` est le nombre d'utilisateurs à simuler) :

```bash
./jmeter -n -t charge.jmx -l results.jtl -Jusers=50 -Jhost=lego.skitou.fr
```

Nous allons commencer à 50 utilisateurs pour progressivement atteindre 1000.

#### Etat initial

![img/etat_avant_test.png](img/etat_avant_test.png)

Le serveur à vide, après lancement consomme ~18MB de RAM pour pratiquement 0% CPU.

#### Résultats pour les tests de GET (lecture, pas de remplissage de formulaire) :

Pour 50 utilisateurs :

![img/test_50.png](img/test_50.png)

| Label            | Samples | FAIL | Error % | Average | Min | Max  | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|------------------|---------|------|---------|---------|-----|------|--------|----------|----------|----------|----------------|----------|------|
| Total            | 500     | 1    | 0.20%   | 62.47   | 38  | 1150 | 48.00  | 107.00   | 107.00   | 117.00   | 258.91         | 5.96     | 0.85 |
| GET Product Page | 500     | 1    | 0.20%   | 62.47   | 38  | 1150 | 48.00  | 107.00   | 107.00   | 117.00   | 258.91         | 5.96     | 0.85 |

Pour 100 utilisateurs :

![img/test_100.png](img/test_100.png)

| Label            | Samples | FAIL | Error % | Average | Min | Max  | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|------------------|---------|------|---------|---------|-----|------|--------|----------|----------|----------|----------------|----------|------|
| Total            | 1500    | 2    | 0.13%   | 64.39   | 38  | 1356 | 48.00  | 109.90   | 122.00   | 285.00   | 5.26           | 111.55   | 0.75 |
| GET Product Page | 1500    | 2    | 0.13%   | 64.39   | 38  | 1356 | 48.00  | 109.90   | 122.00   | 285.00   | 5.26           | 111.55   | 0.75 |

Pour 500 utilisateurs :

![img/test_500.png](img/test_500.png)

| Label            | Samples | FAIL | Error % | Average | Min | Max  | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|------------------|---------|------|---------|---------|-----|------|--------|----------|----------|----------|----------------|----------|------|
| Total            | 6500    | 9    | 0.14%   | 66.40   | 28  | 1477 | 48.00  | 111.00   | 126.00   | 352.97   | 7.43           | 157.53   | 1.05 |
| GET Product Page | 6500    | 9    | 0.14%   | 66.40   | 28  | 1477 | 48.00  | 111.00   | 126.00   | 352.97   | 7.43           | 157.53   | 1.05 |

Pour 1000 utilisateurs :

![img/test_1000.png](img/test_1000.png)

| Label            | Samples | FAIL | Error % | Average | Min | Max  | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|------------------|---------|------|---------|---------|-----|------|--------|----------|----------|----------|----------------|----------|------|
| Total            | 16500   | 23   | 0.14%   | 66.79   | 27  | 1477 | 48.00  | 111.00   | 127.00   | 359.99   | 8.15           | 172.75   | 1.15 |
| GET Product Page | 16500   | 23   | 0.14%   | 66.79   | 27  | 1477 | 48.00  | 111.00   | 127.00   | 359.99   | 8.15           | 172.75   | 1.15 |

Le test de charge effectué avec JMeter sur le site conteneurisé a démontré une excellente stabilité et performance.
Malgré l'augmentation progressive du nombre d'utilisateurs de 50 à 1000, le serveur a maintenu un taux d'erreur très
bas (autour de 0.14%) et un temps de réponse moyen relativement stable (environ 66 ms). Cela indique que le site est
bien optimisé et capable de gérer une charge importante sans dégradation significative des performances. Les ressources
du serveur, bien que limitées, semblent suffisantes pour gérer la charge testée. Il reste aux alentours des 20% CPU et
plafonne vers 35-40MB de RAM. Les entrées sorties restent correctes par client qui sont de quelques dizaines de KB (le
graphique représente un accumulé).

Cependant, il est important de noter que les performances de la base de données pourraient être encore améliorées avec
l'implémentation d'un système de caching. Le caching est une technique qui consiste à stocker des copies de données
fréquemment utilisées dans un emplacement temporaire pour réduire le temps d'accès aux données. Cela pourrait réduire
encore davantage les temps de réponse et les taux d'erreur, surtout pour les requêtes fréquentes comme l'affichage des
pages de produits.

#### Résultats pour les tests de POST (écriture sur DB) :

Ce coup-ci, nous allons écrire des données sur la base de données en créant une certaine quantité d'utilisateurs sur la
page d'enregistrement.

Lancement du script JMeter pour le post

```bash
./jmeter -n -t charge.jmx -l results.jtl -Jusers=50 -Jhost=lego.skitou.fr
```

Pour 50 utilisateurs :

![img/test_post__50.png](img/test_post_50.png)

| Label             | Samples | FAIL | Error % | Average | Min | Max | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|-------------------|---------|------|---------|---------|-----|-----|--------|----------|----------|----------|----------------|----------|------|
| Total             | 100     | 50   | 50.00%  | 248.32  | 75  | 794 | 302.00 | 540.60   | 610.45   | 793.90   | 1.90           | 3.76     | 0.58 |
| GET Page Register | 50      | 0    | 0.00%   | 89.86   | 75  | 323 | 86.00  | 95.00    | 97.35    | 323.00   | 0.99           | 3.51     | 0.12 |
| POST Register     | 50      | 50   | 100.00% | 406.78  | 301 | 794 | 330.00 | 609.90   | 729.00   | 794.00   | 1.01           | 0.40     | 0.50 |

Pour 100 utilisateurs :

![img/test_post__100.png](img/test_post_100.png)

| Label             | Samples | FAIL | Error % | Average | Min | Max | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|-------------------|---------|------|---------|---------|-----|-----|--------|----------|----------|----------|----------------|----------|------|
| Total             | 300     | 150  | 50.00%  | 236.42  | 75  | 794 | 280.50 | 459.40   | 556.85   | 749.34   | 1.25           | 2.47     | 0.38 |
| GET Page Register | 150     | 0    | 0.00%   | 87.87   | 75  | 323 | 85.00  | 96.00    | 99.00    | 258.74   | 0.63           | 2.24     | 0.08 |
| POST Register     | 150     | 150  | 100.00% | 384.97  | 280 | 794 | 329.00 | 556.70   | 607.15   | 788.90   | 0.63           | 0.25     | 0.31 |

Pour 500 utilisateurs :

![img/test_post__500.png](img/test_post_500.png)

| Label             | Samples | FAIL | Error % | Average | Min | Max | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|-------------------|---------|------|---------|---------|-----|-----|--------|----------|----------|----------|----------------|----------|------|
| Total             | 1300    | 650  | 50.00%  | 236.87  | 74  | 933 | 275.50 | 480.90   | 560.85   | 749.82   | 1.60           | 3.15     | 0.49 |
| GET Page Register | 650     | 0    | 0.00%   | 89.22   | 74  | 400 | 84.00  | 97.90    | 107.45   | 212.94   | 0.80           | 2.84     | 0.10 |
| POST Register     | 650     | 650  | 100.00% | 384.51  | 272 | 933 | 323.00 | 560.70   | 628.90   | 811.64   | 0.80           | 0.32     | 0.39 |

Pour 1000 utilisateurs :

![img/test_post_1000.png](img/test_post_1000.png)

| Label             | Samples | FAIL | Error % | Average | Min | Max  | Median | 90th pct | 95th pct | 99th pct | Transactions/s | Received | Sent |
|-------------------|---------|------|---------|---------|-----|------|--------|----------|----------|----------|----------------|----------|------|
| Total             | 3300    | 1650 | 50.00%  | 232.99  | 72  | 1487 | 274.00 | 456.90   | 550.00   | 741.98   | 1.71           | 3.38     | 0.53 |
| GET Page Register | 1650    | 0    | 0.00%   | 90.59   | 72  | 1175 | 84.00  | 100.00   | 109.00   | 212.94   | 0.86           | 3.04     | 0.10 |
| POST Register     | 1650    | 1650 | 100.00% | 375.39  | 267 | 1487 | 319.00 | 549.00   | 621.00   | 795.96   | 0.86           | 0.34     | 0.42 |

Il semblerait que le script JMeter n'ait pas très bien marché pour faire les requêtes POST de manière valide pour le
serveur mais cela permet tout de même de tester la charge dessus, notamment en écriture. La charge sur le CPU parais
constante aux alentours de 60% avec des pics à 80-90% et l'utilisation de la mémoire RAM parais constante par rapport
aux tests précédents avec uniquement GET. Les Post sont tout de même traité par la base de donnée, ce qui explique les
fort pique d'écriture.

### Mise à l'échelle et évolution

Pour envisager le passage à l'échelle (scaling) du site et absorber un trafic plus conséquent, plusieurs axes
d'amélioration sont à privilégier. D'un point de vue infrastructure, l'augmentation du nombre de cœurs CPU alloués au
conteneur permettrait de paralléliser davantage le traitement des requêtes et d'éviter la saturation processeur
observée (pics à 90%) lors des tests de charge en écriture.

Au niveau de l'architecture logicielle, la migration de SQLite vers un système de gestion de base de données comme
MySQL (ou PostgreSQL) est devenue nécessaire. Contrairement à SQLite qui repose sur un fichier unique et peut bloquer
les opérations lors d'accès concurrents, MySQL est conçu pour gérer efficacement de multiples connexions simultanées,
soulageant ainsi le système lors des opérations intensives de lecture et d'écriture.

Enfin, pour que cette transition soit performante, il est impératif de maintenir la base de données au plus proche du
serveur web. Celle-ci devrait être hébergée soit sur la même machine (via un réseau de conteneurs interne), soit sur le
même réseau local à très haut débit. Cette proximité est cruciale pour réduire la latence réseau (ping) à son minimum,
garantissant ainsi des délais d'accès aux données et de traitement des requêtes les plus courts possible.

### Hébergement

Pour l'hébergement, un VPS avec au moins 2 cœurs de processeur et au moins 1 Go de mémoire serait nécessaire. Un VPS
avec ces spécifications serait idéal pour un trafic relativement faible comme le nôtre.

Pour plus de trafic, les offres classiques offrent des spécifications intéressantes avec au moins 4 cœurs et 4 ou 8 Go
de RAM. Un stockage moyen, généralement compris entre 20 et 50 Go, est souvent suffisant pour ces types de projets.

Il est également important de choisir un hébergeur qui permet une mise à niveau facile des ressources pour absorber une
augmentation de trafic ou des besoins en calcul plus importants.