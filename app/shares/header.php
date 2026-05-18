<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>PC-SHOP - Quản Lý Hệ Thống</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-4" href="/project1/"><i class="bi bi-laptop me-2"></i>PC-SHOP</a>
        
        <div class="mx-auto" style="width: 50%;">
            <form method="GET" action="/project1/product/list" class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Bạn cần tìm linh kiện gì...?" value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <button class="btn btn-warning" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <div class="d-flex gap-2">
            <a href="/project1/" class="btn btn-light btn-sm fw-bold"><i class="bi bi-house-door"></i> Xem Trang Chủ</a>
            <a href="/project1/product/list" class="btn btn-dark btn-sm fw-bold"><i class="bi bi-person-workspace"></i> Trang Quản Trị</a>
        </div>
    </div>
</nav>

<div class="container-fluid mt-4 px-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold"><i class="bi bi-list-task me-2"></i> DANH MỤC HÀNG</div>
                <div class="list-group list-group-flush">
                    <a href="/project1/product/list" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo empty($_GET['category_id']) ? 'active' : ''; ?>">
                        <span>Tất cả sản phẩm</span>
                        <i class="bi bi-chevron-right small"></i>
                    </a>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <a href="/project1/product/list?category_id=<?php echo $cat->id; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat->id) ? 'active' : ''; ?>">
                                <span><?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                <i class="bi bi-chevron-right small"></i>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">