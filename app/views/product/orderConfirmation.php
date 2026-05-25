<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-xs border-tech text-center bg-white p-4 p-sm-5">
                
                <div class="success-icon-wrap-tech mb-4">
                    <i class="fas fa-check-circle text-primary-tech"></i>
                </div>
                
                <h3 class="fw-bold text-dark text-uppercase tracking-wider mb-3 header-success-tech">
                    Xác nhận đơn hàng thành công
                </h3>
                
                <div class="px-md-3 mb-4">
                    <p class="text-secondary small-tech mb-2">
                        Cảm ơn bạn đã tin tưởng và lựa chọn sản phẩm tại <strong>Phước TECH</strong>.
                    </p>
                    <p class="text-muted small">
                        Yêu cầu đặt hàng của bạn đã được hệ thống tiếp nhận và xử lý tự động. Nhân viên kỹ thuật sẽ sớm liên hệ để xác nhận lộ trình giao hàng đến bạn.
                    </p>
                </div>

                <div class="border-bottom border-dashed mb-4"></div>
                
                <div class="d-flex justify-content-center">
                    <a href="/webbanhang/Product/list" class="btn btn-continue-tech">
                        <i class="fas fa-shopping-bag me-2"></i> Tiếp tục mua sắm
                    </a>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

<style>
    /* Bảng màu và đường viền phẳng */
    .text-primary-tech { color: #0056b3 !important; }
    .border-tech {
        border: 1px solid #e3e6f0 !important;
        border-radius: 4px !important; /* Định dạng bo góc vuông nhẹ 4px */
    }
    .border-dashed {
        border-bottom: 1px dashed #e3e6f0 !important;
    }
    .shadow-xs { box-shadow: 0 2px 8px rgba(0,0,0,.05) !important; }
    .tracking-wider { letter-spacing: 0.5px; }

    /* Cấu trúc Icon hoàn thành */
    .success-icon-wrap-tech {
        font-size: 4.5rem;
        line-height: 1;
        display: inline-block;
    }

    /* Tiêu đề chính */
    .header-success-tech {
        font-size: 1.3rem;
        color: #333333 !important;
    }

    /* Căn chỉnh cỡ chữ nội dung */
    .small-tech {
        font-size: 0.95rem;
    }

    /* Nút "Tiếp tục mua sắm" phẳng vuông */
    .btn-continue-tech {
        background-color: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.88rem;
        padding: 10px 30px;
        border-radius: 4px;
        text-transform: uppercase;
        border: none;
        text-decoration: none;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
    }
    .btn-continue-tech:hover {
        background-color: #004085;
        color: #ffffff;
    }
</style>

<?php include 'app/views/shares/footer.php'; ?>