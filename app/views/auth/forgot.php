<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5" style="max-width: 450px;">
    <div class="card shadow-lg border-0 p-4 rounded-4" style="background:#fffafc;">
        <h4 class="text-center fw-bold text-dark mb-3">
            <i class="fas fa-unlock-alt me-2 text-pink"></i> Quên Mật Khẩu
        </h4>
        <p class="text-muted small text-center mb-4">
            Nhập email đăng ký tài khoản, hệ thống sẽ kiểm tra và gửi link đặt lại mật khẩu.
        </p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger small py-2 fw-bold rounded-pill"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($success)): ?>
            <div class="alert alert-success small py-2 fw-bold rounded-pill"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="/Auth/forgotPassword" method="POST">
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Địa chỉ Email</label>
                <input type="email" name="email" class="form-control rounded-pill shadow-sm" required placeholder="name@example.com">
            </div>
            
            <button type="submit" class="btn btn-pink w-100 fw-bold py-2 shadow-sm rounded-pill">
                Tìm tài khoản
            </button>
            
            <div class="text-center mt-3 small">
                <a href="/Auth/login" class="text-decoration-none text-muted hover-back">Quay lại đăng nhập</a>
            </div>
        </form>
    </div>
</div>

<style>
    .btn-pink { background-color:#ff6f91; color:#fff; }
    .btn-pink:hover { background-color:#ff4f7d; }
    .text-pink { color:#ff6f91; }
    .form-control:focus {
        border-color:#ff6f91;
        box-shadow:0 0 0 0.25rem rgba(255,111,145,0.25);
    }
    .hover-back:hover { color:#ff6f91 !important; transition:color 0.2s ease-in-out; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
