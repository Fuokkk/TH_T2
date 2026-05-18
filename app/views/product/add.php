<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản Phẩm Mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white fw-bold py-3">
                    <i class="bi bi-plus-circle-fill me-2"></i> KHAI BÁO LINH KIỆN MỚI
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="/project1/product/save" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tên linh kiện:</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mô tả thông số:</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Phân loại danh mục:</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn nhóm danh mục --</option>
                                <?php if(!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Hình ảnh sản phẩm:</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Giá bán ($):</label>
                            <input type="number" name="price" step="0.01" class="form-control" placeholder="Nhập giá hợp lý, ví dụ: 250" required>
                        </div>
                        <div class="gap-2 d-flex mt-4">
                            <button type="submit" class="btn btn-success w-100 fw-bold">Xác Nhận Lưu</button>
                            <a href="/project1/product/list" class="btn btn-outline-secondary w-100">Hủy Bỏ</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>