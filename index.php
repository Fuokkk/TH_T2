<?php
// Cấu hình hiển thị lỗi đầy đủ để dễ Debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Phân tích đường dẫn URL loại bỏ thư mục gốc /project1
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = str_replace('/project1', '', $requestUri);
$url = trim($url, '/');

$urlParts = explode('/', $url);

// Xác định Controller và Action tương ứng
$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'ProductController';
$actionName = !empty($urlParts[1]) ? $urlParts[1] : 'index';
$param = !empty($urlParts[2]) ? $urlParts[2] : null;

$controllerFile = "app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    
    if (method_exists($controller, $actionName)) {
        if ($param !== null) {
            $controller->$actionName($param);
        } else {
            $controller->$actionName();
        }
    } else {
        echo "<h3>404 - Hành động '" . htmlspecialchars($actionName) . "' không tồn tại trong " . htmlspecialchars($controllerName) . "</h3>";
    }
} else {
    echo "<h3>404 - Không tìm thấy file Controller: " . htmlspecialchars($controllerFile) . "</h3>";
}
?>