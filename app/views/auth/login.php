<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5" style="max-width: 450px;">
    <div class="card shadow-lg border-0 p-4 rounded-4" style="background:#fffafc;">
        <h3 class="text-center fw-bold text-dark mb-4">
            <i class="fas fa-user-circle me-2 text-pink"></i> Đăng Nhập
        </h3>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger small py-2 fw-bold rounded-pill"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="/Auth/login" method="POST">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Email</label>
                <input type="email" name="email" class="form-control rounded-pill shadow-sm" placeholder="Nhập email của bạn..." required>
            </div>
            
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Mật khẩu</label>
                <input type="password" name="password" class="form-control rounded-pill shadow-sm" placeholder="Nhập mật khẩu..." required>
            </div>
            
            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label text-muted small" for="remember">Ghi nhớ đăng nhập</label>
            </div>
            
            <button type="submit" class="btn btn-pink w-100 fw-bold py-2 shadow-sm rounded-pill">Đăng nhập</button>
            
            <div class="text-center mt-3 small">
                <a href="/Auth/forgotPassword" class="text-decoration-none text-muted">Quên mật khẩu?</a> | 
                <a href="/Auth/register" class="text-decoration-none text-pink fw-bold">Đăng ký thành viên</a>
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
</style>

<?php include 'app/views/shares/footer.php'; ?>
