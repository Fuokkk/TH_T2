<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php 
    $search_keyword = isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : '';
    $current_cat_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';
    $current_sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
?>

<div class="container-fluid p-0 mb-5 bg-light-gray">

    <div class="maker-banner text-white py-5 position-relative overflow-hidden">
        <div class="container py-5 text-center text-md-start position-relative z-index-2">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="display-3 fw-black text-uppercase tracking-wider text-gradient mb-2">Phước TECH</h1>
                    <h2 class="h3 fw-bold text-light mb-3">BẠN "CHẾ" GÌ HÔM NAY?</h2>
                    <p class="lead text-white-50 mb-4">Linh kiện điện tử & Robot - Thế giới sáng tạo của Maker</p>
                    
                    <div class="search-box-custom shadow-lg">
                        <form action="/webbanhang/Product/shop" method="GET" class="d-flex bg-white rounded-pill p-1">
                            <?php if(!empty($current_cat_id)): ?>
                                <input type="hidden" name="category_id" value="<?php echo $current_cat_id; ?>">
                            <?php endif; ?>
                            
                            <input type="text" name="search" class="form-control border-0 px-4 rounded-pill" 
                                   placeholder="Nhập tên linh kiện, sản phẩm cần tìm..." 
                                   value="<?php echo $search_keyword; ?>">
                            <button type="submit" class="btn btn-primary-custom rounded-pill px-4">
                                <i class="fas fa-search me-2"></i> Tìm kiếm
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block text-center position-relative">
                    <i class="fas fa-microchip tech-bg-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-4">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="service-badge-card">
                    <i class="fas fa-shipping-fast text-primary"></i>
                    <span>Giao hàng nhanh</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="service-badge-card">
                    <i class="fas fa-headset text-primary"></i>
                    <span>Tư vấn chuyên nghiệp</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="service-badge-card">
                    <i class="fas fa-award text-primary"></i>
                    <span>Sản phẩm chất lượng</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="service-badge-card">
                    <i class="fas fa-credit-card text-primary"></i>
                    <span>Thanh toán linh hoạt</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row g-4">
            
            <div class="col-lg-3">
                <div class="card shadow-sm border-0 sticky-top category-sidebar">
                    <div class="card-body p-3">
                        <h5 class="sidebar-title">
                            <i class="fas fa-bars me-2"></i> DANH MỤC SẢN PHẨM
                        </h5>
                        <div class="list-group list-group-flush mt-2">
                            <a href="/webbanhang/Product/shop<?php echo !empty($search_keyword) ? '?search='.$search_keyword : ''; ?>" 
                               class="list-group-item list-group-item-action <?php echo empty($current_cat_id) ? 'active' : 'text-dark'; ?>">
                                <i class="fas fa-th-large me-2"></i> Tất cả sản phẩm
                            </a>
                            
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <?php 
                                        // Tạo link giữ lại từ khóa tìm kiếm khi bấm chuyển danh mục
                                        $link = "/webbanhang/Product/shop?category_id=" . $cat->id;
                                        if(!empty($search_keyword)) { $link .= "&search=" . $search_keyword; }
                                        
                                        $is_active = ($current_cat_id == $cat->id);
                                    ?>
                                    <a href="<?php echo $link; ?>" 
                                       class="list-group-item list-group-item-action <?php echo $is_active ? 'active' : 'text-dark'; ?>">
                                        <i class="fas <?php echo $is_active ? 'fa-folder-open text-primary' : 'fa-angle-right text-muted'; ?> me-2"></i>
                                        <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 bg-white p-3 rounded shadow-xs border">
                    <div>
                        <span class="text-secondary fw-bold">Hiện có: <span class="text-primary"><?php echo count($products); ?></span> sản phẩm</span>
                        <?php if(!empty($search_keyword) || !empty($current_cat_id)): ?>
                            <div class="mt-1">
                                <small class="text-muted">Đang lọc theo:</small>
                                <?php if(!empty($search_keyword)): ?>
                                    <span class="badge bg-secondary px-2 py-1 ms-1">Từ khóa: "<?php echo $search_keyword; ?>"</span>
                                <?php endif; ?>
                                <a href="/webbanhang/Product/shop" class="text-danger small ms-2 text-decoration-none"><i class="fas fa-times-circle"></i> Xóa bộ lọc</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <select class="form-select form-select-sm" style="width: auto; min-width: 180px;" onchange="location = this.value;">
                        <?php 
                            $base_url = "/webbanhang/Product/shop?1=1";
                            if(!empty($current_cat_id)) $base_url .= "&category_id=".$current_cat_id;
                            if(!empty($search_keyword)) $base_url .= "&search=".$search_keyword;
                        ?>
                        <option value="<?php echo $base_url; ?>&sort=newest" <?php echo $current_sort == 'newest' ? 'selected' : ''; ?>>Sắp xếp: Mới nhất</option>
                        <option value="<?php echo $base_url; ?>&sort=price_asc" <?php echo $current_sort == 'price_asc' ? 'selected' : ''; ?>>Giá: Thấp đến Cao</option>
                        <option value="<?php echo $base_url; ?>&sort=price_desc" <?php echo $current_sort == 'price_desc' ? 'selected' : ''; ?>>Giá: Cao đến Thấp</option>
                    </select>
                </div>

                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col">
                                <div class="card h-100 product-card-hshop">
                                    
                                    <div class="product-img-wrap">
                                        <?php if (!empty($product->image)): ?>
                                            <img src="http://localhost:8080/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" 
                                                 alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" 
                                                 class="img-fluid product-img">
                                        <?php else: ?>
                                            <img src="http://localhost:8080/webbanhang/images/no-image.png" 
                                                 alt="Không có ảnh" class="img-fluid opacity-50 p-4">
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-body p-2 d-flex flex-column">
                                        <h6 class="product-title-hshop">
                                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" title="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                        </h6>

                                        <div class="mt-auto pt-2">
                                            <p class="product-price-hshop mb-2">
                                                <?php echo number_format((float)$product->price, 0, ',', '.'); ?>đ
                                            </p>
                                            
                                            <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" class="btn-buy-now">
                                                <i class="fas fa-shopping-cart me-1"></i> Giỏ hàng
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5 text-muted bg-white border rounded">
                            <i class="fas fa-search-minus fa-3x mb-3 text-secondary"></i>
                            <h5>Không tìm thấy linh kiện phù hợp!</h5>
                            <p class="small text-muted mb-0">Thử tìm kiếm với từ khóa khác hoặc quay lại danh mục gốc.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Tổng quan nền */
    .bg-light-gray { background-color: #f4f6f9; }

    /* Banner xanh đậm phối màu công nghệ */
    .maker-banner {
        background: linear-gradient(135deg, #09203f 0%, #134e5e 100%);
        box-shadow: inset 0 -10px 20px rgba(0,0,0,0.1);
    }
    .fw-black { font-weight: 900; }
    .tracking-wider { letter-spacing: 2px; }
    .text-gradient {
        background: linear-gradient(45deg, #ffffff, #00d2ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .tech-bg-icon {
        font-size: 15rem;
        color: rgba(255, 255, 255, 0.04);
        position: absolute;
        top: -50px;
        right: 20px;
    }

    /* Thanh tìm kiếm */
    .search-box-custom { max-width: 550px; }
    .btn-primary-custom {
        background-color: #0056b3;
        border: none;
        color: white;
        transition: 0.2s;
    }
    .btn-primary-custom:hover { background-color: #004085; }

    /* 4 Ô cam kết dịch vụ viền xanh mỏng */
    .service-badge-card {
        background: #ffffff;
        border: 1px solid #0056b3;
        border-radius: 4px;
        padding: 12px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #333;
    }
    .service-badge-card i { font-size: 1.2rem; }

    /* Sidebar danh mục kiểu HShop */
    .category-sidebar { border-radius: 4px; border: 1px solid #e3e6f0; }
    .sidebar-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: white;
        background-color: #0056b3;
        padding: 10px;
        margin: -16px -16px 10px -16px;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
    }
    .category-sidebar .list-group-item {
        font-size: 0.9rem;
        font-weight: 500;
        padding: 10px 12px;
        border-bottom: 1px dashed #ebedf4 !important;
        transition: 0.2s;
    }
    /* Đổi màu chữ highlight khi chuyên mục active */
    .category-sidebar .list-group-item.active {
        background-color: #e6f0fa !important;
        color: #0056b3 !important;
        font-weight: 700;
    }

    /* Thẻ sản phẩm vuông vắn tối ưu diện tích giống ảnh */
    .product-card-hshop {
        border: 1px solid #e3e6