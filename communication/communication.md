# Informations de l'entreprise

### Nom de l'entreprise : LEGO

### Logo :
![image](lego.png)

### Slogan :
Seul le meilleur est assez bien

### Ligne directrice : 
Chacune de nos briques sont compatibles, pour permettre à nos clients de construire absolument chacun de leurs souhaits.

Elles sont de plus assez solide pour ne jamais changer de forme, leur garantissant une durabilité permettant de construire et reconstruire toutes les créations du consommateur à volonté.

### Discours :

#### Pourquoi ?
Solidité et qualité des pièces.  
Promesse inchangée depuis des années afin de donner confiance au consommateur.  
Matériaux écologiques des briques pour respecter la nature.  
Possibilité de construire ce que le manuel propose aussi bien que ce que vous voulez.  

#### Comment ?
Briques en ressources écologiques.  
Matériaux tous compatibles.  
Possibilitées de créations infinies.  
Collaborations avec des licenses connues / reconnues.  
Garantie de qualité et de rigueur.  
Proposer une expérience familliale, ludique et enrichissante tant bien mentalement que physiquement.

#### Quoi ?
LEGO vend des sets de briques. Certains sets ont pour objectif de donner un résultat prévu dans le manuel vendu avec le set, tandis que d'autres ont pour objectif de permettre à l'acheteur de construire au gré de ses désirs.  

En termes de production, LEGO priorise la qualité, et chaque brique avec le moindre défaut de conception doit être jeté.

#### Qui ? 
Les jeunes enfants (4 ans à 12 ans)  
Les familles  
Les parents de jeunes enfants (les enfants n'ayant pas nécessairement le budget)  
Les collectionneurs  
Les fans de licenses (Star Wars, Harry Potter, Marvel, etc...)  
Les créatifs

#### Où ?
Billbund. 

L'adresse n'a pas changé et ne changera pas, il n'y a qu'une seule usine LEGO localisée à Billund, au Danemark, où l'entreprise a été fondée par Ole Kirk Kristiansen. Ce choix est un gage de qualité et de rigueur, puisque l'entreprise peut ainsi contrôler l'intégralité du processus de fabrication, et garantir que chaque brique respecte les standards de qualité rigoureux de la marque LEGO.

#### Quand ?
Les produits sont disponibles, accessibles aussi bien en magasins qu'en ligne, via des plateformes comme notre site où vous pourrez trouver toutes les créations de nos diverses gammes.

---
# Architecture du site

### Pages : 
- Accueil
- Catalogue
- Page Produit (pour chacun de nos produits)
- Panier
- Paiement
- Connexion / Inscription
- Profil Utilisateur
- Contact
- À propos

Cette structure, simple et efficace, garantit une navigabilité optimale par la réduction du nombre de pages accessibles, en s'assurant que toutes les informations importantes sont accessibles en un minimum de clics et que l'ensemble des pages est très interconnecté pour fluidifier la navigation.

### Fonctionnalités Utilisateur : 

#### Connexion / Inscription
Depuis le header, en cliquant sur l'icône de profil, un utilisateur non-authentifié sera redirigé vers la page de connexion / inscription, où il pourra soit se connecter à son compte existant, soit créer un nouveau compte utilisateur en renseignant les informations nécessaires.  
Si l'utilisateur est déjà authentifié, il sera redirigé vers son profil utilisateur.

#### Modification du profil utilisateur
Le profil d'un client est paramétrable par ce dernier, et il peut choisir de modifier ses informations personnelles telles que son nom, son adresse email, son adresse de livraison, son numéro de téléphone, etc...  
Tous les champs ne sont pas renseignés par défaut, et l'utilisateur peut choisir de ne modifier que les champs qu'il souhaite mettre à jour.  
De plus, il est possible de supprimer une information inscrite sur le profil, ou bien même directement supprimer le compte utilisateur, ce qui supprimera toutes les données personnelles de l'utilisateur de la base de données.

#### Ajout de favoris
Depuis la page d'accueil, le catalogue ou bien la page d'un produit, si vous observez une icône en forme de coeur, vous pourrez cliquer dessus pour ajouter le produit aux favoris de votre compte utilisateur.  
Il est aussi possible de retirer un produit des favoris en cliquant à nouveau sur l'icône en forme de coeur.  
Les favoris sont accessibles depuis le profil utilisateur, où une liste de tous les produits favoris est affichée.  
Pour intégrer un produit à sa liste de favoris ou simplement accéder à la page, il est cependant nécessaire d'être connecté, de sorte que les favoris soient associés à un compte utilisateur.

#### Ajout au panier
Similaire à la fonction d'ajout aux favoris, depuis la page d'accueil, le catalogue ou bien la page d'un produit, si vous observez une icône en forme de caddie, vous pourrez cliquer dessus pour ajouter le produit à votre panier.  
Il est encore une fois possible de retirer un produit du panier en cliquant à nouveau sur l'icône en forme de caddie.  
Les produits ajoutés au panier sont accessibles depuis l'icône de caddie dans le header, où une liste de tous les produits ajoutés est affichée, avec la possibilité de modifier les quantités ou de retirer des produits du panier.  
Encore une fois, pour intégrer un produit à son panier ou simplement accéder à la page, il est nécessaire d'être connecté, de sorte que le panier soit associé à un compte utilisateur.

#### Paiement du panier
Depuis la page du panier, en cliquant sur le bouton "Procéder au paiement", le client sera redirigé vers la page de paiement, où il pourra renseigner ses informations de facturation et de paiement.  
Si ces informations sont déjà enregistrées dans son profil utilisateur, elles seront pré-remplies pour faciliter le processus de paiement.  
Le processus de paiement se déroule en 3 étapes : informations de facturation, informations de paiement, confirmation de la commande.  
Une fois le paiement effectué, le stock des produits achetés sera automatiquement décrémenté. Il est par ailleurs impossible d'acheter plus de produits qu'il n'en reste disponible à la vente.

#### Recherche de produits
Dans le header, un champ de recherche est disponible pour permettre à l'utilisateur de rechercher un produit spécifique dans le catalogue.  
Il suffit d'entrer un mot-clé présent dans le nom du/des produits recherchés, et une liste de résultats correspondants sera affichée.  
Cette fonctionnalité vous redirige vers la page du catalogue, avec un filtre correspondant à votre recherche sur le nom des produits.  
Cette fonctionnalité est accessible à tous les utilisateurs, qu'ils soient connectés ou non, afin de faciliter la découverte des produits et donc motiver à créer un compte pour acheter, placer en favoris ou sauvegarder des produits dans le panier.

### Fonctionnalités Utilisateur : 
*Les fonctionnalités ci-dessous sont accessibles uniquement aux administrateurs du site, et permettent de gérer l'intégralité du catalogue de produits et des utilisateurs.  
Les fonctionnalités utilisateurs restent accessibles aux administrateurs.*

#### Gestion des produits (ajout, modification, suppression)
Il est tout d'abord possible d'ajouter un nouveau produit au catalogue, en renseignant toutes les informations nécessaires telles que le nom, la description, le prix, la catégorie, les images, le stock initial, etc...  
Il est aussi possible de modifier un produit existant, en mettant à jour ses informations ou en changeant ses images. Il n'est pas nécessaire pour modifier un produit de renseigner chacun de ses champs, seuls ceux à modifier doivent être renseignés et seront mis à jour en conséquence.  
Enfin, il est possible de supprimer un produit du catalogue, ce qui le rendra inaccessible aux utilisateurs. 

#### Gestion des utilisateurs (modification, suppression)
À la manière des produits, il est possible de modifier les informations d'un utilisateur, telles que son nom, son email, son adresse, etc...  
Il est aussi possible de supprimer un utilisateur, ce qui effacera ses données personnelles, à la manière d'un bannissement de notre plateforme de commerce si l'utilisateur ne respecte pas les conditions d'utilisation.  
Nous n'avons toutefois pas intégrer la possibilité de créer un compte, puisque l'inscription est accessible à tous les utilisateurs via la page d'inscription.

#### Gestion des stocks
Dernièrement, il est possible d'ajouter du stock à un produit existant, mais aussi de retirer du stock en cas de retour produit. Pour cela, une simple valeur est à renseigner dans le panneau d'administration, sur la ligne du produit concerné, et le stock sera mis à jour en conséquence.

---
# Documentation technique

### Backend
- **Framework** : CodeIgniter 4 (^4.0)
- **Langage serveur** : PHP 8.1+
- **Base de données** : MySQL avec MySQLi driver
- **Architecture** : MVC (Model-View-Controller)

### Frontend
- **Frameworks & Libraries** : Bootstrap, Tailwind CSS
- **Langage** : HTML5, JavaScript

### Hébergement & Infrastructure
- **Containerisation** : Docker (Dockerfile disponible)
- **Orchestration** : Docker Compose

## Modèles et Entités

L'application utilise une structure MVC complète avec les modèles suivants :

### Modèles de données
- **ProductModel** : Gestion des produits et catalogue
- **UserModel** : Gestion des comptes utilisateurs
- **CartModel** : Gestion du panier d'achat
- **OrderModel** : Gestion des commandes
- **SubOrderModel** : Gestion des sous-commandes
- **ReviewModel** : Gestion des avis clients
- **FavoriteModel** : Gestion des favoris utilisateur
- **CategoryModel** : Gestion des catégories de produits
- **ProductImageModel** : Gestion des images de produits
- **DiscountTypeModel** : Gestion des types de réductions
- **AdminModel** : Gestion des privilèges administrateur

### Entités associées
- User, Admin, Product, ProductImage, Order, SubOrder, Favorite, Review, Cart

### Données sensibles stockées en base
- **Informations utilisateur** : Prénom, nom, email, téléphone, adresse, code postal, ville, pays
- **Informations de paiement** : Numéro de carte (VARCHAR), mois d'expiration, année d'expiration
- **Informations de commande** : ID utilisateur, articles commandés avec quantités

## Contrôleurs

L'application dispose des contrôleurs suivants pour gérer les différentes fonctionnalités :

- **HomeController** : Page d'accueil
- **ProductController** : Affichage des produits et catalogue
- **CartController** : Gestion du panier
- **CheckoutController** : Processus de paiement en 3 étapes (informations, paiement, confirmation)
- **OrderController** : Gestion des commandes et historique
- **LoginController** : Authentification des utilisateurs
- **RegisterController** : Création de nouveaux comptes
- **AccountController** : Gestion du profil utilisateur avec suppression de compte anonymisée
- **FavoriteController** : Gestion des favoris
- **ReviewController** : Gestion des avis
- **AdminController** : Panneau d'administration
- **ContactController** : Formulaire de contact
- **AboutController** : Page à propos
- **InfoLivraisonController** : Gestion des adresses de livraison
- **RetourProduitController** : Gestion des retours de produits
- **StoreController** : Gestion du stock et magasin

## Fonctionnalités de sécurité et validation

### Validation des formulaires
- **Code postal** : Exactement 5 chiffres (regex: `^[0-9]{5}$`)
- **CVE** : Exactement 3 chiffres (regex: `^[0-9]{3}$`)
- **Numéro de carte** : Entre 16 et 19 chiffres avec espaces autorisés
- **Mois d'expiration** : Entre 1 et 12
- **Année d'expiration** : Exactement 4 chiffres

### Protection des données utilisateur
- **Anonymisation à la suppression** : Lors de la suppression de compte, les données personnelles sont anonymisées au lieu d'être supprimées
  - Prénom: "Anonyme", Nom: "Utilisateur"
  - Email remplacé par "anonyme-{timestamp}@deleted.local"
  - Toutes les informations sensibles (adresse, téléphone, paiement) sont effacées
  - Password remplacé par un hash aléatoire
  - Historique des commandes conservé à titre informatif

### Gestion du panier et du stock
- Vérification du stock disponible avant le paiement
- Redirection vers le panier si tous les produits sont en rupture de stock
- Décrémentation automatique du stock lors de la création de commande
- Protection contre les stocks négatifs (minimum 0)

## Système de Filtrage & Sécurité

L'application intègre un système de filtres pour la gestion des accès :

- **AuthFilter** : Vérifie l'authentification des utilisateurs pour les routes protégées
- **AdminFilter** : Vérifie les droits d'accès administrateur

Ces filtres garantissent que certaines routes et fonctionnalités ne sont accessibles que par les utilisateurs autorisés.

### Protection CSRF
- Tokens CSRF intégrés dans tous les formulaires POST
- Validation automatique des tokens par CodeIgniter 4

## Configuration et Gestion des Environnements

La configuration de l'application se fait via le fichier `.env` permettant de définir :

- L'environnement d'exécution (développement, production, test)
- L'URL de base de l'application
- Les paramètres de connexion à la base de données (hostname, database, username, password)
- Les ports de communication
- Les paramètres de sécurité (CSP, HTTPS)

## Flux de paiement

Le processus de paiement se déroule en 3 étapes :

1. **Informations de facturation** (GET `/checkout` → POST `/checkout/store-information`)
   - Collecte du pays, ville, adresse, code postal, téléphone
   - Validation et stockage en session

2. **Informations de paiement** (affichage du formulaire de paiement après étape 1)
   - Collecte du numéro de carte, date d'expiration, CVE
   - Option de sauvegarde des informations de paiement

3. **Confirmation** (POST `/checkout/store-payment` → GET `/checkout/confirmation`)
   - Création de la commande et des sous-commandes
   - Décrémentation du stock
   - Sauvegarde des informations de paiement si demandé
   - Vidage du panier
   - Affichage de la page de confirmation avec résumé de la commande



---
# Design du site web

## Palette de couleurs majoritaires :  

**`#FF383C`** - Un rouge clair mais saturé, captivant l'oeil et dirigeant le regard vers les principaux éléments d'intérêts, localisés dans le header.  

**`#7D2022`** - Un rouge foncé permettant par contraste de rendre plus visibles certains éléments comme un texte de couleur blanche, permettant plus de confort pour les yeux.  

**`#0156FF`** - Un bleu visible permettant, dans des couleurs plus officielles, sérieuses et professionnelles de montrer des étapes importantes, essentiellement les boutons lors de l'achat ou les filtres du catalogue.  

**`#FFFFFF`** - Un blanc éclatant, le plus blanc possible, qui contraste naturellement avec les textes noirs, et auquel l'utilisateur est habitué sur les pages web, garantissant l'accessibilité et donc la navigabilité du site, par la prise de repères de l'utilisateur.   

**`#000000`** - Un noir épais, le plus noir possible, exploité majoritairement par le texte car il s'oppose parfaitement au blanc du fond et dirige donc le regard. Il n'est utilisé que dans le texte pour éviter qu'un fond noir trop profond donne une sensation de poids ou de lourdeur aux composants du site dans lesquels le client aurait pu le trouver.  

**`#F5F7FF`** - Un second blanc, plus gris, qui permet de mettre en avant des détails importants du site web, par contraste léger avec le fond, donnant aussi bien une impression de relief et de profondeur qu'une impression de professionnalisme

## Palette de couleurs secondaires :

**`#FADEAA`** - Un jaune pastel qui accueille chaleureusement sur la page d'accueil du site, et qui attire l'oeil sur la section importante, celle des promotions, lorsque l'utilisateur navigue à travers la page en diagonale.  

**`#53535B`** - Un gris plus sombre, mettant en avant le texte et donc les informations qu'il affiche. Un tel gris permet d'indiquer naturellement à l'utilisateur qu'il accède à des données concernant moins sa navigation dans notre catalogue de produits que des informations sérieuses et professionnelles. Le gris n'est donc utilisé que pour les boutons dirigeant vers le profil utilisateur, pour lui proposer de modifier ses informations s'il le souhaite.  

**`#FF383C` & `#982A2D`** - Un dégradé de rouge proche des couleurs de LEGO. Ce choix de couleur permet, à la fois par la couleur naturellement attractive du rouge, et l'association aux couleurs principales de LEGO, de faire comprendre inconsciement à l'utilisateur qu'il accède à la section la plus importante, à savoir celle des promotions. De plus, étant la première section de la page, le bloc adoptant le dégradé permet de faire comprendre naturellement à l'utilisateur comment se repérer sur la page d'accueil, puisqu'il permet de subtilement faire la transition entre le header monochrome rouge et les blocs en dégradé de couleurs. L'utilisateur comprend ainsi immédiatement que chaque bloc de ce type permettra de délimiter une section, une certaine catégorie, et donc en traversant la page en diagonale il saura où s'arrêter pour trouver les informations qui l'intéresse, ce qui profite tant bien à la navigabilité qu'au confort du client.  

**`#0156FF` & `#013499`** - Un dégradé de bleu à la fois saturé et profond, donnant une apparence calme mais aussi attirante, particulièrement en contrastant avec le fond via le choix de couleurs plus sombres, et le choix d'un dégradé de couleurs créant un mouvement dans la page immobile. Cette couleur permet de représenter la section "Nos licenses", une section sérieuse puisque les personnes qui s'intéressent à une catégorie spécifiques de nos LEGOs sont souvent présent avec une idée initiale en tête, et il est de notre devoir de les y guider simplement.  

**`#E9A426` & `#C58112`** - Un dégradé de jaune tirant sur le orange. Le jaune dans ce dégradé permet de captiver l'oeil et d'associer à la section qu'il désigne une idée de fraicheur et d'enfance par ses tons dynamiques. Par ailleurs, le jaune est connu pour être la couleur qui attire le plus l'oeil. Le orange quant à lui, permet d'apporter une chaleur et un confort qui n'est ni présent dans un jaune trop fluorescent et chatoyant, ni un rouge trop saturé et agressif. Ce choix de dégradé permet aussi, en étant plus sombre qu'à l'usure, de mieux contraster avec le fond. En adoptant ces tons de couleurs jaune/orangé, la section désigne la gamme pour jeunes enfants, et permet de les attirer avec des couleurs brillantes, captivantes et dirigeant immédiatement l'oeil, ainsi que de leur proposer un confort et une chaleur accueillante lorsqu'ils s'arrêtent sur cette section.

## Typographie :
La principale typographie utilisée pour notre site web est "Inter". C'est une typographie dite "variable", c'est à dire qu'elle est entièrement paramétrable en terme de gras, d'épaisseur, de hauteur et de largeur, d'italique, etc... à l'aide d'une simple variable facile à paramétrer.

Ce choix de typographie permet donc une grande flexibilité dans le design du site web, et permet aussi bien d'adopter une apparence sérieuse et professionnelle pour les textes informatifs, que d'adopter une apparence plus ludique et accueillante pour les titres et slogans.

"The Inter Project" date par ailleurs de 2020, et a pour objectif d'être une typographie moderne, adaptée aux écrans, et optimisée pour la lisibilité. C'est donc à la fois un choix pertinent pour un site web, où le confort de lecture est primordial et un choix moderne, puisque la police a été conçue récemment, et applique jusqu'aux dernières tendances et règles de design permettant d'assurer sa lisibilité.

## Iconographie :
Les icônes utilisées sur le site proviennent de la bibliothèque d'assets "Vuesax icons" disponible sur Figma. Cette bibliothèque propose une grande variété d'icônes, toutes dans le même style graphique, permettant d'assurer une cohérence visuelle sur l'ensemble du site web ainsi qu'une clarté dans la communication visuelle.

Nous avons aussi utilisé des icônes personnalisées pour représenter les différentes catégories de produits LEGO, telle que le visage souriant d'un personnage LEGO, associé aux licenses, pour permettre aux utilisateurs de retrouver facilement les informations qui concernent spécifiquement les Legos plutôt que les produits en général.

---
# Ergonomie

## Navigation :
La navigation sur le site est pensée pour être la plus fluide et intuitive possible. Le menu de navigation est toujours accessible en haut de la page (header), permettant à l'utilisateur de se déplacer facilement entre les différentes sections du site. Il y a par ailleurs dans le header un moteur de recherche permettant d'accéder rapidement au catalogue de produits et de trouver un produit spécifique.

Le footer, situé en bas de chaque page, contient des liens vers des informations supplémentaires telles que les conditions d'utilisation, la politique de confidentialité, et les coordonnées de contact. Cela permet à l'utilisateur d'accéder facilement à ces informations importantes sans avoir à chercher. Le footer est, tout comme le header, rigoureusement présent sur chacune des pages accessibles à l'utilisateur.

Quant à l'interconnexion des pages du site, en exploitant le header qui est toujours présent tout en haut de la page web, nous pouvons accéder aux pages suivantes :   
```
Accueil | Catalogue | À propos | Contact |  Connexion / Inscription | Profil Utilisateur | Panier | Favoris | 
```

En somme, les seules options qui manquent sont celle du paiement et de la page produit.

Voici comment s'explique cette décision : 
- Le paiement n'est accessible que depuis le panier, pour éviter toute confusion et s'assurer que l'utilisateur a bien sélectionné les produits qu'il souhaite acheter avant de procéder au paiement. Cependant, une option "Acheter maintenant" est envisagé comme une future implémentation dans le cadre de l'évolutivité du site, permettant d'accéder directement au paiement depuis la page produit, la page d'accueil ou bien le catalogue.

- La page produit n'est pas accessible directement depuis le header, car elle est spécifique à chaque produit. L'utilisateur peut y accéder en cliquant sur un produit dans le catalogue ou via des liens promotionnels sur la page d'accueil. Cela permet de garder le header épuré et de ne pas le surcharger avec des liens vers des pages spécifiques.

## Accessibilité :
Le site est conçu pour être accessible à tous les utilisateurs, y compris ceux ayant des besoins spécifiques. Nous avons pris en compte les normes d'accessibilité web, telles que le contraste des couleurs, la taille de la police, pour garantir que le site puisse être utilisé par le plus grand nombre, et ce dans un contexte le plus agréable possible.

Par exemple, les couleurs choisies pour le texte et les arrière-plans respectent les ratios de contraste recommandés pour assurer une lisibilité optimale. De plus, la taille de la police est suffisamment grande pour être lue facilement, et la majorité du texte est rédigé en noir sur fond blanc, ce qui est le plus confortable pour la lecture.

Le choix de couleurs se résume majoritairement à du rouge, du blanc et du noir, des couleurs facilement distinguables par la majorité des utilisateurs, y compris ceux ayant des déficiences visuelles telles que le daltonisme. Certaines sections contiennent d'autres couleurs telles que le jaune ou le bleu, mais ces couleurs sont constamment séparées par des blocs de couleurs plus claires permettant de les distinguer aisément, même dans le cas d'une déficience visuelle amenant à voir ces différents blocs d'une même teinte.


Des descriptions alternatives sont fournies pour les images et les icônes, permettant aux utilisateurs utilisant des lecteurs d'écran de comprendre le contenu visuel du site.

## Convivialité :

#### Interface utilisateur intuitive :
Le site est conçu pour être convivial et accueillant. L'interface utilisateur est intuitive, avec des boutons et des liens clairement identifiés et mis en avant, permettant aux utilisateurs de naviguer facilement à travers le site.

Les pages sont organisées de manière logique, avec des sections clairement délimitées et des titres descriptifs, facilitant la recherche d'informations. De plus, le design visuel est attrayant, avec une utilisation cohérente des couleurs, des typographies et des icônes, créant une expérience utilisateur agréable et engageante.

#### Création d'un environnement attrayant :
Certains boutons, notamment sur la page accueil ou dans les sections promotionnelles, présentent un fond composé d'une image plutôt qu'un dégradé de couleurs ou une couleur unie. Ce choix possède 2 avantages principaux, le premier étant d'attirer l'oeil de l'utilisateur grâce à la richesse visuelle de l'image, et le second étant de donner immédiatement un aperçu du produit ou de la catégorie de produits concerné.

Un autre avantage de cette démarche est le contraste avec les blocs de couleurs unies ou en dégradés, qui permet de faire ressortir chacun de ces blocs et donc de mieux différencier le sujet de chaque section. Ils permettent aussi d'afficher l'image de marque de LEGO en affichant nos produits d'autres manières que par les photos de nos produits uniquement, apportant chaleur, convivialité et proximité avec le client à l'ensemble du site.

#### Sections promouvant l'interaction utilisateur :
Certaines sections visent aussi à promouvoir l'interaction avec l'utilisateur, comme la section des avis clients sur la page produit, où les utilisateurs peuvent lire les expériences d'autres clients et laisser leurs propres avis. Cela crée un sentiment de communauté et de confiance autour de la marque LEGO. 

Sur la page d'accueil, on peut aussi observer 2 sections pertinentes : 
- la section "Dernier projet impressionnant", promouvant une construction réalisée par un client LEGO, apportant de la reconnaissance pour les oeuvres de nos consommateurs ainsi qu'une inspiration pour d'autres potentiels artistes LEGO, en leur démontrant qu'il est possible d'accomplir de grandes projets impressionnants à partir de nos petites briques.

- la section "Les oeuvres de nos passionnées", mettant en avant des créations réalisées et envoyées à nos équies par des fans de LEGO, et encourageant les utilisateurs à partager leurs propres créations. Cela renforce le sentiment d'appartenance à une communauté passionnée et engagée autour de la marque, en plus d'accentuer la reconnaissance de l'entreprise pour ses consommateurs et leur créativité.


---

# Conclusion
En conclusion, le site web de LEGO est conçu pour offrir une expérience utilisateur optimale, en mettant l'accent sur la navigabilité, l'accessibilité, la réactivité et la convivialité. Le design visuel est cohérent avec l'identité de la marque, et les fonctionnalités du site sont pensées pour répondre aux besoins des utilisateurs. Nous sommes convaincus que ce site web permettra à LEGO de renforcer sa présence en ligne et d'offrir une expérience d'achat agréable à ses clients.

- Auteurs : GALLY Chianti, MÉTHION Andy, MORICEAU--MOINARD Pacôme, RACAPÉ Matys SALGUEIRO--FREMONT Angelo.
- Date : 13 Janvier 2026
- Version : 2.0
- Contact : scol-iutnantes@univ-nantes.fr
- Site Web : *veuillez vous référer au projet Gitlab présent à cette adresse :* [GitLab du projet](https://gitlab.univ-nantes.fr/pub/but/but2/sae/groupe3/eq_3_05_gally-chianti_methion-andy_moriceau-moinard-pacome_racape-matys_salgueiro-fremont-angelo)
- Ressources utilisées : Figma, Vuesax Icons, Google Fonts (Inter), Tailwind CSS, HTML5, JavaScript, PHP, MySQL, GitHub, CodeIgniter4, Bootstrap.

Nous vous remercions pour votre lecture et vous souhaitons une excellente navigation sur notre site web !

Le Site Web LEGO - Un projet créé avec passion par GALLY Chianti, MÉTHION Andy, MORICEAU--MOINARD Pacôme, RACAPÉ Matys SALGUEIRO--FREMONT Angelo.