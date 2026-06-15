<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="row g-4">
        <!-- Hồ sơ cá nhân -->
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="card shadow-lg border-0 p-4 rounded-4" style="background:#fffafc;">
                <h4 class="fw-bold mb-4 text-dark">
                    <i class="fas fa-user me-2 text-pink"></i> Hồ Sơ Cá Nhân
                </h4>
                
                <?php if(isset($success)): ?>
                    <div class="alert alert-success small py-2 fw-bold rounded-pill"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form action="/Auth/profile" method="POST" enctype="multipart/form-data">
                    <div class="text-center mb-4">
                        <?php 
                            $userAvatar = (!empty($user->avatar) && file_exists($user->avatar)) ? $user->avatar : 'uploads/avatars/default.png';
                        ?>
                        <img src="/<?php echo $userAvatar; ?>" class="rounded-circle border shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                        <div class="mt-3">
                            <label class="form-label text-pink small fw-bold" style="cursor: pointer;">
                                <i class="fas fa-camera me-1"></i> Thay đổi ảnh đại diện
                                <input type="file" name="avatar" class="d-none" accept="image/*">
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Địa chỉ Email</label>
                        <input type="text" class="form-control bg-light rounded-pill" value="<?php echo htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Họ và tên</label>
                        <input type="text" name="name" class="form-control rounded-pill shadow-sm" value="<?php echo htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-pink fw-bold px-4 shadow-sm rounded-pill">Lưu thay đổi</button>
                </form>
            </div>
        </div>

        <!-- Đổi mật khẩu -->
        <div class="col-md-6">
            <div class="card shadow-lg border-0 p-4 rounded-4" style="background:#fffafc;">
                <h4 class="fw-bold mb-4 text-dark">
                    <i class="fas fa-key me-2 text-info"></i> Đổi Mật Khẩu
                </h4>
                <div id="pwd-msg" class="alert d-none small py-2 fw-bold rounded-pill"></div>
                
                <form id="change-pwd-form">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Mật khẩu hiện tại</label>
                        <input type="password" id="current_password" class="form-control rounded-pill shadow-sm" required placeholder="Nhập mật khẩu cũ...">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Mật khẩu mới</label>
                        <input type="password" id="new_password" class="form-control rounded-pill shadow-sm" required placeholder="Nhập mật khẩu mới...">
                    </div>
                    <button type="submit" class="btn btn-info fw-bold px-4 shadow-sm rounded-pill">Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('change-pwd-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const msgBox = document.getElementById('pwd-msg');
    const formData = new FormData();
    formData.append('current_password', document.getElementById('current_password').value);
    formData.append('new_password', document.getElementById('new_password').value);

    fetch('/Auth/changePassword', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        msgBox.className = "alert small py-2 fw-bold rounded-pill " + (data.status === 'success' ? 'alert-success' : 'alert-danger');
        msgBox.textContent = data.msg;
        msgBox.classList.remove('d-none');
        if(data.status === 'success') document.getElementById('change-pwd-form').reset();
    });
});
</script>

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
