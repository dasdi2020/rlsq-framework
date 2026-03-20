# RLSQ-FRAM Framework

Framework PHP from scratch inspire de Symfony. **Clonez, construisez, deployez.**

```bash
git clone https://github.com/dasdi2020/rlsq-framework.git mon-projet
cd mon-projet
composer install
php -S localhost:8000 -t public
```

Ouvrez http://localhost:8000 et c'est parti.

---

## Demarrage rapide

### 1. Creer un controleur

```php
// src/App/Controller/ArticleController.php
namespace App\Controller;

use RLSQ\Controller\AbstractController;
use RLSQ\Controller\Attribute\Route;
use RLSQ\HttpFoundation\JsonResponse;
use RLSQ\HttpFoundation\Request;
use RLSQ\Security\Attribute\IsGranted;

#[Route('/api/articles')]
class ArticleController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->json(['articles' => []]);
    }

    #[Route('/{id}', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id, Request $request): JsonResponse
    {
        return $this->json(['id' => $id]);
    }

    #[Route('', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        return $this->json(['created' => $data], 201);
    }
}
```

Enregistrez-le dans `public/index.php` :
```php
$routes->addCollection($loader->loadAll([
    \App\Controller\HomeController::class,
    \App\Controller\ArticleController::class,
]));
```

### 2. Creer une entite + migration

```php
// src/App/Entity/Article.php
namespace App\Entity;

use RLSQ\Database\ORM\Mapping\{Entity, Column, Id, GeneratedValue};

#[Entity(table: 'articles')]
class Article
{
    #[Id, Column(type: 'integer'), GeneratedValue]
    public int $id;

    #[Column(type: 'string', length: 255)]
    public string $title;

    #[Column(type: 'text', nullable: true)]
    public ?string $body = null;
}
```

```php
// src/App/Migration/CreateArticlesTable.php
namespace App\Migration;

use RLSQ\Database\Connection;
use RLSQ\Database\Migration\MigrationInterface;

class CreateArticlesTable implements MigrationInterface
{
    public function up(Connection $c): void
    {
        $c->exec('CREATE TABLE articles (id INTEGER PRIMARY KEY AUTOINCREMENT, title VARCHAR(255) NOT NULL, body TEXT, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)');
    }
    public function down(Connection $c): void { $c->exec('DROP TABLE articles'); }
    public function getVersion(): string { return '001'; }
    public function getDescription(): string { return 'Create articles table'; }
}
```

```bash
php bin/console migration:run
```

### 3. Injection automatique dans les controleurs

```php
#[Route('/article/{id}')]
public function show(
    Article $article,       // Entite auto-loaded depuis {id}
    Mailer $mailer,         // Service injecte du Container
    Request $request,       // Requete HTTP
    int $page = 1           // Parametre avec defaut
): Response { }
```

---

## Composants du framework (17)

| Composant | Usage |
|-----------|-------|
| **HttpFoundation** | `Request::create()`, `Response`, `JsonResponse`, `Session` |
| **Routing** | `#[Route('/path', methods: ['GET'])]`, `UrlMatcher`, `UrlGenerator` |
| **HttpKernel** | Cycle Request->Response, 7 evenements kernel |
| **EventDispatcher** | `addListener()`, `addSubscriber()`, priorites |
| **DI Container** | `ContainerBuilder`, autowiring, tags, factories |
| **Controller** | `AbstractController`, `json()`, `redirect()`, `render()` |
| **Security** | `#[IsGranted]`, `#[RequireAuth]`, JWT, 2FA, Firewall, Voters |
| **Database/ORM** | `EntityManager`, `#[Entity]`, `QueryBuilder`, migrations |
| **Form** | `FormBuilder`, 12 types, validation, binding objet |
| **Templating** | `{{ var }}`, `{% if %}`, `{% for %}`, heritage, filtres |
| **Console** | `bin/console`, commandes custom, Table helper |
| **Mailer** | Email builder, queue filesystem, transports SMTP/Log |
| **Config** | Parser YAML, `.env`, TreeBuilder |
| **Profiler** | Web Debug Toolbar (dev) |
| **OpenAPI** | Swagger UI a `/api/docs` |
| **GraphQL** | GraphiQL a `/graphiql` |
| **Plugin** | Systeme de plugins extensible |

---

## Structure

```
mon-projet/
|-- public/index.php        # Point d'entree
|-- bin/console              # CLI
|-- src/
|   |-- RLSQ/               # Framework (ne pas modifier)
|   +-- App/                 # Votre code
|       +-- Controller/
|-- config/                  # Configuration YAML
|-- templates/               # Templates (moteur Twig-like)
|-- frontend/                # Svelte 5 + TailwindCSS + Vite
|-- tests/
|-- .env
+-- composer.json
```

## Commandes

```bash
composer dev                     # Serveur PHP localhost:8000
composer test                    # Tests PHPUnit
php bin/console list             # Commandes disponibles
php bin/console migration:run    # Executer les migrations
php bin/console migration:status # Statut
cd frontend && npm run dev       # Frontend Vite localhost:5173
```

## URLs utiles (en dev)

| URL | Description |
|-----|-------------|
| http://localhost:8000/ | Votre app |
| http://localhost:8000/_welcome | Page d'accueil framework |
| http://localhost:8000/api/docs | Swagger UI |
| http://localhost:8000/api/openapi.json | Spec OpenAPI |
| http://localhost:8000/graphiql | GraphiQL |
| http://localhost:5173 | Frontend Svelte (dev) |

---

**Construit avec RLSQ-FRAM** — Framework PHP from scratch
