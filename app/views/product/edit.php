<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5 bg-light-form-layout p-4 border rounded-1">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            
            <div class="card shadow-xs border-tech bg-white">
                
                <div class="card-header bg-tech-primary text-white py-3">
                    <h5 class="fw-bold mb-0 text-uppercase tracking-wider">
                        <i class="fas fa-edit me-2"></i>Chỉnh sửa thông tin sản phẩm
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="/webbanhang/Product/update" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label-tech">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-tech" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label-tech">Mô tả chi tiết kỹ thuật <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-tech" id="description" name="description" rows="5" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="price" class="form-label-tech">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted small fw-bold">đ</span>
                                    <input type="number" class="form-control form-control-tech" id="price" name="price" 
                                           value="<?php echo $product->price; ?>" min="0" step="any" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="category_id" class="form-label-tech">Danh mục sản phẩm <span class="text-danger">*</span></label>
                                <select class="form-select form-control-tech" id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4 p-3 border rounded-1 bg-light-section border-dashed-box">
                            <label class="form-label-tech text-primary-tech mb-3">
                                <i class="fas fa-images me-1"></i> Quản lý hình ảnh linh kiện
                            </label>
                            
                            <div class="row g-3 align-items-center">
                                <div class="col-sm-4 text-center">
                                    <p class="small text-secondary fw-semibold mb-2">Ảnh đang hiển thị</p>
                                    <div class="image-box-wrapper-tech">
                                        <?php if (!empty($product->image)): ?>
                                            <img src="http://localhost:8080/webbanhang/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid">
                                        <?php else: ?>
                                            <img src="http://localhost:8080/webbanhang/images/no-image.png" class="img-fluid opacity-40 p-2">
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="col-sm-8">
                                    <p class="small text-secondary fw-semibold mb-2">Thay đổi hình ảnh mới</p>
                                    <input type="file" class="form-control form-control-tech file-input-tech mb-2" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                                    
                                    <div id="new-preview-container" class="d-none mt-2 align-items-center gap-2 p-2 bg-white border rounded-1">
                                        <div class="image-box-wrapper-tech" style="width: 60px; height: 60px;">
                                            <img id="image-preview" src="#" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                        </div>
                                        <span class="small text-success-tech fw-bold"><i class="fas fa-check-circle me-1"></i>Đã nhận ảnh mới</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end pt-2">
                            <a href="/webbanhang/Product/list" class="btn btn-cancel-tech">
                                <i class="fas fa-times me-1"></i> Hủy thay đổi
                            </a>
                            <button type="submit" class="btn btn-save-tech">
                                <i class="fas fa-save me-1"></i> Cập nhật sản phẩm
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Bảng màu chủ đạo & Nền khối */
    .bg-light-form-layout { background-color: #f8f9fa; }
    .bg-light-section { background-color: #f4f6f9; }
    .bg-tech-primary { background-color: #0056b3 !important; }
    .text-primary-tech { color: #0056b3 !important; }
    .text-success-tech { color: #198754 !important; }
    
    /* Thiết kế vuông vức cơ khí 4px */
    .border-tech {
        border: 1px solid #e3e6f0 !important;
        border-radius: 4px !important;
    }
    .border-dashed-box {
        border: 1px dashed #cccccc !important;
    }
    .shadow-xs { box-shadow: 0 2px 5px rgba(0,0,0,.05) !important; }
    .tracking-wider { letter-spacing: 0.5px; }

    /* Định dạng Label & Ô nhập dữ liệu */
    .form-label-tech {
        font-size: 0.88rem;
        font-weight: 700;
        color: #333333;
        margin-bottom: 6px;
        text-uppercase: uppercase;
    }
    .form-control-tech {
        font-size: 0.9rem;
        border: 1px solid #cccccc !important;
        border-radius: 4px !important;
        padding: 8px 12px;
    }
    /* Chuyển hiệu ứng focus sang màu xanh dương */
    .form-control-tech:focus {
        border-color: #0056b3 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.15) !important;
    }
    .file-input-tech {
        background-color: #ffffff;
        cursor: pointer;
    }

    /* Hộp bao bọc hiển thị ảnh vuông linh kiện */
    .image-box-wrapper-tech {
        width: 100px;
        height: 100px;
        margin: 0 auto;
        border: 1px solid #e3e6f0;
        background: #ffffff;
        padding: 4px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .image-box-wrapper-tech img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Nút Cập nhật / Lưu hành động */
    .btn-save-tech {
        background-color: #0056b3;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.88rem;
        padding: 9px 25px;
        border-radius: 4px;
        border: none;
        text-transform: uppercase;
        transition: 0.2s;
    }
    .btn-save-tech:hover {
        background-color: #004085;
        color: #ffffff;
    }

    /* Nút Hủy bỏ */
    .btn-cancel-tech {
        background-color: #ffffff;
        color: #6c757d;
        border: 1px solid #cccccc;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 9px 20px;
        border-radius: 4px;
        text-decoration: none;
        text-transform: uppercase;
        transition: 0.2s;
    }
    .btn-cancel-tech:hover {
        background-color: #e4e6eb;
        color: #333333;
    }
</style>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const container = document.getElementById('new-preview-container');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
                container.classList.add('d-flex'); // Kích hoạt d-flex để căn đều nội dung text bên cạnh ảnh preview
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            container.classList.remove('d-flex');
            container.classList.add('d-none');
        }
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>