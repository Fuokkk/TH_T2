<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhuocStore - Thiết Bị Công Nghệ Chính Hãng</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .nav-avatar {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
            border: 1.5px solid #fff;
        }
        .hover-effect:hover {
            color: #ff6f91 !important;
            transition: all 0.2s ease-in-out;
        }
        .badge-cart {
            top: -5px;
            right: -5px;
            font-size: 0.7rem;
            padding: 3px 6px;
        }
        .navbar-pastel {
            background: linear-gradient(135deg, #fce1e4, #e0f7fa);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light navbar-pastel shadow-sm py-2.5">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center text-pink" href="/Product/shop" style="color:#ff6f91;">
            <i class="fas fa-laptop-code me-2 fa-lg text-info"></i> PhuocStore
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-dark hover-effect" href="/Product/shop">
                        <i class="fas fa-store me-1 text-muted"></i> Cửa hàng
                    </a>
                </li>
                
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle fw-bold text-info" href="#" id="adminDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-user-shield me-1"></i> Quản trị hệ thống
                        </a>
                        <div class="dropdown-menu shadow border-0 mt-2 rounded-4" aria-labelledby="adminDropdown">
                            <a class="dropdown-item py-2" href="/Product">
                                <i class="fas fa-boxes me-2 text-secondary"></i> Kho sản phẩm
                            </a>
                            <a class="dropdown-item py-2" href="/Product/add">
                                <i class="fas fa-plus-circle me-2 text-success"></i> Nhập sản phẩm mới
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2" href="/Category/list">
                                <i class="fas fa-th-large me-2 text-info"></i> Danh mục sản phẩm
                            </a>
                            <a class="dropdown-item py-2" href="/Admin/users">
                                <i class="fas fa-users-cog me-2 text-warning"></i> Quản lý thành viên
                            </a>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
            
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-lg-4 mb-3 mb-lg-0">
                    <a class="nav-link position-relative p-2" href="/Product/cart">
                        <i class="fas fa-shopping-cart fa-lg text-dark hover-effect"></i>
                        <?php if(!empty($_SESSION['cart'])): ?>
                            <span class="badge badge-danger badge-pill position-absolute badge-cart shadow-sm">
                                <?php echo count($_SESSION['cart']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <?php 
                                $avatarPath = (!empty($_SESSION['user_avatar']) && file_exists($_SESSION['user_avatar'])) ? $_SESSION['user_avatar'] : 'uploads/avatars/default.png';
                            ?>
                            <img src="/<?php echo $avatarPath; ?>" class="nav-avatar me-2 shadow-sm" alt="User Avatar">
                            <span class="fw-bold me-1"><?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 rounded-4">
                            <a class="dropdown-item py-2" href="/Auth/profile">
                                <i class="fas fa-id-card me-2 text-primary"></i> Hồ sơ cá nhân
                            </a>
                            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                <a class="dropdown-item py-2" href="/Admin/users">
                                    <i class="fas fa-shield-alt me-2 text-warning"></i> Trang quản trị
                                </a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-danger fw-bold" href="/Auth/logout">
                                <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted hover-effect d-flex align-items-center" href="#" id="guestDropdown" role="button" data-toggle="dropdown">
                            <i class="fas fa-user-circle fa-lg me-2 text-dark"></i> Tài khoản
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0 mt-2 rounded-4 p-3">
                            <p class="small text-muted mb-2 text-center">Xin chào khách quý!</p>
                            <a class="btn btn-sm btn-info btn-block fw-bold mb-2 py-2 rounded-pill" href="/Auth/login">
                                <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập
                            </a>
                            <a class="btn btn-sm btn-outline-secondary btn-block fw-bold py-2 rounded-pill" href="/Auth/register">
                                <i class="fas fa-user-plus me-1"></i> Đăng ký thành viên
                            </a>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
