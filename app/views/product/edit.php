<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh Sửa Linh Kiện</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold py-3">
                    <i class="bi bi-pencil-square me-2"></i> CẬP NHẬT THÔNG TIN LINH KIỆN
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="/project1/product/update" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($product->image ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tên mặt hàng:</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mô tả chi tiết:</label>
                            <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Thuộc nhóm danh mục:</label>
                            <select name="category_id" class="form-select" required>
                                <?php if(!empty($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat->id; ?>" <?php echo ($product->category_id == $cat->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small d-block">Ảnh hiện tại:</label>
                            <?php if (!empty($product->image) && file_exists("public/images/" . $product->image)): ?>
                                <img src="/project1/public/images/<?php echo htmlspecialchars($product->image, ENT_QUOTES, 'UTF-8'); ?>" class="img-thumbnail mb-2" style="max-height: 90px;">
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Giá bán hiện tại ($):</label>
                            <input type="number" name="price" step="0.01" class="form-control" value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="gap-2 d-flex mt-4">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Lưu Các Thay Đổi</button>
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