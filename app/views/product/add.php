<?php include 'app/views/shares/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container my-5 bg-light-form-layout p-4 border rounded-1">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            
            <div class="card shadow-xs border-tech bg-white">
                
                <div class="card-header bg-tech-primary text-white py-3">
                    <h5 class="fw-bold mb-0 text-uppercase tracking-wider">
                        <i class="fas fa-plus-circle me-2"></i>Thêm sản phẩm mới
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="/webbanhang/Product/save" method="POST" enctype="multipart/form-data" class="needs-validation">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label-tech">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-tech" id="name" name="name" placeholder="Ví dụ: Cảm biến gia tốc MPU6500 IMU 6DOF..." required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label-tech">Mô tả chi tiết <span class="text-danger">*</span></label>
                            <textarea class="form-control form-control-tech" id="description" name="description" rows="5" placeholder="Nhập đặc tính kỹ thuật, thông số điện áp, sơ đồ chân sơ lược..." required></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="price" class="form-label-tech">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted small fw-bold">đ</span>
                                    <input type="number" class="form-control form-control-tech" id="price" name="price" min="0" step="any" placeholder="Ví dụ: 150000" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="category_id" class="form-label-tech">Danh mục sản phẩm <span class="text-danger">*</span></label>
                                <select class="form-select form-control-tech" id="category_id" name="category_id" required>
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
                        </div>

                        <div class="mb-4 pb-3 border-bottom border-dashed">
                            <label for="image" class="form-label-tech">Hình ảnh sản phẩm</label>
                            <input type="file" class="form-control form-control-tech file-input-tech" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                            
                            <div class="d-flex justify-content-center mt-3">
                                <div id="preview-box" class="img-preview-wrap-tech d-none">
                                    <img id="image-preview" src="#" alt="Xem trước ảnh">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/webbanhang/Product/list" class="btn btn-cancel-tech">
                                <i class="fas fa-undo me-1"></i> Hủy bỏ
                            </a>
                            <button type="submit" class="btn btn-save-tech">
                                <i class="fas fa-save me-1"></i> Lưu sản phẩm
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Nền tổng thể bố cục form */
    .bg-light-form-layout { background-color: #f8f9fa; }
    .bg-tech-primary { background-color: #0056b3 !important; }
    
    /* Bo góc vuông 4px & cấu trúc viền mỏng HShop */
    .border-tech {
        border: 1px solid #e3e6f0 !important;
        border-radius: 4px !important;
    }
    .shadow-xs { box-shadow: 0 2px 5px rgba(0,0,0,.05) !important; }
    .border-dashed { border-bottom: 1px dashed #e3e6f0 !important; }
    .tracking-wider { letter-spacing: 0.5px; }

    /* Định dạng nhãn và ô điền dữ liệu */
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
    .form-control-tech:focus {
        border-color: #0056b3 !important;
        box-shadow: 0 0 0 0.2rem rgba(0, 86, 179, 0.15) !important;
    }

    /* Khung Input chọn File */
    .file-input-tech {
        background-color: #f4f6f9;
        cursor: pointer;
    }

    /* Hộp preview hình ảnh dạng vuông chứa vừa vặn linh kiện */
    .img-preview-wrap-tech {
        width: 160px;
        height: 160px;
        border: 1px dashed #0056b3;
        background: #ffffff;
        padding: 6px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .img-preview-wrap-tech img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Phong cách nút Lưu dữ liệu */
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

    /* Phong cách nút Quay lại / Hủy bỏ */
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
        const previewBox = document.getElementById('preview-box');
        const previewImg = document.getElementById('image-preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewBox.classList.remove('d-none');
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            previewImg.src = "#";
            previewBox.classList.add('d-none');
        }
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>