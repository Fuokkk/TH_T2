<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <h1 class="fw-bold text-light mb-4">
        <i class="fas fa-shopping-cart text-info me-2"></i> Giỏ hàng của bạn
    </h1>

    <?php if (!empty($cart)): ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg bg-dark text-light p-3" style="border-radius: 14px;">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th scope="col">Sản phẩm</th>
                                    <th scope="col" class="text-center">Giá</th>
                                    <th scope="col" class="text-center" style="width: 160px;">Số lượng</th>
                                    <th scope="col" class="text-end">Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalCartPrice = 0;
                                foreach ($cart as $id => $item): 
                                    $itemTotal = (float)$item['price'] * (int)$item['quantity'];
                                    $totalCartPrice += $itemTotal;
                                ?>
                                    <tr>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-secondary rounded overflow-hidden me-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid object-fit-cover w-100 h-100">
                                                    <?php else: ?>
                                                        <img src="/images/no-image.png" class="img-fluid opacity-50" style="max-height: 40px;">
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-white"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-center text-info">
                                            <?php echo number_format((float)$item['price'], 0, ',', '.'); ?>đ
                                        </td>
                                        
                                        <td class="text-center">
                                            <div class="input-group justify-content-center">
                                                <a href="/Product/decreaseCart/<?php echo $id; ?>" class="btn btn-outline-light btn-sm px-2">
                                                    <i class="fas fa-minus"></i>
                                                </a>
                                                <span class="form-control form-control-sm text-center fw-bold bg-dark text-light border-0" style="max-width: 50px;">
                                                    <?php echo htmlspecialchars($item['quantity'], ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                                <a href="/Product/increaseCart/<?php echo $id; ?>" class="btn btn-outline-light btn-sm px-2">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                            </div>
                                        </td>
                                        
                                        <td class="text-end fw-bold text-warning">
                                            <?php echo number_format($itemTotal, 0, ',', '.'); ?>đ
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="/Product/shop" class="btn btn-outline-info px-4 py-2 fw-bold rounded-pill">
                        <i class="fas fa-arrow-left me-1"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-lg border-0 p-4 bg-dark text-light" style="border-radius: 14px; border-left: 4px solid #0dcaf0;">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Tóm tắt đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pb-2 text-muted">
                        <span>Phí vận chuyển:</span>
                        <span class="text-success fw-bold">Miễn phí</span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 pt-2 border-top">
                        <span class="fw-bold h5 mb-0">Tổng cộng:</span>
                        <span class="text-warning fw-bold h4 mb-0"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    
                    <a href="/Product/checkout" class="btn btn-info w-100 btn-lg py-3 fw-bold rounded-pill shadow-sm">
                        Tiến hành thanh toán <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="card shadow-lg border-0 py-5 text-center my-4 bg-dark text-light" style="border-radius: 14px;">
            <div class="card-body py-5">
                <div class="mb-4 opacity-50">
                    <i class="fas fa-shopping-basket fa-4x text-secondary"></i>
                </div>
                <h4 class="fw-bold mb-2">Giỏ hàng của bạn đang trống</h4>
                <p class="text-muted mb-4">Hãy chọn thêm sản phẩm từ cửa hàng nhé.</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="/Product/shop" class="btn btn-info px-4 py-2 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-shopping-bag me-1"></i> Đến cửa hàng
                    </a>
                    <button class="btn btn-secondary px-4 py-2 fw-bold rounded-pill" disabled>
                        <i class="fas fa-credit-card me-1"></i> Thanh toán
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .object-fit-cover { object-fit: cover; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
