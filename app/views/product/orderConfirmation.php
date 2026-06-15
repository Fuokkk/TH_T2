<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 text-center">
            
            <div class="card shadow-lg border-0 p-5 bg-dark text-light" style="border-radius: 20px;">
                <div class="card-body">
                    
                    <div class="text-info mb-4 animate-bounce">
                        <i class="fas fa-check-circle fa-5x shadow-sm rounded-circle p-3 bg-secondary"></i>
                    </div>
                    
                    <h2 class="fw-bold mb-3 text-white">Đặt Hàng Thành Công!</h2>
                    
                    <p class="lead mb-4 text-muted" style="font-size: 1.1rem; line-height: 1.6;">
                        Cảm ơn bạn đã mua sắm tại <strong class="text-info">TechStore</strong>.<br>
                        Đơn hàng của bạn đã được tiếp nhận và đang xử lý để bàn giao cho đơn vị vận chuyển.
                    </p>
                    
                    <div class="bg-secondary p-4 rounded-4 mb-4 text-start small">
                        <h6 class="fw-bold mb-2 text-info"><i class="fas fa-info-circle me-2"></i> Lưu ý nhỏ:</h6>
                        <ul class="mb-0 ps-3 text-light">
                            <li>Nhân viên tư vấn sẽ liên hệ xác nhận qua số điện thoại của bạn trong ít phút.</li>
                            <li>Vui lòng giữ máy để không bỏ lỡ cuộc gọi giao hàng.</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        <a href="/Product/shop" class="btn btn-info btn-lg px-4 py-2 fw-bold rounded-pill shadow-sm">
                            <i class="fas fa-shopping-bag me-2"></i> Tiếp tục mua sắm
                        </a>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
    .animate-bounce { animation: bounce 2s infinite; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
</style>

<?php include 'app/views/shares/footer.php'; ?>
