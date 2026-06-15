<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <h3 class="fw-bold mb-4 text-dark">
        <i class="fas fa-users me-2 text-pink"></i>  Quản Lý USERS
    </h3>
    
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($users as $u): ?>
        <div class="col">
            <div class="card shadow-lg border-0 rounded-4 h-100" style="background:#fffafc;">
                <div class="card-body text-center p-4">
                    <?php 
                        $userAvatar = (!empty($u->avatar) && file_exists($u->avatar)) ? $u->avatar : 'uploads/avatars/default.png';
                    ?>
                    <img src="/<?php echo $userAvatar; ?>" class="rounded-circle border shadow-sm mb-3" style="width:80px; height:80px; object-fit:cover;">
                    
                    <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($u->name, ENT_QUOTES, 'UTF-8'); ?></h5>
                    <p class="small text-muted mb-2"><?php echo htmlspecialchars($u->email, ENT_QUOTES, 'UTF-8'); ?></p>
                    
                    <!-- Vai trò -->
                    <div class="mb-2">
                        <?php if ($u->id !== $_SESSION['user_id']): ?>
                            <a href="/Admin/changeRole/<?php echo $u->id; ?>" 
                               class="badge <?php echo $u->role === 'admin' ? 'bg-pink' : 'bg-secondary'; ?> text-white px-3 py-2 rounded-pill shadow-sm text-decoration-none"
                               onclick="return confirm('Bạn có chắc chắn muốn thay đổi vai trò của tài khoản này không?')">
                                <i class="fas <?php echo $u->role === 'admin' ? 'fa-user-shield' : 'fa-user'; ?> me-1"></i>
                                <?php echo strtoupper($u->role); ?>
                            </a>
                        <?php else: ?>
                            <span class="badge bg-pink text-white px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-user-shield me-1"></i> <?php echo strtoupper($u->role); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Trạng thái -->
                    <div class="mb-3">
                        <span class="badge <?php echo $u->status === 'active' ? 'bg-success' : 'bg-dark'; ?> text-white px-3 py-2 rounded-pill shadow-sm">
                            <?php echo $u->status === 'active' ? 'Đang chạy' : 'Bị khóa'; ?>
                        </span>
                    </div>
                    
                    <!-- Hành động -->
                    <?php if ($u->id !== $_SESSION['user_id']): ?>
                        <a href="/Admin/toggleStatus/<?php echo $u->id; ?>" 
                           class="btn btn-sm <?php echo $u->status === 'active' ? 'btn-outline-danger' : 'btn-pink text-white'; ?> fw-bold px-3 shadow-sm rounded-pill">
                            <i class="fas <?php echo $u->status === 'active' ? 'fa-lock' : 'fa-lock-open'; ?> me-1"></i>
                            <?php echo $u->status === 'active' ? 'Khóa lại' : 'Mở khóa'; ?>
                        </a>
                    <?php else: ?>
                        <span class="text-muted small fst-italic">Đang hoạt động</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .bg-pink { background-color:#ff6f91 !important; }
    .btn-pink { background-color:#ff6f91; color:#fff; }
    .btn-pink:hover { background-color:#ff4f7d; }
    .text-pink { color:#ff6f91; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
