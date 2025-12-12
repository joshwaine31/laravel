<?php



$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$route = str_replace($script_name, '', $request_uri);
if (empty($route) || $route === '/') {
    $route = '/';
}


function processBlade($content) {
    
    $content = preg_replace("/\{\{\s*([^}]+)\s*\}\}/", "<?php echo htmlspecialchars(\$1, ENT_QUOTES, 'UTF-8'); ?>", $content);
    
    
    $content = preg_replace("/@if\s*\(\s*(.+?)\s*\)/", "<?php if(\$1): ?>", $content);
    $content = preg_replace("/@else/", "<?php else: ?>", $content);
    $content = preg_replace("/@endif/", "<?php endif; ?>", $content);
    
    
    $content = preg_replace("/@foreach\s*\(\s*(.+?)\s+as\s+(.+?)\s*\)/", "<?php foreach(\$1 as \$2): ?>", $content);
    $content = preg_replace("/@endforeach/", "<?php endforeach; ?>", $content);
    
    
    $content = str_replace("@csrf", "", $content);
    
    return $content;
}


function view($name, $data = []) {
    extract($data);
    $file = dirname(__DIR__) . "/resources/views/$name.blade.php";
    if (!file_exists($file)) {
        http_response_code(404);
        return "View not found: $name";
    }
    
    
    $viewContent = file_get_contents($file);
    $viewContent = processBlade($viewContent);
    
    
    ob_start();
    eval("?>" . $viewContent);
    $content = ob_get_clean();
    
    
    $layoutFile = dirname(__DIR__) . "/resources/views/layouts/app.blade.php";
    $layoutContent = file_get_contents($layoutFile);
    $layoutContent = processBlade($layoutContent);
    
    ob_start();
    eval("?>" . $layoutContent);
    return ob_get_clean();
}

function asset($path) {
    
    return '/' . $path;
}

function route($name) {
    $routes = [
        'home' => '/',
        'products' => '/products',
        'about' => '/about',
        'contact' => '/contact'
    ];
    return $routes[$name] ?? '/';
}

class Route {
    public static $currentRoute = 'home';
    
    public static function currentRouteName() {
        return self::$currentRoute;
    }
}


$route_map = [
    '/' => ['view' => 'landing', 'name' => 'home'],
    '/products' => ['view' => 'products', 'name' => 'products'],
    '/about' => ['view' => 'about', 'name' => 'about'],
    '/contact' => ['view' => 'contact', 'name' => 'contact']
];


$view_name = null;
foreach ($route_map as $path => $config) {
    if ($route === $path) {
        $view_name = $config['view'];
        Route::$currentRoute = $config['name'];
        break;
    }
}

if ($view_name === null) {
    http_response_code(404);
    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>Route not found: " . htmlspecialchars($route) . "</p>";
    exit;
}


header('Content-Type: text/html; charset=utf-8');
echo view($view_name);
