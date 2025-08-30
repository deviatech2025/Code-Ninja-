<?php
// Pages standalone (login, signup, 404, etc.)
$standalone_page = ["404", "login", "signup"];

// Autoload des controllers
spl_autoload_register(function ($class) {
    $file = __DIR__ . "/app/Controller/$class.php";
    if (file_exists($file)) require $file;
});

// Récupération de la route demandée
$request_uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "/") ?: "/";
$routes = require "./routes/web.php";

if (array_key_exists($request_uri, $routes)) {
    $route = $routes[$request_uri];
} else {
    http_response_code(404);
    $route = "404";
}

// Gestion AJAX pour /search_gaz
if ($request_uri === '/search_gaz' && is_array($route)) {
    header('Content-Type: application/json');
    [$controllerName, $method] = $route;
    $controller = new $controllerName();
    echo json_encode($controller->$method());
    exit;
}

// Routes classiques
if ($route === '404') {
    $page = '404';
} elseif (is_array($route)) {
    [$controllerName, $method] = $route;
    $controller = new $controllerName();
    $page = $controller->$method();

    // Extraire les données du controller pour la vue
    if (property_exists($controller, 'viewData') && !empty($controller->viewData)) {
        extract($controller->viewData);
    }
} else {
    $page = $route;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include "./views/components/head.php"; ?>

    <?php
    if ($page === 'acceuil') {
        echo '<style>
            nav { background-color: white; }
            nav .icon i { color: #88807E; }
            .content {
                width: 100%;
                padding: 0vh 5vw;
                background-image: url("./public/assets/images/mainBackground.jpg");
                background-size: cover;
                background-position: center;
                position: relative;
            }
            .content::before {
                content: "";
                position: absolute;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background-color: rgba(108, 187, 255, 0.4);
                z-index: 1;
            }
        </style>';
    } else {
        echo '<style>
            nav { background-color: #6CBBFF; }
            nav .icon i { color: white; }
            .content {
                width: 100%;
                padding: 0vh 5vw;
                background-color: white;
            }
            .content::before { content: ""; width: 0; height: 0; }
        </style>';
    }
    ?>
</head>

<body>

<?php if (in_array($page, $standalone_page)): ?>

    <!-- Pages standalone -->
    <?php include "./views/pages/{$page}.php"; ?>

<?php else: ?>

    <!-- Loader full-screen -->
    <div id="loader-screen" style="
        position: fixed;
        top:0; left:0; width:100%; height:100%;
        background-color:#6CBBFF; display:flex;
        flex-direction:column; justify-content:center; align-items:center;
        z-index:9999;
    ">
        <div class="spinner-border text-primary" role="status" style="width:4rem; height:4rem;"></div>
        <div id="loader-messages" class="mt-3 text-center" style="
            min-height:2rem; font-weight:bold; color:#fff; opacity:0; transition: opacity 0.5s;font-size:2.2rem;
        ">Chargement...</div>
        <div style="position:absolute; bottom:20px;">
            <img src="./public/assets/images/logoGaz.jpg" alt="GazNow Logo" style="height:50px;">
        </div>
    </div>

    <!-- Contenu principal -->
    <div id="main-content" style="display:none;">

        <nav>
            <?php include "./views/components/nav.php"; ?>
        </nav>

        <div class="content">
            <?php
            if (empty($page)) {
                echo '<h2>Erreur : page introuvable</h2>';
            } elseif ($page === '404') {
                echo '<h2>404 - Page non trouvée</h2>';
            } else {
                $pagePath = "views/pages/{$page}.php";
                if (file_exists($pagePath)) {
                    include $pagePath;
                } else {
                    echo '<h2>Erreur : page introuvable</h2>';
                }
            }
            ?>
        </div>

        <div class="info">
            <?php include "./views/components/footer.php"; ?>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const loader = document.getElementById('loader-screen');
        const mainContent = document.getElementById('main-content');
        const msgDiv = document.getElementById('loader-messages');

        const messages = [
            "Chargement des donnees...",
            "Connexion à la base de données...",
            "Bienvenue a GazNow.."

        ];

        let i = 0;
        const msgInterval = setInterval(() => {
            if (i < messages.length) {
                msgDiv.style.opacity = 0;
                setTimeout(() => {
                    msgDiv.textContent = messages[i];
                    msgDiv.style.opacity = 1;
                    i++;
                }, 500);
            } else {
                clearInterval(msgInterval);
            }
        }, 2000); // messages toutes les 2s pour 8s total

        setTimeout(() => {
            loader.style.display = 'none';
            mainContent.style.display = 'block';
        }, 8000);
    });
    </script>

<?php endif; ?>

</body>
</html>
