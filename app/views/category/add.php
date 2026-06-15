<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="card shadow-lg border-0 rounded-4" style="background:#fffafc;">
                <div class="card-header bg-gradient py-3 rounded-top" style="background:linear-gradient(135deg,#fce1e4,#e0f7fa);">
                    <h4 class="fw-bold text-dark mb-0 text-center">
                        <i class="fas fa-folder-plus me-2 text-pink"></i> Thêm Danh Mục Mới
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    <form method="POST" action="/Category/save">
                        
                        <div class="mb-4">
                            <label for="name" class="fw-semibold text-secondary small text-uppercase">Tên danh mục</label>
                            <input type="text" id="name" name="name" 
                                   class="form-control form-control-lg rounded-pill shadow-sm <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                   placeholder="Ví dụ: Điện thoại, Laptop, Phụ kiện..." required>
                            
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback fw-bold"><?php echo $errors['name']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="fw-semibold text-secondary small text-uppercase">Mô tả danh mục</label>
                            <textarea id="description" name="description" class="form-control rounded-4 shadow-sm" rows="4" 
                                      placeholder="Nhập mô tả ngắn gọn về nhóm danh mục này..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="/Category/list" class="text-decoration-none text-muted small fw-bold hover-back">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
                            </a>
                            <button type="submit" class="btn btn-pink px-4 py-2 fw-bold shadow-sm rounded-pill">
                                Lưu danh mục
                            </button>
                        </div>
                        
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .btn-pink { background-color:#ff6f91; color:#fff; }
    .btn-pink:hover { background-color:#ff4f7d; }
    .form-control:focus {
        border-color:#ff6f91;
        box-shadow:0 0 0 0.25rem rgba(255,111,145,0.25);
    }
    .hover-back:hover {
        color:#ff6f91 !important;
        transition:color 0.2s ease-in-out;
    }
    .text-pink { color:#ff6f91; }
</style>

<?php include 'app/views/shares/footer.php'; ?>
