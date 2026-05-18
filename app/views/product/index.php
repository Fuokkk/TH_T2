<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cửa Hàng Linh Kiện Máy Tính</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* CSS FIX HIỂN THỊ FULL ẢNH BANNER KHÔNG BỊ VỠ / CO GIÃN SAI TỶ LỆ */
        .hero-banner {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), 
                        url('/project1/public/images/banner-pc.jpg') no-repeat center center;
            
            /* Cực kỳ quan trọng: Ép ảnh phủ kín 100% chiều ngang và chiều cao của khối */
            background-size: cover;
            
            /* Tự động điều chỉnh tiêu điểm ảnh vào giữa khung hình */
            background-position: center;
            
            /* Tạo không gian đệm rộng rãi cho phần chữ hiển thị bên trong banner */
            padding: 100px 0;
            width: 100%;
        }
        
        .product-card img {
            transition: transform 0.2s;
        }
        .product-card:hover img {
            transform: scale(1.05);
        }
        /* Fix lỗi chữ mô tả dài ngắn không đều làm lệch chiều cao card */
        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
        .text-truncate-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/project1/"><i class="bi bi-laptop me-2"></i>TECH STORE</a>
        <div class="d-flex ms-auto gap-2">
            <a href="/project1/product/list" class="btn btn-warning btn-sm fw-bold"><i class="bi bi-gear-fill me-1"></i> Trang Quản Trị (Admin)</a>
        </div>
    </div>
</nav>

<div class="hero-banner text-white text-center shadow-sm d-flex align-items-center">
    <div class="container">
        <h1 class="display-4 fw-bold text-uppercase tracking-wide" style="text-shadow: 3px 3px 6px rgba(0,0,0,0.8);">HỆ THỐNG LINH KIỆN MÁY TÍNH CAO CẤP</h1>
        <p class="lead mb-0 fw-medium" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.7); font-size: 1.3rem;">Chất lượng uy tín - Cấu hình đỉnh cao - Giá cả siêu tốt</p>
    </div>
</div>

<div class="container mb-5 mt-5">
    <div class="row mb-5 justify-content-center">
        <div class="col-md-8">
            <form method="GET" action="/project1/" class="input-group shadow-sm">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Nhập tên linh kiện, CPU, VGA hoặc từ khóa cần tìm..." value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <button class="btn btn-primary px-4 fw-bold" type="submit"><i class="bi bi-search me-1"></i> Tìm Kiếm</button>
                <?php if(!empty($_GET['search']) || !empty($_GET['category_id'])): ?>
                    <a href="/project1/" class="btn btn-secondary d-flex align-items-center fw-medium">Hủy Lọc</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold py-3"><i class="bi bi-filter-square me-2"></i> DANH MỤC SẢN PHẨM</div>
                <div class="list-group list-group-flush">
                    <a href="/project1/" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo empty($_GET['category_id']) ? 'active' : ''; ?>">
                        <span>Tất cả sản phẩm</span>
                        <i class="bi bi-chevron-right small"></i>
                    </a>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <a href="/project1/?category_id=<?php echo $cat->id; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat->id) ? 'active' : ''; ?>">
                                <span><?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?></span>
                                <i class="bi bi-chevron-right small"></i>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 product-card">
                            <div class="position-relative text-center p-3 bg-white rounded-top">
                                <?php if (!empty($product->image) && file_exists("public/images/" . $product->image)): ?>
                                    <img src="/project1/public/images/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded" style="height: 180px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="bg-light text-center rounded d-flex align-items-center justify-content-center" style="height: 180px;"><i class="bi bi-image text-muted display-4"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-info text-dark mb-2 align-self-start small"><?php echo htmlspecialchars($product->category_name ?? 'Linh kiện', ENT_QUOTES, 'UTF-8'); ?></span>
                                <h6 class="card-title fw-bold text-dark text-truncate-2" style="height: 44px; overflow: hidden;"><?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?></h6>
                                <p class="card-text text-muted small text-truncate-3" style="height: 54px; overflow: hidden;"><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <span class="text-danger fw-bold fs-5"><?php echo number_format($product->price, 2); ?> $</span>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold"><i class="bi bi-cart-plus me-1"></i> Mua</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 w-100 text-center py-5 bg-white rounded shadow-sm">
                        <i class="bi bi-search text-muted display-1 d-block mb-3"></i>
                        <h5 class="text-secondary fw-bold">Không tìm thấy linh kiện máy tính nào phù hợp!</h5>
                        <a href="/project1/" class="btn btn-primary mt-2">Xem Tất Cả Sản Phẩm</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<footer class="bg-light text-center text-lg-start mt-5 border-top shadow-sm">
    <div class="container p-4">
        <div class="row">
            <div class="col-lg-6 col-md-12 mb-4">
                <h5 class="text-uppercase fw-bold text-primary mb-3">Hệ thống quản lý sản phẩm</h5>
                <p class="text-muted small">
                    Hệ thống chuyên cung cấp linh kiện máy tính cao cấp, hỗ trợ kỹ thuật build PC chuyên nghiệp. Giúp bạn theo dõi, lựa chọn và cập nhật thông tin sản phẩm dễ dàng, tiện lợi nhất.
                </p>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-uppercase fw-bold mb-3">Liên kết nhanh</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="/project1/" class="text-dark text-decoration-none small"><i class="bi bi-house-door me-1"></i> Trang chủ mua sắm</a></li>
                    <li><a href="/project1/product/list" class="text-dark text-decoration-none small"><i class="bi bi-person-workspace me-1"></i> Hệ thống quản trị kho</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-uppercase fw-bold mb-3">Kết nối với chúng tôi</h5>
                <a href="#" class="text-dark me-3 fs-4"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-dark me-3 fs-4"><i class="bi bi-youtube"></i></a>
                <a href="#" class="text-dark fs-4"><i class="bi bi-instagram"></i></a>
            </div>
        </div>
    </div>
    <div class="text-center p-3 bg-dark text-white fw-medium small">
        © 2026 Quản lý sản phẩm - TECH STORE. All rights reserved.
    </div>
</footer>

</body>
</html>