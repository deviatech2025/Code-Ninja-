<?php
session_start();

/**
 * =========================
 * CONFIGURATION DES ROUTES
 * =========================
 */
$standalone_pages = ["login", "404", "register"];

// Normalisation de l’URL
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_uri = rtrim($request_uri, "/") ?: "/";

// Chargement des routes
$routes = require "./routes/web.php";

// Routes protégées
$protected_routes = [
    "/", "/gaz/index", "/gaz/index_distributeur", "/users/index",
    "/gaz/create", "/gaz/store", "/gaz/delete", "/gaz/edit", "/gaz/update",
    "/users/create", "/users/store", "/users/delete", "/users/update",'/gaz/stores',
    "/users/profil","/gaz/update-quantities"
];

// Routes publiques
$public_routes = ["/login", "/register", "/log", "/404"];

// Routes selon rôles
$admin_routes = ["/users/index","/gaz/index", "/users/create","/gaz/store", "/users/store", "/users/delete", "/users/update","/gaz/create", "/gaz/delete", "/gaz/edit", "/gaz/update"];
$distributeur_routes = ["/gaz/index_distributeur", "/gaz/stores","/gaz/update-quantities"];
$common_routes = ["/", "/gaz/index", "/users/profil"];


/**
 * =========================
 * GESTION AUTH / ROLES
 * =========================
 */
if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['user']['role'] ?? null;

    // Si la route est admin mais l’utilisateur n’est pas admin
    if (in_array($request_uri, $admin_routes) && $role !== 'admin') {
        header("Location: /404"); exit();
    }

    // Si la route est distributeur mais l’utilisateur n’est pas distributeur
    if (in_array($request_uri, $distributeur_routes) && $role !== 'distributeur') {
        header("Location: /404"); exit();
    }
}

// Si déjà connecté → empêcher d’accéder à /login ou /log
if (in_array($request_uri, ['/login', '/log']) && !empty($_SESSION['user_id'])) {
    header("Location: /"); exit();
}

// Routes protégées → redirection si non connecté
if (in_array($request_uri, $protected_routes) && empty($_SESSION['user_id'])) {
    header("Location: /login"); exit();
}


/**
 * =========================
 * ROUTING
 * =========================
 */
$route = $routes[$request_uri] ?? "404";

if ($route === "404") {
    http_response_code(404);
    $page = "404";
} elseif (is_array($route)) {
    // Chargement automatique des controllers
    spl_autoload_register(function ($class) {
        $file = "app/controller/$class.php";
        if (file_exists($file)) {
            require $file;
        }
    });

    // Exécution du contrôleur
    [$controllerName, $method] = $route;
    $controller = new $controllerName();
    $page = $controller->$method();

    // Passage des données du contrôleur à la vue
    if (property_exists($controller, 'viewData') && !empty($controller->viewData)) {
        extract($controller->viewData);
    }
} else {
    $page = $route;
}


/**
 * =========================
 * RENDERING (VUES)
 * =========================
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include './views/components/head.php'; ?>
</head>
<body>
<?php if (in_array($page, $standalone_pages)): ?>

    <!-- Page standalone (ex: login, register, 404) -->
    <?php include "./views/pages/{$page}.php"; ?>

<?php else: ?>

    <!-- Layout principal -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="/" class="logo d-flex align-items-center">
                <span class="d-none d-lg-block">GazNow</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>

        <div class="search-bar">
            <form class="search-form d-flex align-items-center" method="POST" action="#">
                <input type="text" name="query" placeholder="Search" title="Enter search keyword">
                <button type="submit" title="Search"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <nav class="header-nav ms-auto">
            <?php include './views/components/nav.php'; ?>
        </nav>
    </header>

    <aside id="sidebar" class="sidebar">
        <?php include "./views/components/aside.php"; ?>
    </aside>

    <main id="main" class="main">
        <?php
        if ($page === '404') {
            echo '<h2>404 - Page non trouvée</h2>';
        } else {
            include "views/pages/{$page}.php";
        }
        ?>
    </main>

    <footer id="footer" class="footer">
        <?php include './views/components/footer.php'; ?>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <?php include './views/components/script.php'; ?>

<?php endif; ?>
</body>
</html>
