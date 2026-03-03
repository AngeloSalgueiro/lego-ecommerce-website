# RAPPORT SUR L'IA GÉNÉRATIVE

## Description de la tâche sélectionnée

### R3.04 - Qualité de développement - Arnaud Lanoix
**Contexte**  
Dans le cadre de R3.03 | Analyse, vous allez établir différents diagrammes d'analyse, parmi lesquels un diagramme de classes d'analyse des données
métier que devra manipuler votre application :  ce diagramme de classe niveau analyse devra être mis en perspective avec votre future implémentation PHP + BDD, c.à.d qu'il vous faudra établir
un second diagramme de classes, niveau conception détaillée, comme un raffinement du diagramme de classes niveau analyse. 

A ce niveau de votre réflexion, vous identifierez différents patrons de conception, vous expliquerez comment les mettre en oeuvre au niveau de votre conception UML détaillée, puis vous devrez les implémenter au sein de votre projet d'application web.

Vous ne perdrez pas de vue qu'un projet réel va évoluer : nouveaux types d'utilisateurs, nouveaux produits, nouvelles fonctionnalités, modification d'une procédure (d'achat par exemple),... Ces réflexions alimentent donc forcément les choix de conception.

**Travail demandé**  
Tout au long de la ressource R3.04, nous mettons en application certains patrons de conception en utilisant le langage Kotlin ; durant cette SAE vous devrez les mettre en application en utilisant (à priori) le langage PHP.

Plus précisément, vous devrez appliquer (à minima) 3 patrons de conception au choix lors de vos développements :

- 2 patrons de conception détaillés dans les cours de la ressource R3.04
- 1 patron de conception non détaillé dans les cours.

<small>***Attention**, il ne s'agit pas de nous présenter les design patterns utilisés de manière hadhoc par le framework PHP que vous utiliserez, mais bien de mettre en oeuvre de 'A' à 'Z' des design patterns, sur les classes PHP métier que vous devrez développer.*

***Attention 2** : MVC (et toutes ces variantes) n'est pas un design pattern, mais un patron architectural, utilisant de manière sou-jacente plusieurs DPs.*</small>

**Travail à rendre**
Vous rendrez un mini-rapport explicitant les trois patrons de conception choisis.  Pour chaque DP, le rapport présentera les points suivants :

1.  Justifier votre choix de ce design pattern (le pourquoi ?)
	- En quoi ce DP répond au problème 
	- Quels avantages/ inconvénients par rapport à d'autres solutions
	- ... 	
	
2.  Illustrer et expliquer le DP choisi (le quoi ?)
   - Diagrammes UML niveau conception détaillée,
   - ...
   
3.  Présenter son implémentation (le comment ?)
	- Extraits de code pertinent
	- Choix/adaptation technique
    - ...


Le mini-rapport sera rédigé au format [Markdown](https://fr.wikipedia.org/wiki/Markdown), sans fioriture (~~.docx~~, ~~.pdf~~) : Markdown est un format classique pour la documentation, très simple d'utilisation et largement suffisant ici.

Des points seront accordés pour l'originalité des DPs choisis (= DPs non-implémentés par le framework).

Vous déposerez sur Madoc une archive `.zip` contenant uniquement :
- le *unique* fichier Markdown `.md` contenant vos explications 
-  un *unique* dossier `img/` contenant d'éventuels (mais sûrement nécessaire) diagrammes UML à inclure dans votre rapport

Vous rendrez votre travail via un [dépôt Madoc](https://madoc.univ-nantes.fr/mod/assign/view.php?id=2816290) pour la fin de la semaine 2, précisément, (**vendredi 09 janvier à 18:00**) [***sinon 0***]. 
N'attendez pas la dernière minute pour deposer un document ; il vaut mieux rendre un document préliminaire pour éviter un rendu hors-delai.

---
## Niveau d'avancement

À l'heure d'écrire ce document, le mercredi 14 janvier 2026, le travail de la ressource R3.04 est achevé. Les 3 patrons de conception ont été implémentés avec succès dans le projet, et nous avons rendu à la fois un rapport Markdown complet et une séance de présentation orale expliquant nos choix aux grés des quetions posées par les enseignants.

Avec ces informations, et les retours que nous avons eu de la part de nos enseignants, nous allons pouvoir réaliser le même travail en exploitant cette fois un outil d'IA générative nous assistant dans la réalisation de ce travail, afin de comparer les deux approches et d'observer la qualité du travail produit par l'IA.

---
## Présentation de l'outil d'IA utilisé

Pour ce projet, l'IA générative choisie sera MistralAI, un modèle de langage open-source développé par Mistral AI. MistralAI est réputée pour sa capacité à comprendre et générer du texte de haute qualité, couplé à la légèreté de son modèle.

De plus, MistralAI possède une fonction spécifique qu'on ne retrouve pas sur de nombreux autres modèles : La bibliothèque.  
Cette fonctionnalité permet d'ajouter des documents de référence que l'IA pourra consulter pour répondre aux questions posées. Cela est particulièrement utile pour notre projet, car nous pouvons fournir à l'IA les documents de cours et les ressources pédagogiques pertinentes, lui permettant ainsi de générer des réponses plus précises et adaptées au contexte académique.

On pourra ainsi l'utiliser pour générer des explications soutenues par des références spécifiques au cours, des diagrammes UML appuyés par les concepts que nous avons déjà mis en place durant la ressource d'Analyse, et des choix techniques en adéquation avec la demande du cours et le projet que nous avons sélectionné.

---
## Explication de l'exploitation de l'IA

#### [Lien vers la discussion avec MistralAI](https://chat.mistral.ai/chat/3d92edd1-95dd-4430-bc6a-ab4fd93b4adf)

### Étapes de l'exploitation de l'IA générative

Afin d'exploiter au mieux l'IA générative MistralAI, nous avons suivi une approche structurée en plusieurs étapes :

1. **Préparation des documents de référence** : Nous avons rassemblé les documents de cours, les ressources pédagogiques, et les exemples de patrons de conception fournis durant la ressource R3.04. Ces documents ont été ajoutés à la bibliothèque de MistralAI pour qu'elle puisse les consulter lors de la génération des réponses.

2. **Rédaction du prompt initial** : Nous avons rédigé un prompt détaillé pour guider l'IA dans la sélection et l'explication des patrons de conception. Le prompt incluait des instructions spécifiques sur les attentes, les critères de sélection des patrons, et les références aux documents de la bibliothèque.

    Voici le prompt utilisé : 
    ```
    Dans le cadre d'un projet, j'aurais besoin que tu me désignes 3 Design Patterns applicables au site qui sert de projet à mon équipe.

    Ces 3 designs patterns doivent s'appuyer sur tout ce que tu peux apprendre de la bibliothèque de fichiers, et doivent impérativement respecter les consignes présentes dans le fichier "README_dp.md".
    Ainsi, sur les 3 designs patterns, tu devras impérativement sélectionner un patron de conception que nous n'avons pas étudié en cours, et deux que nous avons vu dans nos leçons. Tu feras bien attention à ce que les propositions que tu nous fournis sont toutes des patrons de conception.
    Pour découvrir les Design Patterns que nous avons déjà étudié, tu peux te renseigner dans les documents suivantes : "00-intro.pdf", "01-kotlin.rappels.pdf", "02-design-patterns.pdf", "03-kotlin.nouveau.pdf", "04-kotlib.nouveau.lambda.pdf".
    Voici sinon une liste des patrons de conception que nous avons déjà vu : Factory, Singleton, DAO, Template method, Strategy, Iterator, Observer, Composite, Delegate, Adapter.

    Tu devras me rendre une liste de 3 design patterns, en les nommant et en ajoutant une description complète détaillant pourquoi utiliser ce design pattern, comment et où l'utiliser, et ses avantages. Compare les par ailleurs aux 3 designs patterns actuellement choisis par notre équipe, qui sont cités dans le fichier "design-pattern.md"

    Pour ta prise de décision, incarne un expert informatique spécialisé en design patterns et en programmation web, qui sait exactement comment améliorer un projet de site internet de vente de produits en y appliquant des designs patterns.

    Tu adopteras dans ta réponse un ton sérieux, professionnel, et précis. De plus, tu détailleras ta réponse avec des arguments complets et une comparaison avec nos choix actuels.

    Le contexte de cette requête s'effectue dans le cadre d'une amélioration de notre projet en reprenant la section design pattern de 0. Considère que le projet est entièrement modifiable et ne possède pas de date limite de rendu, que la section design pattern est vide et qu'il n'y a encore rien d'intégré dans le site, et ne t'impose aucune contrainte sur les design patterns à nous présenter.
    ```

3. **Interaction avec l'IA** : Nous avons engagé une conversation avec MistralAI en utilisant le prompt préparé. L'IA a généré une liste de trois patrons de conception, accompagnée d'explications détaillées pour chacun. Par la suite, nous avons poursuivi la discussion en posant des questions supplémentaires pour obtenir le diagramme PlantUML de chacun des designs patterns proposés, puis nous avons demandé à l'IA de générer un fichier Markdown complet intégrant les patrons de conception et leur diagramme PlantUML, en respectant les consignes de formatage demandées.

### Résumé de l'implication de l'IA dans le projet

MistralAI a servit, au fur et à mesure des différents points de la discussion, à réviser l'ensemble du projet sous un nouvel angle, en admettant des propositions différentes de celles que nous avions initialement envisagées, et en nous fournissant des explications et des diagrammes UML pour chaque patron de conception proposé.

Il a donc travaillé sur les 3 sous-tâches demandées dans le mini-rapport : 
1. Choisir 3 patrons de conception
2. Illustrer et expliquer chaque patron avec un diagramme UML
3. Présenter une documentation détaillée au format Markdown

Toutefois, l'IA n'a pas participer à l'implémentation des patrons de conception dans le code PHP du projet, cette tâche restant à notre charge. Il a cependant fourni des extraits de code PHP pour chaque patron de conception, que nous avons pu utiliser comme base pour notre implémentation dans le cas où nous avions choisi d'adopter les mêmes patrons que ceux proposés par l'IA.

---
### Résultat obtenu :

# Mini-rapport sur les patrons de conception

## Introduction
Ce rapport présente les trois patrons de conception choisis pour le projet de site de vente en ligne. Chaque section décrit le pourquoi, le quoi et le comment de chaque patron de conception.

## 1. DAO (Data Access Object)

### 1.1 Justification du choix
Le pattern DAO est choisi pour séparer la logique de persistance des données de la logique métier.

- **En quoi ce DP répond au problème ?**
  - Il permet de gérer les opérations de base de données de manière centralisée et cohérente. En utilisant DAO, nous pouvons facilement changer la source de données (par exemple, passer d'une base de données MySQL à une base de données PostgreSQL) sans affecter la logique métier de l'application.

- **Avantages/Inconvénients**
  - Avantages :
    - Meilleure séparation des responsabilités.
    - Facilité de maintenance et d'évolution du système.
    - Possibilité de changer la source de données sans affecter la logique métier.
  - Inconvénients :
    - Peut introduire une couche supplémentaire de complexité.
    - Peut nécessiter plus de code pour des opérations simples.

### 1.2 Illustration et explication
Voici le diagramme UML pour le pattern DAO :

```plantuml
@startuml
interface ProduitDAO {
  + ajouterProduit(produit: Produit): void
  + supprimerProduit(id: int): void
  + obtenirProduit(id: int): Produit
  + mettreAJourProduit(produit: Produit): void
}

class ProduitDAOImpl {
  - listeProduits: List<Produit>
  + ajouterProduit(produit: Produit): void
  + supprimerProduit(id: int): void
  + obtenirProduit(id: int): Produit
  + mettreAJourProduit(produit: Produit): void
}

class Produit {
  - id: int
  - nom: String
  - prix: double
  + getId(): int
  + getNom(): String
  + getPrix(): double
  + setNom(nom: String): void
  + setPrix(prix: double): void
}

ProduitDAO <|.. ProduitDAOImpl
ProduitDAOImpl -> Produit
@enduml
```

**Explication :**
Le diagramme montre une interface `ProduitDAO` avec des méthodes pour les opérations CRUD (Create, Read, Update, Delete). La classe `ProduitDAOImpl` implémente cette interface et gère une liste de produits. Cela permet de séparer la logique de persistance des données de la logique métier.

### 1.3 Implémentation
Voici un exemple de code PHP pour l'interface DAO et une implémentation concrète :

```php
<?php

interface ProduitDAO {
    public function ajouterProduit(Produit $produit): void;
    public function supprimerProduit(int $id): void;
    public function obtenirProduit(int $id): ?Produit;
    public function mettreAJourProduit(Produit $produit): void;
}

class ProduitDAOImpl implements ProduitDAO {
    private $listeProduits = [];

    public function ajouterProduit(Produit $produit): void {
        $this->listeProduits[$produit->getId()] = $produit;
    }

    public function supprimerProduit(int $id): void {
        unset($this->listeProduits[$id]);
    }

    public function obtenirProduit(int $id): ?Produit {
        return $this->listeProduits[$id] ?? null;
    }

    public function mettreAJourProduit(Produit $produit): void {
        if (isset($this->listeProduits[$produit->getId()])) {
            $this->listeProduits[$produit->getId()] = $produit;
        }
    }
}

class Produit {
    private $id;
    private $nom;
    private $prix;

    public function __construct(int $id, string $nom, float $prix) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrix(): float {
        return $this->prix;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setPrix(float $prix): void {
        $this->prix = $prix;
    }
}
```

**Choix/adaptation technique :**
- Nous utilisons PHP pour son intégration facile avec les bases de données et sa simplicité d'utilisation pour les opérations CRUD.
- L'implémentation utilise un tableau associatif pour simuler une base de données en mémoire, mais peut être facilement adaptée pour utiliser une base de données réelle.

## 2. Observer

### 2.1 Justification du choix
Le pattern Observer est choisi pour notifier les utilisateurs des changements de statut de leur commande ou des promotions sur les produits.

- **En quoi ce DP répond au problème ?**
  - Il permet une communication efficace entre les objets sans couplage fort. Lorsque le statut d'une commande change ou qu'une promotion est appliquée, tous les observateurs intéressés sont notifiés.

- **Avantages/Inconvénients**
  - Avantages :
    - Flexibilité et découplage des objets.
    - Facilité d'ajout de nouveaux observateurs.
  - Inconvénients :
    - Peut entraîner des performances réduites si trop d'observateurs sont utilisés.
    - Peut rendre le code plus difficile à comprendre et à maintenir.

### 2.2 Illustration et explication
Voici le diagramme UML pour le pattern Observer :

```plantuml
@startuml
interface Observateur {
  + mettreAJour(message: String): void
}

class Sujet {
  - observateurs: List<Observateur>
  + ajouterObservateur(observateur: Observateur): void
  + supprimerObservateur(observateur: Observateur): void
  + notifierObservateurs(message: String): void
}

class NotificationEmail {
  + mettreAJour(message: String): void
}

class NotificationSMS {
  + mettreAJour(message: String): void
}

Sujet -> Observateur
Observateur <|.. NotificationEmail
Observateur <|.. NotificationSMS
@enduml
```

**Explication :**
Le diagramme montre un sujet qui gère une liste d'observateurs et notifie lorsque son état change. Les classes `NotificationEmail` et `NotificationSMS` sont des implémentations concrètes de l'interface `Observateur`.

### 2.3 Implémentation
Voici un exemple de code PHP pour l'interface Observateur et une implémentation concrète :

```php
<?php

interface Observateur {
    public function mettreAJour(string $message): void;
}

class Sujet {
    private $observateurs = [];

    public function ajouterObservateur(Observateur $observateur): void {
        $this->observateurs[] = $observateur;
    }

    public function supprimerObservateur(Observateur $observateur): void {
        $index = array_search($observateur, $this->observateurs, true);
        if ($index !== false) {
            unset($this->observateurs[$index]);
        }
    }

    public function notifierObservateurs(string $message): void {
        foreach ($this->observateurs as $observateur) {
            $observateur->mettreAJour($message);
        }
    }
}

class NotificationEmail implements Observateur {
    public function mettreAJour(string $message): void {
        echo "Notification par email : " . $message . "\n";
    }
}

class NotificationSMS implements Observateur {
    public function mettreAJour(string $message): void {
        echo "Notification par SMS : " . $message . "\n";
    }
}
```

**Choix/adaptation technique :**
- Nous utilisons PHP pour sa simplicité et sa facilité d'intégration avec les systèmes de notification.
- L'implémentation utilise un tableau pour gérer la liste des observateurs et une boucle pour notifier chaque observateur.

## 3. Decorator

### 3.1 Justification du choix
Le pattern Decorator est choisi pour ajouter dynamiquement des fonctionnalités supplémentaires aux produits.

- **En quoi ce DP répond au problème ?**
  - Il permet d'ajouter des fonctionnalités sans modifier la structure de base des produits. Par exemple, nous pouvons ajouter des promotions ou des options à un produit sans changer la classe de base `Produit`.

- **Avantages/Inconvénients**
  - Avantages :
    - Grande flexibilité.
    - Possibilité d'ajouter de nouvelles fonctionnalités sans modifier le code existant.
  - Inconvénients :
    - Peut rendre le code plus complexe à comprendre et à maintenir.
    - Peut introduire des problèmes de performance si trop de décorateurs sont utilisés.

### 3.2 Illustration et explication
Voici le diagramme UML pour le pattern Decorator :

```plantuml
@startuml
abstract class Produit {
  - id: int
  - nom: String
  - prix: double
  + getId(): int
  + getNom(): String
  + getPrix(): double
  + setNom(nom: String): void
  + setPrix(prix: double): void
}

abstract class ProduitDecorator {
  - produit: Produit
  + getId(): int
  + getNom(): String
  + getPrix(): double
  + setNom(nom: String): void
  + setPrix(prix: double): void
}

class PromotionDecorator {
  - produit: Produit
  - reduction: double
  + getId(): int
  + getNom(): String
  + getPrix(): double
  + setNom(nom: String): void
  + setPrix(prix: double): void
}

class OptionDecorator {
  - produit: Produit
  - option: String
  + getId(): int
  + getNom(): String
  + getPrix(): double
  + setNom(nom: String): void
  + setPrix(prix: double): void
}

Produit <|-- ProduitDecorator
ProduitDecorator <|-- PromotionDecorator
ProduitDecorator <|-- OptionDecorator
@enduml
```

**Explication :**
Le diagramme montre une classe de base `Produit` et des classes `Decorator` qui ajoutent des fonctionnalités supplémentaires. `PromotionDecorator` ajoute une réduction de prix, tandis que `OptionDecorator` ajoute une option supplémentaire au produit.

### 3.3 Implémentation
Voici un exemple de code PHP pour la classe de base Produit et des classes Decorator :

```php
<?php

abstract class Produit {
    protected $id;
    protected $nom;
    protected $prix;

    public function __construct(int $id, string $nom, float $prix) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrix(): float {
        return $this->prix;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setPrix(float $prix): void {
        $this->prix = $prix;
    }
}

abstract class ProduitDecorator extends Produit {
    protected $produit;

    public function __construct(Produit $produit) {
        parent::__construct($produit->getId(), $produit->getNom(), $produit->getPrix());
        $this->produit = $produit;
    }
}

class PromotionDecorator extends ProduitDecorator {
    private $reduction;

    public function __construct(Produit $produit, float $reduction) {
        parent::__construct($produit);
        $this->reduction = $reduction;
    }

    public function getPrix(): float {
        return $this->produit->getPrix() - $this->reduction;
    }
}

class OptionDecorator extends ProduitDecorator {
    private $option;

    public function __construct(Produit $produit, string $option) {
        parent::__construct($produit);
        $this->option = $option;
    }

    public function getNom(): string {
        return $this->produit->getNom() . " avec " . $this->option;
    }
}
```

**Choix/adaptation technique :**
- Nous utilisons PHP pour sa simplicité et sa facilité d'intégration avec les systèmes de gestion de produits.
- L'implémentation utilise l'héritage pour étendre la classe de base `Produit` et ajouter des fonctionnalités supplémentaires.

## Conclusion
Les patrons de conception DAO, Observer et Decorator offrent des solutions robustes et flexibles pour améliorer la structure et la fonctionnalité de notre site de vente en ligne. Ils permettent une meilleure gestion des données, une communication efficace entre les objets et une grande flexibilité pour ajouter de nouvelles fonctionnalités.

---
## Retour d'expérience
Après cet essai d'une intelligence artificielle pour fournir un travail complet sur les patrons de concept, nous allons analyser ses retours, afin d'adopter une posture critique tant bien sur la qualité du travail de l'IA que sur notre propre démarche vis-à-vis de l'outil.

### Description et analyse du résultat obtenu

#### Tâche 1 : Choix des patrons de conception

Pour cette première tâche, l'IA a su sélectionner 3 patrons de conception pertinents pour le projet, qui étaient par ailleurs totalement différents de ceux que nous avions déjà choisis pour le projet. Chacun d'entre eux était soutenu d'une description pour nous aider à comprendre l'intérêt possible du patron, une argumentation sur le "pourquoi" du choix, détaillant l'apport du patron à notre projet, un développement par la suite sur comment l'utiliser, pour nous permettre d'avoir une idée de l'intégration du patron dans notre projet, et enfin une liste d'avantages et une camparaison avec un patron similaire que nous avions implémenté dans la SAE.

Cette tâche a donc été relativement bien accomplie par l'IA, qui a su nous satisfaire avec des propositions adéquates et un support à ces choix. La réponse manquait toutefois de profondeur dans l'analyse puisqu'elle se résumait à 3 lignes sur chaque section, et ne contenait pas de détails sur les inconvénients des patrons proposés, ce qui aurait pu nous aider à mieux comprendre les limites de chaque patron. Ce dernier point est important, puisqu'en l'absence de regard critique sur les propositions, nous aurions pu être tentés d'adopter un patron inadapté à notre projet, simplement parce que l'IA n'avançait pas les défauts qui allaient avec le patron.

De notre côté, nous avons pu comparer les propositions de l'IA avec nos choix initiaux, et les 2 cas semblaient adopter différentes approches pour répondre aux besoins du projet. Comme le projet était déjà terminé, nous avons décidé de ne pas modifier notre implémentation pour adopter les propositions de l'IA, mais dans un contexte où il était possible de repartir de zéro, les propositions de l'IA auraient pu être tout à fait valables, et nous aurait permis de nous interroger sur les options les plus adaptées à notre projet.

Par ailleurs, le prompt était très détaillé et précis, ce qui a probablement amplifié la qualité de la réponse. La majorité des règles d'écriture des prompts a été respectée, cependant la rédaction du prompt a demandé un certain nombre de réécritures pour parvenir du côté de l'IA à une réponse pertinente et complète, ce qui n'est pas idéal d'un point de vue écologique, chaque requête consommant une grande quantité d'énergie.

#### Tâche 2 : Production de diagrammes UML des patrons de conception

Pour cette deuxième tâche, l'IA a su produire des diagrammes UML pour chaque patron de conception proposé. Les diagrammes étaient au format PlantUML, le format traditionnellement utilisé pour ce type de diagrammes. Leur code était correct, et résultait en des diagrammes à la fois clairs et conformes aux standards UML, sur lesquels nous revenons juste après pour détailler chaque patron et les erreurs ou manquements que nous avons pu observer.

De notre côté, nous avons produit pour cette requête un prompt bien plus expéditif, se contentant de demander à l'IA de générer les diagrammes UML pour chaque patron de conception proposé précédemment. Le prompt était donc relativement simple, mais contenait tout de même des indications sur le format attendu (PlantUML) et le contexte (patrons de conception pour un site de vente en ligne), que l'IA a su respecter dans sa réponse.

##### DAO Design Pattern - Diagramme UML

Sur le tout premier diagramme UML produit par l'IA, après une recherche sur internet pour vérifier la conformité du diagramme avec les standards du patron DAO, nous avons relevé une erreur mineure : il est écrit dans le diagramme que la classe ProduitDAOImpl hérite de l'interface ProduitDAO, et utilise la classe Produit. Or, dans le patron DAO, c'est l'interface qui est supposé utiliser la classe Produit, et non l'implémentation. Cela est un détail, mais il est important de respecter les conventions pour assurer la compréhension du diagramme par d'autres développeurs. En dehors de cette erreur, le diagramme était correct et le choix des nominations des différentes classes et variables faisaient sens dans le contexte de notre projet, bien qu'il y avait en réalité beaucoup plus de variables et de méthodes dans notre projet que dans le diagramme proposé par l'IA. En somme, le diagramme proposé reste satisfaisant en guise d'indicateur général de la structure du patron DAO, et les variables manquantes peuvent être ajoutées par la suite sans problème.

Par ailleurs, le choix de ce design pattern n'est pas réellement pertinent, puisque le projet est conçu sur CodeIgniter4, qui nous fournit déjà un DAO Design Pattern. Dans les fichiers ajoutés à la bibliothèque de l'IA, il n'y avait cependant pas la mention que le projet était développé avec CodeIgniter4, ce qui explique d'où provient cette erreur.

##### Observer Design Pattern - Diagramme UML

Dans le diagramme UML produit par l'IA pour le patron Observer, nous avons relevé une erreur de flèches. C'est à dire que, dans le design pattern Observer, la classe Observer est supposé être un composite de la classe Sujet. Dans le diagramme proposé par l'IA, il y avait une flèche allant de la classe Sujet vers la classe Observer, ce qui indique uniquement que la classe Sujet utilise la classe Observer, sans nécessairement qu'elle en soit composite. Cela est problématique, car cela empêche le patron de fonctionner correctement, et montre que l'IA n'a pas une compréhension complète du patron Observer. En dehors de cette erreur, le diagramme était toutefois bon et le choix des classes était pertinent avec le contexte de notre projet. L'IA semble avoir des difficultés à comprendre les relations plus complexes entre les classes, et se contente donc des relations plus simples d'utilisation ou d'héritage lorsqu'elle produit une réponse. Ceci est problématique dans le cas d'une requête envoyée par un développeur débutant en UML qui pourrait ne pas être en mesure de détecter ces erreurs pour les corriger, puisqu'il n'aurait lui-même pas de connaissances sur les éléments complexes que l'IA n'a pas su représenter correctement.

##### Decorator Design Pattern - Diagramme UML

Pour le patron Decorator, en observant le diagramme UML généré par l'IA avec les informations qu'il possédait sur notre site, et en le comparant avec les diagrammes UML classiques du patron Decorator, nous avons observé que le diagramme respectait dans un premier lieu les règles de base tels que l'encapsulation des classes par exemple. Cependant, un élément essentiel du patron Decorator n'était pas respecté. En effet, dans le patron Decorator, la classe Decorator doit, en plus d'hériter de la classe de base, doit avoir un composite d'un élément de la classe de base, ce qui n'était pas le cas dans le diagramme généré par l'IA. Ce manquement est problématique, car il empêche le patron de fonctionner correctement, et montre que l'IA n'a pas une compréhension complète du patron Decorator. En dehors de cette erreur, le diagramme était toutefois bon et le choix des classes était pertinent avec le contexte de notre projet, bien qu'éventuellement peu clair dans le cas de l'OptionDecorator : On ne sait pas réellement ce que représente l'option ici.

En somme, les diagrammes UML produits par l'IA étaient assez imprécis, et contenaient des erreurs qui auraient pu compromettre la compréhension du patron de conception par un développeur débutant. Les diagrammes restent dans l'ensemble relativement corrects, et peuvent permettre de mieux comprendre l'implémentation des patrons et les éléments clés à intégrer. Cependant, si il était à moi d'implémenter ces patrons dans un projet, je m'appuyerais davantage sur des ressources externes humaines et fiables que sur les diagrammes produits par l'IA, afin d'éviter de commettre des erreurs dans l'implémentation.

#### Tâche 3 : Rédaction du rapport Markdown

La dernière tâche demandée à l'IA était de rédiger un rapport Markdown complet intégrant les patrons de conception, leurs diagrammes UML, et les explications associées. Pour cette tâche, nous avons fourni un prompt très léger, mais nous avons associé les consignes contenues dans le sujet pour l'enrichir sans perdre de temps à rédiger un prompt complet et de qualité.

L'IA a su produire un rapport Markdown bien structuré, respectant les consignes de formatage demandées, et intégrant les diagrammes UML produits précédemment. Le rapport était divisé en sections claires pour chaque patron de conception, avec des sous-sections pour le pourquoi, le quoi et le comment, ce qui facilitait la lecture et la compréhension du document.

Toutefois, le contenu du rapport manquait de profondeur et de détails dans certaines sections, notamment dans les explications des choix techniques et des adaptations spécifiques au contexte de notre projet. L'introduction et la conclusions étaient par ailleurs très expéditifs, le compte-rendu se contentant de quelques phrases génériques et même questionnables d'utilité, sans apporter de valeur ajoutée au document. De plus, les erreurs relevées dans les diagrammes UML se retrouvaient également dans le rapport, ce qui pouvait compromettre la crédibilité du document. Certaines sections semblaient également répétitives, avec des phrases similaires utilisées dans plusieurs parties du rapport, ce qui donnait une impression de répetition inutile, comme la section qui expliquait pourquoi nous aurions supposément choisis d'implémenter les patrons en langage PHP, alors que le choix du langage était déjà imposé par le sujet de la SAE.

Globalement, le rapport semblait bien structuré et contenait tous les éléments requis, mais apparraissait comme un travail rédigé le plus brièvement possible pour répondre aux consignes, sans véritable effort d'approfondissement ou de personnalisation du contenu. Cela montre que l'IA peut être un outil utile pour générer des documents rapidement, mais qu'il est crucial de revoir et d'enrichir le contenu pour assurer sa qualité et sa pertinence.

### Critique de notre approche

Concernant notre approche, je considère que nous avons su, dans ce fichier, construire une démarche critique vis-à-vis de l'IA générative, en nous appuyant sur les éléments fournis par l'IA tout en les analysant et en les remettant en question. Nous avons su identifier les forces et les faiblesses de l'IA dans chaque tâche, et avons pris le temps de vérifier les informations fournies, notamment en ce qui concerne les diagrammes UML. Nous avons également reconnu les limites de l'IA, comme la profondeur des explications et la personnalisation du contenu, ce qui est essentiel pour éviter de se reposer aveuglément sur les réponses générées. Il faut toutefois reconnaître que cette approche critique provient du contexte du rapport, et que sans ce dernier, alors nous aurions pu être tentés de nous reposer davantage sur les réponses de l'IA sans les remettre en question.

Par ailleurs, la rédaction de prompts est intéressante ici. La première requête est très détaillée et précise, a nécessité plusieurs essais pour être parfaitement complet, et a probablement contribué à la qualité des réponses obtenues. En revanche, les requêtes suivantes étaient beaucoup plus légères, et ont donné des résultats mitigés, notamment pour les diagrammes UML où l'IA a montré ses limites. Cela montre l'importance de la rédaction de prompts clairs et détaillés pour obtenir des réponses de qualité, et souligne que l'IA ne peut pas toujours compenser un manque de précision dans les requêtes. De plus, cela révèle la perte de motivation possible à rédiger des prompts de qualité après une première requête, au vu du temps et de l'énergie que cela avait demandé initialement. Cette fatigue dans la rédaction des prompts peut conduire à des résultats moins satisfaisants, et il est important de rester vigilant à ce sujet et de sensibiliser les utilisateurs à maintenir un effort de rédaction des prompts tout au long de l'interaction avec l'IA.

En dehors de cela, l'IA s'est contenté de fournir le travail de ressources, sans jamais avoir à implémenter les patrons de conception dans le code du projet. Cela est un point positif, car cela nous a permis de conserver la maîtrise totale de l'implémentation, et d'éviter de déléguer cette tâche à l'IA, ce qui aurait été problématique dans le cas d'erreurs dans les propositions de l'IA, puisque corriger un programme défaillant est bien plus long lorsque nous n'en sommes pas l'auteur et n'avons aucune vision globale du fonctionnement du code. Ainsi, nous avons su garder le contrôle sur les décisions importantes du projet, et n'avons utilisé l'IA que comme un outil d'aide à la réflexion et à la documentation, ce qui est une bonne pratique à adopter pour exploiter l'IA de manière responsable.

Pour conclure cette critique de notre approche, je considère que nous avons su adopter une posture critique et responsable vis-à-vis de l'IA générative, en reconnaissant ses forces et ses limites, en vérifiant les informations fournies, et en gardant le contrôle sur les décisions importantes du projet.  
Toutefois les défaillances humaines se sont aussi perçues dans la lassitude de la rédaction des prompts ou le fait que nous n'aurions pas fourni une analyse aussi profonde des réponses de l'IA sans le cadre du rapport, ce qui montre que l'IA peut facilement devenir un outil de délégation si nous ne restons pas vigilants.  

### Démarche CRISTAL
- **C**ontexte : je questionne les réponses de l’IAg et je vérifie les faits avec des sources fiables.

Notre démarche d'exploitation de l'IA générative MistralAI respecte la première règle de la démarche CRISTAL, en questionnant les réponses fournies par l'IA et en vérifiant les faits avec des sources fiables. Nous avons pris le temps d'analyser chaque proposition de l'IA, notamment en ce qui concerne les diagrammes UML, en les comparant avec des ressources externes pour identifier les erreurs ou omissions. Cette approche critique nous a permis de ne pas accepter aveuglément les réponses de l'IA, et de maintenir un niveau de qualité et de travail humain dans notre travail.

- **R**essources : je fais attention aux biais, je formule mes requêtes de manière neutre, je protège ma vie privée et celle des autres, et j’assume mes choix : je reste responsable du contenu.

La deuxième règle de la démarche CRISTAL est également respectée dans notre exploitation de l'IA. Nous avons veillé à formuler nos requêtes de manière neutre, en évitant les biais qui pourraient influencer les réponses de l'IA. De plus, il n'était pas très pertinent d'inclure nos informations personnelles dans ce contexte, et nous avons donc évité de le faire pour protéger notre vie privée. Enfin, nous avons assumé la responsabilité du contenu généré par l'IA, en reconnaissant que nous étions les seuls responsables des choix faits dans le projet, et en gardant le contrôle sur les décisions importantes.

- **I**nteraction : je respecte les règles établies par la personne enseignante, je ne délègue pas mes travaux à l’IAg, et je protège les droits d’auteur.

Concernant les droits d'auteurs, cette limite n'était pas très contraignante dans notre contexte, les designs patterns étant des concepts largement diffusés et utilisés dans le domaine de la programmation. Quant aux règles imposées par l'enseignant, bien qu'aucune indication ne nous était donné de la part de nos professeurs en Design Patterns, nous avons respectées le travail demandé en utilisant l'IA uniquement comme un outil d'aide à la réflexion et à la documentation, sans déléguer l'implémentation des patrons de conception dans le code du projet. Cette approche nous a permis de conserver la maîtrise totale du projet, et d'éviter les problèmes potentiels liés à la délégation de tâches importantes à l'IA.

- **S**ynthèse : je réfléchis avant d’utiliser l’IAg, je choisis l’outil le plus adapté à mon besoin, je formule des requêtes claires et utiles, et je limite les usages superflus.

Notre démarche vis-à-vis de l'IA générative MistralAI respecte également la règle de synthèse de la démarche CRISTAL. Nous avons pris le temps de réfléchir avant d'utiliser l'IA, en identifiant clairement les besoins du projet et en choisissant l'outil le plus adapté pour y répondre (MistralAI étant privilégié pour sa fonctionnalité de bibliothèques). La formulation des requêtes a été soignée, notamment pour la première tâche où nous avons rédigé un prompt détaillé et précis pour obtenir des réponses de qualité. De plus, nous avons limité les usages superflus de l'IA, en nous concentrant uniquement sur les tâches où l'IA pouvait apporter une réelle valeur ajoutée, comme la sélection des patrons de conception et la génération de diagrammes UML, tout en évitant de déléguer des tâches critiques à l'IA.

- **T**ransparent : je rends visible mon usage de l’IAg, je distingue ce qu’elle a produit de ce que j’ai fait, je conserve des traces de ma démarche et je ne la considère pas comme auteure.

Puisque l'usage de l'IA générative n'a mené à aucune modification du code du projet, il n'était pas nécessaire de rendre visible l'usage de l'IA dans le code. Cependant, nous avons documenté notre démarche dans ce rapport, en détaillant les tâches réalisées par l'IA et celles effectuées par nous-mêmes. Nous avons clairement distingué ce qui a été produit par l'IA de ce que nous avons fait, en analysant les réponses de l'IA et en les intégrant dans notre travail de manière critique. Enfin, nous avons conservé des traces de notre démarche à travers ce rapport qui permettent de retracer l'utilisation de l'IA dans le projet.

- **A**utonome : je garde le contrôle sur mes décisions, j’utilise l’IAg pour des tâches précises, sans lui prêter d’intentions humaines.

Nous avons agi de manière autonome dans notre exploitation de l'IA générative MistralAI, en gardant le contrôle total sur les décisions prises dans le projet. Nous avons utilisé l'IA uniquement pour des tâches précises, comme la sélection des patrons de conception et la génération de diagrammes UML, sans lui prêter d'intentions humaines ou lui déléguer des tâches critiques. Cette approche nous a permis de maintenir notre autonomie en tant que développeurs, et d'éviter les problèmes potentiels liés à la délégation de responsabilités à l'IA.

- **L**ibre (et Créatif) : je me sers de l’IAg pour explorer et créer, tout en gardant une posture active : j’ajuste ou je rejette au besoin, et je me réserve aussi des moments sans IAg pour réfléchir par moi-même.

Notre démarche respecte également la règle de liberté et de créativité de la démarche CRISTAL. Nous avons utilisé l'IA générative MistralAI pour explorer différentes options de patrons de conception, et pour générer des diagrammes UML qui nous ont aidés à mieux comprendre les concepts. Cependant, nous avons maintenu une posture active en ajustant ou en rejetant les propositions de l'IA lorsque cela était nécessaire, en fonction de notre propre compréhension du sujet. De plus, nous avons fournis le travail entier par nous-même à côté, ce qui nous a permis de réfléchir par nous-mêmes et de ne pas dépendre entièrement de l'IA pour la réalisation du projet. Notre propre créativité a par ailleurs été mise à contribution dans le choix des patrons de conception notamment, puisque nous avions opté pour le patron Chain of Responsibility, qui n'avait pas été proposé par l'IA dans ses diverses réponses.

### Conclusion sur les apprentissages tirés de cette exploitation de l'IA générative

L'exploitation de l'IA générative MistralAI pour la réalisation du mini-rapport sur les patrons de conception a été une expérience enrichissante qui a mis en lumière à la fois les capacités et les limites actuelles des outils d'IA dans le domaine de la programmation et de la documentation technique.

La première leçon retenue est évidemment la critique de la délégation du travail à l'IA. Il est très facile de se reposer sur les réponses produites, mais nous nous sommes bien rendus compte qu'il est crucial de vérifier chaque information fournie par l'IA, car des erreurs parfois discrètes peuvent finir par compromettre la qualité du travail final. Cela souligne l'importance de maintenir une posture critique vis-à-vis des outils d'IA, et de ne pas les considérer comme une machine capable de produire un travail parfait sans intervention humaine. Il est impératif qu'une personne puisse surveiller les réponses de l'IA, puisqu'il suffit de renvoyer une requête pour obtenir une nouvelle réponse, qui pourrait totalement différer de la précédente.

La deuxième leçon découle de la première. Si nous voulons exploiter efficacement les outils d'IA générative, afin de pouvoir les critiquer, il faut d'abord maîtriser le sujet sur lequel l'IA nous assiste. Dans notre cas, il était nécessaire de bien comprendre les patrons de conception pour pouvoir évaluer la pertinence des choix de l'IA, et identifier les erreurs ou omissions dans ses réponses. Cela implique que l'IA ne peut pas être utilisée comme un substitut à l'apprentissage humain, mais plutôt comme un outil complémentaire qui peut aider à approfondir la compréhension d'un sujet, ou à proposer des options nouvelles sur un sujet déjà maîtrisé.

La troisième leçon concerne la formulation des prompts. Nous nous sommes rendus compte, en 3 simples tâches, de l'importance cruciale de la rédaction de prompts clairs, précis et bien structurés pour améliorer la réponse de l'IA et lui fournir les éléments nécessaires à la compréhension du contexte. Cette étape prend du temps, et doit nécessairement prendre du temps, puisqu'il faut faire plusieurs jets, envisager différentes formulations et anticiper les erreurs dans lesquelles l'IA pourrait s'enterrer, afin d'éviter de perdre du temps à reformuler le prompt après une réponse insatisfaisante, et de consommer inutilement des ressources énergétiques. La rédaction de prompts est une compétence nécéssairement humaine, qui peut être à la racine des succès ou des échecs dans l'exploitation de l'IA générative.

En conclusion, cette expérience d'exploitation de l'IA générative MistralAI a été très instructive, en nous permettant de mieux comprendre les forces et les limites des outils d'IA dans le contexte de la programmation et de la documentation technique. Elle a souligné l'importance de maintenir une posture critique, de maîtriser le sujet traité, et de soigner la rédaction des prompts pour exploiter efficacement ces outils. Ces leçons seront précieuses pour nos futures interactions avec les IA génératives, et nous aideront à les utiliser de manière responsable et efficace dans nos projets futurs.

Compte-rendu rédigé par : RACAPÉ Matys
Groupe : 3_05 - GALLY Chianti, MÉTHION Andy, MORICEAU--MOINARD Pacôme, RACAPÉ Matys, SALGUEIRO--FRÉMONT Angelo