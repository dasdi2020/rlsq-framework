<?php

declare(strict_types=1);

use RLSQ\Controller\Attribute\AttributeRouteLoader;
use RLSQ\HttpFoundation\Request;
use RLSQ\HttpFoundation\Response;
use RLSQ\HttpKernel\WelcomePage;
use RLSQ\Kernel;
use RLSQ\Routing\Route;

require_once dirname(__DIR__) . '/vendor/autoload.php';

// --- Boot Kernel ---
$kernel = new Kernel(dirname(__DIR__));
$kernel->boot();

$container = $kernel->getContainer();
$routes = $container->get('route_collection');

// --- Enregistrez vos controleurs ici ---
$loader = new AttributeRouteLoader();
$routes->addCollection($loader->loadAll([
    \App\Controller\HomeController::class,
    // Ajoutez vos controleurs...
]));

// --- Page d'accueil du framework (supprimez-la quand vous avez vos propres routes) ---
$routes->add('welcome', new Route('/_welcome', [
    '_controller' => function () use ($routes): Response {
        $infos = [];
        foreach ($routes->all() as $name => $route) {
            $ctrl = $route->getController();
            $infos[$name] = [
                'path' => $route->getPath(),
                'methods' => $route->getMethods() ?: ['ANY'],
                'controller' => is_string($ctrl) ? $ctrl : (is_callable($ctrl) ? 'Closure' : 'N/A'),
            ];
        }

        return new Response(WelcomePage::render($infos), 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    },
]));

// --- OpenAPI + Swagger UI ---
$routes->add('openapi_spec', new Route('/api/openapi.json', [
    '_controller' => function () use ($routes): \RLSQ\HttpFoundation\JsonResponse {
        $gen = new \RLSQ\OpenApi\OpenApiGenerator('Mon API', '1.0.0');
        return new \RLSQ\HttpFoundation\JsonResponse($gen->generateFromRoutes($routes));
    },
], ['GET']));

$routes->add('swagger_ui', new Route('/api/docs', [
    '_controller' => fn () => new Response(\RLSQ\OpenApi\SwaggerUi::render('/api/openapi.json'), 200, ['Content-Type' => 'text/html']),
], ['GET']));

// --- GraphQL ---
$gqlSchema = new \RLSQ\GraphQL\Schema();
$gqlSchema->addQuery('hello', new \RLSQ\GraphQL\FieldDefinition(
    'String!',
    fn ($ctx, $args) => 'Hello ' . ($args['name'] ?? 'World'),
));
$gqlExecutor = new \RLSQ\GraphQL\Executor($gqlSchema);

$routes->add('graphql', new Route('/graphql', [
    '_controller' => function (Request $r) use ($gqlExecutor): \RLSQ\HttpFoundation\JsonResponse {
        $body = json_decode($r->getContent(), true) ?? [];
        return new \RLSQ\HttpFoundation\JsonResponse($gqlExecutor->execute($body['query'] ?? '', $body['variables'] ?? []));
    },
], ['POST']));

$routes->add('graphiql', new Route('/graphiql', [
    '_controller' => fn () => new Response(\RLSQ\GraphQL\GraphiQL::render('/graphql'), 200, ['Content-Type' => 'text/html']),
], ['GET']));

// --- Handle ---
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
