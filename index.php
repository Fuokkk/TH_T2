<?php
// 1. Khởi động Session
session_start();

// 2. Nhúng các file cấu hình và Helper
require_once 'app/config/database.php';
require_once 'app/helpers/AuthHelper.php';

// 3. Kết nối Database & Check Login
$dbForAuth = (new Database())->getConnection();
AuthHelper::checkLogin($dbForAuth);

// 4. Xử lý URL (Đã sửa: Tách bỏ Query String)
$urlRaw = $_GET['url'] ?? '';
$urlPath = explode('?', $urlRaw)[0]; 
$urlPath = rtrim($urlPath, '/');
$urlPath = filter_var($urlPath, FILTER_SANITIZE_URL);
$url = explode('/', $urlPath);

if (isset($url[0]) && strtolower($url[0]) === 'webbanhang') {
    array_shift($url); 
}

// 5. Bộ định tuyến (Router)
// ---------------------------------------------------------
// Xử lý API (RESTful)
if (isset($url[0]) && strtolower($url[0]) === 'api') {
    $controllerName = 'ApiController';
    $apiMethod = isset($url[1]) ? strtolower($url[1]) : 'products'; 

    if ($apiMethod === 'login') {
        $action = 'login';
        $params = [];
    } elseif ($apiMethod === 'categories') {
        $action = 'categories';
        $params = (isset($url[2]) && $url[2] != '') ? [$url[2]] : [];
    } elseif ($apiMethod === 'cart') {
        $action = 'cart';
        $params = (isset($url[2]) && $url[2] != '') ? [$url[2]] : [];
    } elseif ($apiMethod === 'orders') {
        // ĐÃ THÊM: Định tuyến xử lý đơn hàng
        $action = 'orders';
        $params = (isset($url[2]) && $url[2] != '') ? [$url[2]] : [];
    } else {
        $action = 'products';
        $params = (isset($url[2]) && $url[2] != '') ? [$url[2]] : [];
    }
} 
// Xử lý WEB (MVC)
else {
    $controllerName = isset($url[0]) && $url[0] != '' ? ucfirst(strtolower($url[0])) . 'Controller' : 'ProductController';
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    $params = array_slice($url, 2);
}

// 6. Kiểm tra & Gọi Controller
$controllerPath = 'app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerPath)) {
    header("HTTP/1.0 404 Not Found");
    die('Lỗi hệ thống: Phân hệ không tồn tại (File: ' . $controllerPath . ')');
}

require_once $controllerPath;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    header("HTTP/1.0 404 Not Found");
    die('Lỗi hệ thống: Hành động không tồn tại.');
}

// 7. Thực thi action
call_user_func_array([$controller, $action], $params);
?>