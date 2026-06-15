<?php include 'app/views/shares/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            
            <div class="card border-0 shadow-lg" style="border-radius: 16px; background: #f9fbfd;">
                <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #4facfe, #00f2fe); border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h3 class="fw-bold text-white mb-0">
                        <i class="fas fa-box-open me-2"></i> Thêm sản phẩm mới
                    </h3>
                </div>
                
                <div class="card-body px-5 py-4">
                    
                    <form action="/Product/save" method="POST" enctype="multipart/form-data" class="needs-validation">
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold text-primary">Tên sản phẩm</label>
                            <input type="text" class="form-control form-control-lg rounded-pill" id="name" name="name" placeholder="Nhập tên sản phẩm..." required>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold text-primary">Mô tả sản phẩm</label>
                            <textarea class="form-control rounded-4" id="description" name="description" rows="4" placeholder="Viết mô tả ngắn..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label fw-semibold text-primary">Giá bán (VND)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary fw-bold">₫</span>
                                <input type="number" class="form-control form-control-lg rounded-end-pill" id="price" name="price" min="0" step="any" placeholder="Ví dụ: 150000" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-semibold text-primary">Danh mục</label>
                            <select class="form-select form-select-lg rounded-pill" id="category_id" name="category_id" required>
                                <option value="" disabled selected>-- Chọn danh mục --</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>">
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold text-primary">Hình ảnh sản phẩm</label>
                            <input type="file" class="form-control rounded-pill" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                            
                            <div class="text-center mt-3">
                                <img id="image-preview" src="#" alt="Xem trước ảnh" class="img-fluid rounded shadow-sm d-none" style="max-height: 200px; object-fit: cover;">
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-4">
                            <a href="/Product/list" class="btn btn-outline-primary flex-fill rounded-pill fw-bold">
                                <i class="fas fa-arrow-left me-1"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary flex-fill rounded-pill fw-bold shadow-sm">
                                <i class="fas fa-save me-1"></i> Lưu sản phẩm
                            </button>
                        </div>

                    </form>
                    
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = "#";
            preview.classList.add('d-none');
        }
    }
</script>
