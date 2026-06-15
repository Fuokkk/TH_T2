<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Form giao hàng -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; background-color: #ffffff;">
                <div class="card-header bg-transparent border-bottom-0 text-center py-4">
                    <h4 class="fw-bold text-dark mb-0">
                        <i class="fas fa-shipping-fast text-info me-2"></i> Thông tin giao hàng
                    </h4>
                </div>
                <div class="card-body px-5 py-4">
                    <form method="POST" action="/Product/processCheckout" id="checkout-form">
                        
                        <div class="mb-4">
                            <label for="name" class="fw-semibold text-secondary">Họ và tên người nhận</label>
                            <input type="text" id="name" name="name" class="form-control form-control-lg rounded-pill" placeholder="Nguyễn Văn A" required>
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="fw-semibold text-secondary">Số điện thoại</label>
                            <input type="text" id="phone" name="phone" class="form-control form-control-lg rounded-pill" placeholder="0912345678" required>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="fw-semibold text-secondary">Địa chỉ nhận hàng</label>
                            <textarea id="address" name="address" class="form-control rounded-4" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện..." required></textarea>
                        </div>

                        <div class="bg-light p-4 rounded-4 mb-4">
                            <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-credit-card me-2"></i> Phương thức thanh toán</h6>
                            <div class="form-check">
                                <input type="radio" id="paymentMethod1" name="paymentMethod" class="form-check-input" checked>
                                <label class="form-check-label" for="paymentMethod1">Thanh toán khi nhận hàng (COD)</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="/Product/cart" class="text-decoration-none text-muted fw-bold">
                                <i class="fas fa-chevron-left me-1"></i> Quay lại giỏ hàng
                            </a>
                            <button type="submit" class="btn btn-info btn-lg px-5 fw-bold rounded-pill shadow-sm">
                                Xác nhận đặt hàng
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Đơn hàng -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; background-color: #fdfdfd;">
                <div class="card-header bg-transparent border-bottom-0 text-center py-4">
                    <h5 class="fw-bold text-dark mb-0">Đơn hàng của bạn</h5>
                </div>
                <div class="card-body p-4" style="max-height: 420px; overflow-y: auto;">
                    <?php 
                    $total = 0;
                    if (!empty($_SESSION['cart'])): 
                        foreach ($_SESSION['cart'] as $item): 
                            $subtotal = (float)$item['price'] * (int)$item['quantity'];
                            $total += $subtotal;
                    ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="position-relative">
                                <div class="bg-light rounded-pill overflow-hidden d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid object-fit-cover w-100 h-100">
                                    <?php else: ?>
                                        <img src="/images/no-image.png" class="img-fluid opacity-50" style="max-height: 30px;">
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-info rounded-pill position-absolute" style="top: -10px; right: -10px;">
                                    <?php echo $item['quantity']; ?>
                                </span>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <h6 class="mb-0 small fw-bold text-dark text-truncate" style="max-width: 180px;"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h6>
                            </div>
                            <div class="text-end">
                                <span class="small fw-bold text-secondary"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                            </div>
                        </div>
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </div>

                <div class="p-4 border-top">
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Phí vận chuyển:</span>
                        <span class="text-success fw-bold">Miễn phí</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="h5 fw-bold text-dark mb-0">Tổng cộng:</span>
                        <span class="h4 fw-bold text-danger mb-0"><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                    </div>
                </div>
            </div>

            <div class="mt-3 text-center text-muted small">
                <i class="fas fa-lock me-1"></i> Thông tin của bạn được bảo mật
            </div>
        </div>
    </div>
</div>

<style>
    .object-fit-cover { object-fit: cover; }
    .form-control:focus { border-color: #0dcaf0; box-shadow: none; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #bbb; border-radius: 10px; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
