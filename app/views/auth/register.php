<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5" style="max-width: 450px;">
    <div class="card shadow-lg border-0 p-4 rounded-4" style="background:#fffafc;">
        <h3 class="text-center fw-bold text-dark mb-4">
            <i class="fas fa-user-plus me-2 text-pink"></i> Đăng Ký Tài Khoản
        </h3>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger small py-2 fw-bold rounded-pill"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($success)): ?>
            <div class="alert alert-success small py-2 fw-bold rounded-pill"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="/Auth/register" method="POST">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Họ tên</label>
                <input type="text" name="name" class="form-control rounded-pill shadow-sm" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Email</label>
                <input type="email" name="email" class="form-control rounded-pill shadow-sm" placeholder="name@example.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Mật khẩu</label>
                <input type="password" name="password" class="form-control rounded-pill shadow-sm" placeholder="Nhập mật khẩu an toàn..." required>
            </div>
            <button type="submit" class="btn btn-pink w-100 fw-bold py-2 shadow-sm rounded-pill">Đăng ký ngay</button>
            
            <div class="text-center mt-3 small">
                <a href="/Auth/login" class="text-decoration-none text-muted hover-back">Đã có tài khoản? Quay lại đăng nhập</a>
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
