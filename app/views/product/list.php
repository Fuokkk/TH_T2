<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5 bg-light-list-layout p-4 border rounded-1">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-3 border-bottom-tech">
        <h3 class="fw-bold text-dark mb-0 tech-list-title text-uppercase">
            <i class="fas fa-boxes text-primary-tech me-2"></i>Danh Sách Sản Phẩm
        </h3>
        <a href="/webbanhang/Product/add" class="btn btn-add-tech">
            <i class="fas fa-plus-circle me-1"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-xs border-tech bg-white card-product-tech">
                        
                        <div class="img-container-tech border-bottom bg-white p-2">
                            <?php if (!empty($product->image)): ?>
                                <img src="http://localhost:8080/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php else: ?>
                                <img src="http://localhost:8080/webbanhang/images/no-image.png" 
                                     alt="Không có ảnh" class="opacity-40 p-3">
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <span class="badge-cate-tech mb-2">
                                <i class="fas fa-microchip me-1"></i>
                                <?php echo !empty($product->category_name) ? htmlspecialchars($product->category_name, ENT_QUOTES, 'UTF-8') : 'Linh kiện'; ?>
                            </span>

                            <h6 class="card-title-tech mb-2">
                                <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-truncate-2">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h6>

                            <p class="card-desc-tech text-muted text-truncate-2 mb-3">
                                <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <div class="mb-3 mt-auto">
                                <span class="price-tech">
                                    <?php echo number_format((float)$product->price, 0, ',', '.'); ?>đ
                                </span>
                            </div>

                            <div class="d-flex flex-column gap-1.5 pt-2 border-top border-dashed">
                                <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-cart-tech mb-2">
                                    <i class="fas fa-shopping-cart me-1"></i> CHO VÀO GIỎ HÀNG
                                </a>
                                
                                <div class="d-flex gap-2">
                                    <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-action-tech btn-edit-tech flex-fill">
                                        <i class="fas fa-edit me-1"></i> Sửa
                                    </a>
                                    <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>" 
                                       class="btn btn-action-tech btn-delete-tech flex-fill" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm [<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>] không?');">
                                        <i class="fas fa-trash-alt me-1"></i> Xóa
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5 py-5 bg-white border border-tech">
                <div class="text-light-gray mb-3"><i class="fas fa-box-open fa-4x"></i></div>
                <h5 class="fw-bold text-secondary">Hệ thống chưa có sản phẩm nào được tạo!</h5>
                <p class="text-muted small">Vui lòng nhấn nút "Thêm sản phẩm mới" ở phía trên để cập nhật dữ liệu.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Tổng thể layout nền và đường phân cách */
    .bg-light-list-layout { background-color: #f8f9fa; }
    .border-bottom-tech { border-bottom: 2px solid #0056b3; }
    .border-dashed { border-top: 1px dashed #e3e6f0 !important; }
    .text-primary-tech { color: #0056b3 !important; }

    /* Thiết kế vuông vắn cơ khí 4px */
    .border-tech {
        border: 1px solid #e3e6f0 !important;
        border-radius: 4px !important;
    }
    .shadow-xs { box-shadow: 0 2px 4px rgba(0,0,0,.04) !important; }

    /* Tiêu đề trang */
    .tech-list-title {
        font-size: 1.3rem;
        letter-spacing: 0.5px;
    }

    /* Nút thêm mới màu xanh đậm */
    .btn-add-tech {
        background-color: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 9px 20px;
        border-radius: 4px;
        text-transform: uppercase;
        border: none;
        transition: 0.2s;
    }
    .btn-add-tech:hover {
        background-color: #004085;
        color: #ffffff;
    }

    /* Khối bọc Card sản phẩm */
    .card-product-tech {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card-product-tech:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
    }

    /* Khung chứa ảnh tỉ lệ vuông chuẩn chứa linh kiện */
    .img-container-tech {
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .img-container-tech img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Badge danh mục */
    .badge-cate-tech {
        display: inline-block;
        align-self: start;
        background-color: #e6f0fa;
        color: #0056b3;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 3px;
        text-transform: uppercase;
    }

    /* Tiêu đề card sản phẩm */
    .card-title-tech a {
        font-size: 0.9rem;
        font-weight: 600;
        color: #333333;
        text-decoration: none;
        line-height: 1.4;
        display: block;
        height: 40px; /* Giới hạn khung để các card đều nhau */
    }
    .card-title-tech a:hover {
        color: #0056b3 !important;
    }

    /* Mô tả ngắn */
    .card-desc-tech {
        font-size: 0.8rem;
        line-height: 1.4;
        height: 36px;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Giá bán chữ đỏ đậm */
    .price-tech {
        color: #d9534f;
        font-weight: 700;
        font-size: 1.1rem;
    }

    /* Nút Cho vào giỏ hàng */
    .btn-cart-tech {
        background-color: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 8px;
        border-radius: 4px;
        text-align: center;
        border: none;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-cart-tech:hover {
        background-color: #004085;
        color: #ffffff;
    }

    /* Hệ thống nút hành động nhỏ (Sửa/Xóa) */
    .btn-action-tech {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px;
        border-radius: 4px;
        text-align: center;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-edit-tech {
        border: 1px solid #ffc107;
        color: #b58100;
        background-color: transparent;
    }
    .btn-edit-tech:hover {
        background-color: #ffc107;
        color: #333333;
    }
    .btn-delete-tech {
        border: 1px solid #dc3545;
        color: #dc3545;
        background-color: transparent;
    }
    .btn-delete-tech:hover {
        background-color: #dc3545;
        color: #ffffff;
    }

    /* Icon trống */
    .text-light-gray { color: #ccd1d9; }
</style>