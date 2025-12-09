<?php
require_once __DIR__ . '/../app/config/db.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/RecipeController.php';
require_once __DIR__ . '/../app/controllers/CookbookController.php';
require_once __DIR__ . '/../app/controllers/ContactController.php';
require_once __DIR__ . '/../app/controllers/PageController.php';

$authController = new AuthController($pdo);
$recipeController = new RecipeController($pdo);
$cookbookController = new CookbookController($pdo);
$contactController = new ContactController($pdo);
$pageController = new PageController();

$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'register':
            $alert = $authController->register($_POST);
            break;
        case 'login':
            $alert = $authController->login($_POST);
            break;
        case 'logout':
            $authController->logout();
            header('Location: ' . base_url());
            exit;
        case 'cookbook-create':
            $alert = $cookbookController->store($_POST);
            break;
        case 'contact-submit':
            $alert = $contactController->store($_POST);
            break;
    }
}

$page = $_GET['page'] ?? 'home';
$featuredRecipes = $recipeController->featured();
$cookbookPosts = $cookbookController->index();
$newsFeed = $pageController->newsFeed();
$events = $pageController->events();
$recipes = $recipeController->index();
$resources = $pageController->resources();

include __DIR__ . '/../app/views/layout/header.php';
if ($alert) {
    $class = $alert['success'] ? 'alert-success' : 'alert-error';
    echo '<div class="alert ' . $class . '">' . htmlspecialchars($alert['message']) . '</div>';
}

switch ($page) {
    case 'about':
        include __DIR__ . '/../app/views/pages/about.php';
        break;
    case 'recipes':
        include __DIR__ . '/../app/views/recipes/index.php';
        break;
    case 'cookbook':
        include __DIR__ . '/../app/views/cookbook/index.php';
        break;
    case 'contact':
        include __DIR__ . '/../app/views/contact/index.php';
        break;
    case 'culinary-resources':
        include __DIR__ . '/../app/views/pages/culinary_resources.php';
        break;
    case 'educational-resources':
        include __DIR__ . '/../app/views/pages/educational_resources.php';
        break;
    default:
        include __DIR__ . '/../app/views/pages/home.php';
        break;
}

include __DIR__ . '/../app/views/layout/footer.php';
