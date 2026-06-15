<?php include 'app/views/shares/header.php'; ?>

<div class="bg-light py-5 mb-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #fce1e4, #e0f7fa);">
    <div class="container py-4 text-center">
        <h1 class="display-4 fw-bold mb-2 text-uppercase" style="color:#ff6f91;">🌸 PhuocStore Store</h1>
        <p class="lead mb-0 text-muted">Thế giới công nghệ chính hãng - Giá tốt nhất thị trường</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 sticky-top" style="top: 20px; border-radius: 16px; background:#fffafc;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">
                        <i class="fas fa-th-large me-2" style="color:#6a5acd;"></i>Danh Mục Sản Phẩm
                    </h5>
                    <div class="list-group list-group-flush gap-1">
                        <a href="/Product/shop" class="list-group-item list-group-item-action border-0 rounded-pill <?php echo empty($_GET['category_id']) ? 'active' : ''; ?> px-3 py-2.5" style="background:#ffe4ec;">
                            <i class="fas fa-border-all me-2"></i>Tất cả sản phẩm
                        </a>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <?php $isActive = (isset($_GET['category_id']) && $_GET['category_id'] == $cat->id) ? 'active' : ''; ?>
                                <a href="/Product/shop?category_id=<?php echo $cat->id; ?>" 
                                   class="list-group-item list-group-item-action border-0 rounded-pill px-3 py-2.5 <?php echo $isActive; ?>" style="background:#f0f8ff;">
                                    <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product list -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm mb-4 rounded-4" style="background:#fffafc;">
                <div class="card-body p-3">
                    <form method="GET" action="/Product/shop" class="row g-2 align-items-center">
                        <div class="col-md-9">
                            <input type="text" name="search" class="form-control rounded-pill shadow-sm" 
                                   placeholder="Tìm sản phẩm..." 
                                   value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="col-md-3 mt-2 mt-md-0">
                            <button type="submit" class="btn btn-pink btn-block fw-bold rounded-pill shadow-sm">
                                Tìm kiếm
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-3 shadow-sm rounded-pill">
                <span class="text-muted fw-semibold mb-0">
                    Hiển thị <?php echo count($products); ?> sản phẩm
                </span>
                <?php if(!empty($_GET['category_id']) || !empty($_GET['search'])): ?>
                    <a href="/Product/shop" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3">
                        <i class="fas fa-times-circle me-1"></i> Xóa bộ lọc
                    </a>
                <?php endif; ?>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm rounded-4 product-card" style="background:#ffffff;">
                                <div class="d-flex align-items-center justify-content-center overflow-hidden position-relative rounded-top" style="height: 220px; background:#f0f8ff;">
                                    <?php if (!empty($product->image)): ?>
                                        <img src="/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" 
                                             alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" 
                                             class="img-fluid w-100 h-100 object-fit-cover product-img">
                                    <?php else: ?>
                                        <img src="/images/no-image.png" alt="Không có ảnh" class="img-fluid opacity-40" style="max-height: 120px;">
                                    <?php endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column p-4">
                                    <p class="small text-muted fw-bold mb-1">
                                        <?php echo !empty($product->category_name) ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8') : 'Danh mục'; ?>
                                    </p>
                                    <h5 class="fw-bold mb-2 text-dark">
                                        <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </h5>
                                    <p class="text-muted small mb-4 flex-grow-1">
                                        <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                    <div class="mb-3 border-top pt-3">
                                        <span class="text-pink fw-bold h5 mb-0">
                                            <?php echo number_format((float)$product->price, 0, ',', '.'); ?>đ
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-info flex-fill rounded-pill fw-bold shadow-sm">
                                            <i class="fas fa-cart-plus"></i> Thêm giỏ
                                        </a>
                                        <a href="/Product/buyNow/<?php echo $product->id; ?>" class="btn btn-pink flex-fill rounded-pill fw-bold shadow-sm">
                                            <i class="fas fa-bolt"></i> Mua ngay
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fas fa-search-minus fa-4x opacity-30 mb-3"></i>
                        <h5 class="fw-bold">Không tìm thấy sản phẩm nào!</h5>
                        <p class="small">Vui lòng chọn danh mục khác.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-pink { background-color:#ff6f91; color:#fff; }
    .btn-pink:hover { background-color:#ff4f7d; }
    .product-card:hover { transform: translateY(-5px); transition: all 0.3s ease; }
    .product-img { transition: transform 0.5s ease; }
    .product-card:hover .product-img { transform: scale(1.05); }
    .text-pink { color:#ff6f91; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
