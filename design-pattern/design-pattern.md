# Compte Rendu Design Pattern

## Membres du Groupe

- Chianti GALLY
- Andy MÉTHION
- Pacôme MORICEAU-MOINARD
- Matys RACAPÉ
- Angelo SALGUEIRO-FRÉMONT

## Patron Factory

### Présentation

Le patron de conception Factory est utilisé lorsque nous avons une super-classe
avec plusieurs sous-classes et que, en fonction des données fournies, nous devons
renvoyer l'une des sous-classes. Ce patron transfère la responsabilité de
l'instanciation d'une classe du programme client vers la classe Factory.

| Avantages                                                                             | Inconvénients                                                          |
|---------------------------------------------------------------------------------------|------------------------------------------------------------------------|
| Le programme client n'a pas besoin de connaître les classes concrètes qu'il instancie | Risque de sur-complexité pour des projets sans évolution dans le futur |
| Des sous-classes peuvent être ajoutées sans casser le code existant                   | Pas forcément adapté à un très grand nombre de sous-classes à traiter  |
| La duplication de code est minimale puisque tout est centralisé dans la super-classe  | L'abstraction rend le suivi de la sous-classe créée plus compliqué     |

### Explication

Nous avons choisi d'implémenter le design pattern Factory pour centraliser la logique de création de notre entité
`Product`.
Plutôt que d'instancier directement `Product` dans nos contrôleurs et de devoir gérer manuellement la génération du
`slug` à chaque fois, nous déléguons cette tâche à une classe dédiée `ProductFactory`.
Cela permet d'alléger le code du contrôleur (`AdminController`) et d'encapsuler les règles de création (comme la
normalisation du slug) au même endroit.

![factory.png](img/factory.png)

### Implémentation

Code de la classe `ProductFactory` :

```php
namespace App\Libraries;
use App\Entities\Product;
use Normalizer;

class ProductFactory
{
    public static function create(array $data): Product
    {
        $product = new Product();
        $product->fill($data);

        if (empty($data['slug']) && !empty($data['name'])) {
            $product->slug = self::generateSlug($data['name']);
        }
        
        return $product;
    }


    private static function generateSlug(string $name): string
    {
        $slug = trim($name);
        $slug = mb_strtolower($slug);

        if (class_exists('Normalizer')) {
            $slug = Normalizer::normalize($slug, Normalizer::FORM_D);
            $slug = preg_replace('/\p{Mn}/', '', $slug);
        }

        $slug = preg_replace('/[^\w\s-]/', '', $slug);
        $slug = preg_replace('/\s+/', '-', $slug);

        return $slug;
    }
}
```

Utilisation dans le contrôleur `AdminController` :

```php
public function storeProduct(): RedirectResponse
{
    $data = $this->request->getPost([
        'slug',
        'name',
        'description',
        'price',
        'stock',
        'category_id',
        'created_by',
    ]);

    $product = ProductFactory::create($data);

    if ($this->productModel->save($product) === false) {
        return redirect()->to('/admin/products');
    }

    return redirect()->to('/admin/products');
}
```

## Patron Strategy

### Présentation

Le patron de conception strategy est utilisé lorsque nous disposons de
plusieurs algorithmes pour une tâche spécifique et que le client
décide de la mise en œuvre réelle à utiliser au moment de l'exécution.

Dans le cas d'un site e-commerce Lego, on peut imaginer plusieurs algorithmes d'affichage
des produits sur la page d'accueil en fonction du pays ou de la période de l'année.

| Avantages                                                                     | Inconvénients                                                                 |
|-------------------------------------------------------------------------------|-------------------------------------------------------------------------------|
| L'ajout de nouveaux algorithmes est facilité et ne casse pas le code existant | Risque de sur-complexité pour des projets sans évolution dans le futur        |
| Chaque algorithme est indépendant rendant la maintenance plus agréable        | Certains algorithmes peuvent avoir des différences subtiles à bien documenter |
| Possibilité de changer d'algorithme suivant différents scénarios d'exécution  | Tous les algorithmes doivent avoir exactement les mêmes arguments en entrée   |

### Explication

Nous avons choisi d'implémenter le design pattern strategy pour nous aider à gérer les réduction de produit.

Nous avons product qui a comme attribut une interface PercentageDiscountStrategy qui a 3 sous-classes qui sont des
méthodes de calcules différentes pour les réductions.

La classe Product peut donc choisir sa stratégie en fonction de son attribut discount_type qui représente un enum dans
la base de donnée. Ceci est gérer par la fonction buildDiscountStrategy() qui est appelé dans getDiscountStrategy quand
l'attribut discount_strategy est null.

Enfin on appelle la fonction getFinalPrice() qui va appellé la méthode calcul de discount_strategy pour avoir le prix
après réduction.

![strategy.png](img/strategy.png)

### Implémentation

Code de l'interface.

```php
interface DiscountStrategyInterface
{
    /**
     * Calcul le prix final en fonction du prix donnée.
     * @param float $price
     * @return float
     */
    public function calculate(float $price): float;
}
```

Exemple de code d'une des sous-classes.

```php
class PercentageDiscountStrategy implements DiscountStrategyInterface
{
    protected float $percent;
    public $name = "Percentage"; 

    public function __construct(float $percent)
    {
        $this->percent = $percent;
    }

    public function calculate(float $price): float
    {
        $final = $price * (1 - ($this->percent / 100));
        return round((float) max(0.0, $final), 2);
    }
}
```

Fonction qui permet de calculer le prix final.

```php
public function getFinalPrice(): float
    {
        $price = $this->attributes['price'] ?? 0.0;

        return $this
            ->getDiscountStrategy()
            ->calculate((float) $price);
    }
```

Fonction qui permet de choisir quelle classe l'on va utiliser.  
Ce qui va différer du diagramme UML est que discount_id n'est pas un élèment de l'ENUM DiscountType mais simplement l'id
d'une ligne de table DiscountType.

```php
private function buildDiscountStrategy(): void
    {
        $discountModel = model('DiscountTypeModel');
        $type = $discountModel
            ->find($this->discount_id)['name'] ?? null;

        $value = (float) ($this->discount_value ?? 0.0);

        switch ($type) {
            case 'PERCENTAGE':
            $this->setDiscountStrategy(new PercentageDiscountStrategy($value));
            break;
                
            case 'FIXED':
            $this->setDiscountStrategy(new FixedAmountDiscountStrategy($value));
            break;
                
            default:
            $this->setDiscountStrategy(new NoDiscountStrategy());
            break;
        }
    }
```

## Patron Chain of Responsibility

### Présentation

Le patron de conception Chain of Responsibility permet à la requête
d'un client d'être transmise à travers une chaîne de gestionnaires
(handlers) qui peuvent faire suivre ou rejeter la requête.

Dans le cas d'un site e-commerce Lego, on peut imaginer plusieurs
gestionnaires. Un gestionnaire pour s'occuper de la partie authentification,
un autre pour la partie paiement et un dernier pour la partie livraison.

| Avantages                                                                  | Inconvénients                                                                    |
|----------------------------------------------------------------------------|----------------------------------------------------------------------------------|
| Flexibilité dynamique et contrôle de l'ordre d'exécution des gestionnaires | Avec un grand nombre de gestionnaires, les performances peuvent être réduites    |
| Chaque gestionnaire effectue une seule tâche permettant sa réutilisation   | Une mauvaise implémentation des gestionnaires peut causer une perte des requêtes |
| La couche d'abstraction cache la logique métier à l'émetteur de la requête | L'implémentation ou le débogage des gestionnaires peut s'avérer assez complexe   |

### Explication

Le patron de conception chain of responsability a été choisi parce qu'il nous permet de réduire la
duplication de code, de favoriser la réutilisation des handlers et enfin de faciliter la maintenance.
Ce patron de conception est particulièrement adapté à un site e-commerce puisque nous faisons
ee nombreuses vérifications comme au moment de l'inscription, de la commande ou de la livraison.

En UML, cela se traduit par la création d'une interface Handler avec deux méthodes : setNext et handle.
Une classe abstraite qui implémente l'interface permet la création de nouveaux handlers.

![chain-of-responsability.png](img/chain-of-responsability.png)

### Implémentation Naïve

```php
/*
 * Implémentation naïve de la classe ProductController. Cette
 * manière de coder n'est pas adaptée à des projets volumineux
 * puisque toute la logique est concentrée dans une seule classe.
 */
class ProductController extends BaseController
{
    public function purchase(): RedirectResponse
    {
        $data = $this->request->getPost([
            'quantity',
            'product_id',
            'user_id',
        ]);

        $product = $this->productModel->find($data['product_id']);

        if (!$product) {
            return redirect()->to('/error');
        }

        if ($product->stock === 0) {
            return redirect()->to('/error');
        }

        $orderId = $this->orderModel->insert($data['user_id']);

        $this->subOrderModel->insert([
            'quantity'   => $data['quantity'],
            'product_id' => $data['product_id'],
            'user_id'    => $data['user_id'],
            'order_id'   => $orderId,
        ]);

        return redirect()->to('/success');
    }
}
```

### Implémentation correcte

```php
/*
 * On définit une interface et une classe abstraite qui nous
 * permettra d'implémenter facilement de nouveaux handlers.
 */
interface Handler
{
    public function setNext(Handler $next): Handler;

    public function handle(array $data): mixed;
}

abstract class AbstractHandler implements Handler
{
    private ?Handler $next;

    public function __construct(?Handler $handler)
    {
        $this->$productModel = $handler;
    }

    public function setNext(Handler $next): Handler
    {
        $this->next = $next;
        return $next;
    }

    public function handle(array $data): mixed
    {
        if ($this->next) {
            return $this->next->handle($data);
        }
        return $data;
    }
}
```

```php
/*
 * On définit tous les handlers dont nous avons besoin. Chaque handler est censé
 * avoir une seule et unique tâche à accomplir pour potentiellement être réutilisé.
 */
class ValidateProductHandler extends AbstractHandler
{
    private ProductModel $productModel;

    public function __construct(ProductModel $productModel)
    {
        $this->$productModel = $productModel;
    }

    public function handle(array $data): mixed
    {
        $product = $this->productModel->find($data['product_id']);

        if (!$product) {
            return redirect()->to('/error');
        }

        return parent::handle($data);
    }
}

class CheckStockHandler extends AbstractHandler
{
    public function handle(array $data): mixed
    {
        if ($data['product']->stock === 0) {
            return redirect()->to('/error');
        }

        return parent::handle($data);
    }
}

class CreateOrderHandler extends AbstractHandler
{
    private OrderModel $orderModel;

    public function __construct(OrderModel $orderModel)
    {
        $this->$orderModel = $orderModel;
    }

    public function handle(array $data): mixed
    {
        $orderId          = $this->orderModel->insert($data['user_id']);
        $data['order_id'] = $orderId;
        return parent::handle($data);
    }
}

class CreateSubOrderHandler extends AbstractHandler
{
    private SubOrderModel $subOrderModel;

    public function __construct(SubOrderModel $subOrderModel)
    {
        $this->$subOrderModel = $subOrderModel;
    }

    public function handle(array $data): mixed
    {
        $this->subOrderModel->insert([
            'quantity'   => $data['quantity'],
            'product_id' => $data['product_id'],
            'user_id'    => $data['user_id'],
            'order_id'   => $data['order_id'],
        ]);
        return redirect()->to('/success');
    }
}
```

```php
/*
 * Et voici le code final de la classe ProductController
 * une fois le design pattern chain of responsability appliqué.
 */
class ProductController extends BaseController
{
    private ProductModel  $productModel;
    private SubOrderModel $subOrderModel;
    private OrderModel    $orderModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->subOrderModel = new SubOrderModel();
        $this->orderModel    = new OrderModel();
    }

    public function purchase(): RedirectResponse
    {
        $data = $this->request->getPost([
            'quantity',
            'product_id',
            'user_id',
        ]);

        // On instancie les différents handlers
        $validateProduct = new ValidateProductHandler($this->productModel);
        $checkStock      = new CheckStockHandler();
        $createOrder     = new CreateOrderHandler($this->orderModel);
        $createSubOrder  = new CreateSubOrderHandler($this->subOrderModel);

        // On lie les différents handlers entre-eux
        // L'ordre de certains handlers est interchangeable
        $validateProduct
            ->setNext($checkStock)
            ->setNext($createOrder)
            ->setNext($createSubOrder);

        // On lance la chaîne des handlers
        $response = $validateProduct->handle($data);

        if (!$response instanceof RedirectResponse) {
            return redirect()->to('/error');
        }

        return $response;
    }
}
```
