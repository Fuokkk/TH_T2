<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5 bg-light-cart-layout p-4 rounded-3 border">
    <h2 class="fw-bold text-dark mb-4 tech-cart-title">
        <i class="fas fa-shopping-cart text-primary-tech me-2"></i>GIỎ HÀNG CỦA BẠN
    </h2>

    <?php if (!empty($cart)): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-xs border-tech p-2 bg-white">
                    <div class="table-responsive">
                        <table class="table table-align-middle mb-0 text-center-cells">
                            <thead>
                                <tr class="bg-tech-header text-white text-uppercase small">
                                    <th scope="col" class="text-start ps-3 py-3">Sản phẩm</th>
                                    <th scope="col" class="py-3" style="width: 120px;">Giá</th>
                                    <th scope="col" class="py-3" style="width: 110px;">Số lượng</th>
                                    <th scope="col" class="text-end pe-3 py-3" style="width: 140px;">Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalCartPrice = 0;
                                foreach ($cart as $id => $item): 
                                    $itemTotal = (float)$item['price'] * (int)$item['quantity'];
                                    $totalCartPrice += $itemTotal;
                                ?>
                                    <tr class="align-middle border-bottom-dashed">
                                        <td class="text-start ps-3 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="img-cart-wrap border mr-3 me-3">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="http://localhost:8080/webbanhang/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid">
                                                    <?php else: ?>
                                                        <img src="http://localhost:8080/webbanhang/images/no-image.png" class="img-fluid opacity-40 p-2">
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <h6 class="product-name-tech mb-0">
                                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-muted fw-semibold">
                                            <?php echo number_format((float)$item['price'], 0, ',', '.'); ?>đ
                                        </td>
                                        
                                        <td>
                                            <span class="badge-qty-tech">
                                                <?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        
                                        <td class="text-end pe-3 fw-bold text-danger-tech">
                                            <?php echo number_format($itemTotal, 0, ',', '.'); ?>đ
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="/webbanhang/Product/shop" class="btn btn-back-shop">
                        <i class="fas fa-angle-left me-2"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-xs border-tech p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-4 border-bottom pb-2 text-uppercase font-size-15">
                        <i class="fas fa-receipt me-2 text-primary-tech"></i>Tóm tắt đơn hàng
                    </h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-secondary small">
                        <span>Tạm tính:</span>
                        <span class="fw-semibold text-dark"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pb-2 text-secondary small border-bottom border-dashed">
                        <span>Phí vận chuyển:</span>
                        <span class="text-success fw-bold"><i class="fas fa-truck me-1"></i>Miễn phí</span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark">Tổng tiền thanh toán:</span>
                        <span class="text-danger-tech fw-black h4 mb-0"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    
                    <a href="/webbanhang/Product/checkout" class="btn btn-checkout-tech">
                        TIẾN HÀNH THANH TOÁN <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="card shadow-xs border-tech py-5 text-center my-2 bg-white">
            <div class="card-body py-5">
                <div class="text-muted mb-4">
                    <i class="fas fa-shopping-basket fa-4x text-light-gray-icon"></i>
                </div>
                <h4 class="fw-bold text-secondary mb-2">Giỏ hàng của bạn đang trống</h4>
                <p class="text-muted small mb-4">Hãy chọn mua thêm các sản phẩm linh kiện điện tử tuyệt vời từ Phước TECH nhé.</p>
                <div class="d-flex justify-content-center">
                    <a href="/webbanhang/Product/shop" class="btn btn-checkout-tech px-4 py-2 w-auto">
                        <i class="fas fa-store me-2"></i> ĐẾN CỬA HÀNG MUA SẮM
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Bảng màu chủ đạo */
    .text-primary-tech { color: #0056b3 !important; }
    .text-danger-tech { color: #d9534f !important; }
    .bg-tech-header { background-color: #0056b3 !important; }
    .bg-light-cart-layout { background-color: #f8f9fa; }
    
    /* Đường viền góc vuông theo phong cách HShop */
    .border-tech {
        border: 1px solid #e3e6f0 !important;
        border-radius: 4px !important;
    }
    .shadow-xs { box-shadow: 0 2px 4px rgba(0,0,0,.04) !important; }

    /* Tiêu đề */
    .tech-cart-title {
        font-size: 1.4rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #0056b3;
        padding-bottom: 8px;
        display: inline-block;
    }
    .font-size-15 { font-size: 15px; }
    .fw-black { font-weight: 900; }

    /* Cấu trúc bảng */
    .table-align-middle td, .table-align-middle th {
        vertical-align: middle !important;
    }
    .border-bottom-dashed {
        border-bottom: 1px dashed #e3e6f0 !important;
    }
    .border-dashed {
        border-bottom: 1px dashed #e3e6f0 !important;
    }

    /* Khung ảnh sản phẩm trong giỏ hàng */
    .img-cart-wrap {
        width: 65px;
        height: 65px;
        min-width: 65px;
        background: #fff;
        padding: 4px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .img-cart-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Tên sản phẩm */
    .product-name-tech {
        font-size: 0.92rem;
        font-weight: 600;
        color: #333;
    }

    /* Badge số lượng kiểu ô vuông */
    .badge-qty-tech {
        display: inline-block;
        background: #fff;
        border: 1px solid #cccccc;
        color: #333;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 4px;
        font-size: 0.9rem;
    }

    /* Nút Tiếp tục mua sắm */
    .btn-back-shop {
        border: 1px solid #0056b3;
        color: #0056b3;
        background: transparent;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 8px 20px;
        border-radius: 4px;
        text-transform: uppercase;
        transition: 0.2s;
    }
    .btn-back-shop:hover {
        background-color: #0056b3;
        color: #fff;
    }

    /* Nút Thanh toán */
    .btn-checkout-tech {
        display: block;
        width: 100%;
        background-color: #0056b3;
        color: white;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 12px;
        border-radius: 4px;
        text-align: center;
        text-decoration: none;
        border: none;
        transition: 0.2s;
    }
    .btn-checkout-tech:hover {
        background-color: #004085;
        color: white;
    }

    /* Icon giỏ hàng trống */
    .text-light-gray-icon { color: #ccd1d9; }
</style>

<?php include 'app/views/shares/footer.php'; ?>