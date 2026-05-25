<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phước TECH - Linh Kiện & Giải Pháp Điện Tử</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-tech-dark border-bottom-tech shadow-xs py-2">
    <div class="container">
        
        <a class="navbar-brand tech-logo-wrapper" href="/webbanhang/Product/">
            <div class="logo-icon-box">
                <i class="fas fa-microchip"></i>
                <span class="pulse-dot"></span>
            </div>
            <div class="logo-text">
                <span class="brand-name">PHƯỚC</span>
                <span class="brand-tech">TECH</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 rounded-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link nav-link-tech" href="/webbanhang/Product/shop">
                        <i class="fas fa-store me-1"></i> Cửa hàng
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-tech" href="/webbanhang/Product/">
                        <i class="fas fa-sliders-h me-1"></i> Quản lý hệ thống
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-tech" href="/webbanhang/Product/add">
                        <i class="fas fa-plus-circle me-1"></i> Thêm sản phẩm
                    </a>
                </li>
            </ul>
            
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link position-relative btn-cart-icon-tech" href="/webbanhang/Product/cart">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <?php if(!empty($_SESSION['cart'])): ?>
                            <span class="tech-badge-danger">
                                <?php echo count($_SESSION['cart']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">

<style>
    /* Nền bóng đêm cơ khí và đường viền LED đặc trưng */
    .bg-tech-dark { background-color: #11151c !important; }
    .border-bottom-tech { border-bottom: 3px solid #0056b3; }
    .shadow-xs { box-shadow: 0 2px 8px rgba(0,0,0,.15) !important; }

    /* --- CẤU TRÚC LOGO HIỆN ĐẠI MỚI --- */
    .tech-logo-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none !important;
    }
    
    /* Hộp chứa Icon Vi mạch */
    .logo-icon-box {
        position: relative;
        background: linear-gradient(135deg, #0056b3, #0088ff);
        color: #ffffff;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px; /* Bo góc vuông nhẹ kiểu chip bán dẫn */
        font-size: 1.25rem;
        box-shadow: 0 0 10px rgba(0, 86, 179, 0.4);
    }
    
    /* Chấm tròn bo mạch nhấp nháy phát sáng (Hiệu ứng phần cứng đang chạy) */
    .pulse-dot {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 6px;
        height: 6px;
        background-color: #00ffcc;
        border-radius: 50%;
        box-shadow: 0 0 8px #00ffcc;
    }

    /* Phần Chữ Brand */
    .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1;
    }
    .brand-name {
        font-size: 1.15rem;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: 0.5px;
    }
    .brand-tech {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0088ff;
        letter-spacing: 2.5px; /* Giãn chữ tối giản kiểu sci-fi */
        margin-top: 2px;
    }

    /* --- MENU ĐIỀU HƯỚNG --- */
    .nav-link-tech {
        font-size: 0.85rem;
        font-weight: 600;
        color: #a0aec0 !important;
        padding: 8px 14px !important;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: 0.2s ease;
    }
    .nav-link-tech:hover {
        color: #ffffff !important;
        background-color: #1a202c;
    }
    .nav-link-tech i {
        font-size: 0.95rem;
        color: #0088ff; /* Icon cùng tone với chữ TECH */
    }

    /* --- ICONS GIỎ HÀNG & BADGE SỐ LƯỢNG --- */
    .btn-cart-icon-tech {
        color: #ffffff !important;
        padding: 8px 12px !important;
        border-radius: 4px;
        transition: 0.2s;
    }
    .btn-cart-icon-tech:hover {
        background-color: #1a202c;
        color: #00ffcc !important;
    }
    .tech-badge-danger {
        position: absolute;
        top: 2px;
        right: 2px;
        background-color: #e53e3e;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        min-width: 18px;
        height: 18px;
        padding: 0 4px;
        border-radius: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>